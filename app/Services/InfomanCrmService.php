<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class InfomanCrmService
{
    /**
     * Send lead details to the Infoman eCRM LeadCreation API.
     *
     * @param  Lead|array<string, mixed>  $lead
     * @return array<string, mixed>
     */
    public function sendLead(Lead|array $lead, ?string $vendorOverride = null): array
    {
        $url = config('services.infoman_ecrm.url', 'http://ecrminwappapi.infoman-ecrm.com/Lead/LeadCreation');
        $token = (string) config('services.infoman_ecrm.token', '');
        $defaultVendor = config('services.infoman_ecrm.vendor', 'WEbsite');
        $make = $this->resolveMake();
        $timeout = (int) config('services.infoman_ecrm.timeout', 10);

        $chosenVendor = $vendorOverride
            ?: (is_array($lead) ? ($lead['vendor'] ?? ($lead['source'] ?? null)) : ($lead->source ?? null))
            ?: $defaultVendor;

        $vendor = self::normalizeVendor($chosenVendor);

        $name = is_array($lead) ? ($lead['name'] ?? '') : ($lead->name ?? '');
        $city = is_array($lead) ? ($lead['city'] ?? '') : ($lead->city ?? '');
        $mobile = is_array($lead) ? ($lead['mobile'] ?? '') : ($lead->mobile ?? '');
        $email = is_array($lead) ? ($lead['email'] ?? '') : ($lead->email ?? '');
        $model = is_array($lead) ? ($lead['model'] ?? '') : ($lead->model ?? '');
        $vehicleRegNo = is_array($lead) ? ($lead['vehicle_reg_no'] ?? '') : ($lead->vehicle_reg_no ?? '');
        $enquiryType = is_array($lead) ? ($lead['enquiry_type'] ?? '') : ($lead->enquiry_type ?? '');

        $cleanMobile = preg_replace('/\D+/', '', (string) $mobile);

        $subModelParts = array_filter([
            $enquiryType && $enquiryType !== 'Best Offer' ? (string) $enquiryType : null,
            $vehicleRegNo ? 'Reg: ' . $vehicleRegNo : null,
        ]);

        $payload = [
            [
                'Vendor' => $vendor,
                'ProspectName' => (string) $name,
                'Address' => (string) $city,
                'PinCode' => '',
                'MobileNo' => $cleanMobile ?: (string) $mobile,
                'PhoneNo' => '',
                'EmailId' => (string) ($email ?? ''),
                'EnquiryDate' => now()->format('Y-m-d'),
                'Make' => $make,
                'ModelEnquired' => (string) ($model ?? ''),
                'SubModel' => implode(' | ', $subModelParts),
                'Telecaller' => '',
                'SalesConsultant' => '',
                'Outlet' => '',
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
                'Accept' => 'application/json',
            ])
                ->timeout($timeout)
                ->connectTimeout(5)
                ->asJson()
                ->post($url, $payload);

            $statusCode = $response->status();
            $body = $response->body();
            $isSuccess = $response->successful();

            Log::info('Infoman eCRM Lead Send Response', [
                'status_code' => $statusCode,
                'response' => $body,
                'customer' => $name,
                'mobile' => $cleanMobile,
                'make' => $make,
                'vendor' => $vendor,
            ]);

            return [
                'success' => $isSuccess,
                'status_code' => $statusCode,
                'response' => $body,
                'vendor' => $vendor,
                'make' => $make,
                'payload' => $payload,
            ];
        } catch (\Throwable $e) {
            Log::error('Infoman eCRM Lead Send Exception: ' . $e->getMessage(), [
                'exception' => $e,
                'payload' => $payload,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'vendor' => $vendor,
                'make' => $make,
                'payload' => $payload,
            ];
        }
    }

    /**
     * Normalize vendor to standard API values: Meta, Google, or WEbsite.
     */
    public static function normalizeVendor(?string $vendor): string
    {
        $v = strtolower(trim((string) $vendor));
        if (in_array($v, ['meta', 'facebook', 'fb', 'instagram', 'ig'], true)) {
            return 'Meta';
        }
        if (in_array($v, ['google', 'adwords', 'gads'], true)) {
            return 'Google';
        }

        return 'WEbsite';
    }

    /**
     * Auto-detect vendor from HTTP Request (form input, UTM parameters, click IDs, or referer).
     */
    public static function detectVendor(Request $request): string
    {
        $vendorInput = $request->input('vendor') ?: $request->input('source');
        if ($vendorInput) {
            $norm = self::normalizeVendor((string) $vendorInput);
            if ($norm !== 'WEbsite') {
                return $norm;
            }
        }

        $utmSource = strtolower((string) ($request->input('utm_source') ?: $request->query('utm_source', '')));
        if (
            str_contains($utmSource, 'meta')
            || str_contains($utmSource, 'facebook')
            || str_contains($utmSource, 'instagram')
            || str_contains($utmSource, 'fb')
            || $request->has('fbclid')
        ) {
            return 'Meta';
        }

        if (
            str_contains($utmSource, 'google')
            || str_contains($utmSource, 'adwords')
            || $request->hasAny(['gclid', 'gbraid', 'wbraid'])
        ) {
            return 'Google';
        }

        $referer = strtolower((string) $request->headers->get('referer', ''));
        if (
            str_contains($referer, 'facebook.com')
            || str_contains($referer, 'instagram.com')
            || str_contains($referer, 'fb.me')
            || str_contains($referer, 'fbclid')
        ) {
            return 'Meta';
        }

        if (
            str_contains($referer, 'google.')
            || str_contains($referer, 'doubleclick.net')
            || str_contains($referer, 'googleads')
            || str_contains($referer, 'gclid')
        ) {
            return 'Google';
        }

        return 'WEbsite';
    }

    private function resolveMake(): string
    {
        $defaultMake = (string) config('services.infoman_ecrm.make', 'TATA');
        try {
            if (Schema::hasTable('settings')) {
                $settingMake = Setting::query()->value('crm_make');
                if (is_string($settingMake) && trim($settingMake) !== '') {
                    return trim($settingMake);
                }
            }
        } catch (\Throwable) {
            // Fall back to config when database is unavailable
        }

        return $defaultMake;
    }
}
