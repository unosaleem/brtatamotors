<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Offer;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\Video;
use App\Services\InfomanCrmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    public function home()
    {
        $setting = Schema::hasTable('settings') ? Setting::current() : new Setting;
        $sliders = Schema::hasTable('sliders')
            ? Slider::query()->scheduledActive()->orderBy('sort_order')->latest()->get()
            : collect();
        $cars = Schema::hasTable('cars')
            ? Car::where('is_active', true)->orderBy('sort_order')->latest()->get()
            : collect();
        $offers = Schema::hasTable('offers')
            ? Offer::query()->scheduledActive()->latest()->get()
            : collect();
        $videos = Schema::hasTable('videos')
            ? Video::where('is_active', true)->get()->filter(fn (Video $video) => (bool) $video->video_id)->values()
            : collect();
        $testimonials = Schema::hasTable('testimonials')
            ? Testimonial::where('is_active', true)->orderBy('sort_order')->latest()->get()
            : collect();
        $faqs = Schema::hasTable('faqs')
            ? Faq::where('page', 'home')->where('is_active', true)->orderBy('sort_order')->get()
            : collect();

        return view('welcome', compact('setting', 'sliders', 'cars', 'offers', 'videos', 'testimonials', 'faqs'));
    }

    public function service()
    {
        $setting = Schema::hasTable('settings') ? Setting::current() : new Setting;
        $cars = Schema::hasTable('cars')
            ? Car::where('is_active', true)->orderBy('sort_order')->latest()->get()
            : collect();
        $faqs = Schema::hasTable('faqs')
            ? Faq::where('page', 'service')->where('is_active', true)->orderBy('sort_order')->get()
            : collect();

        return view('service', compact('setting', 'cars', 'faqs'));
    }

    public function thankYou(Request $request)
    {
        $setting = Schema::hasTable('settings') ? Setting::current() : new Setting;
        $cars = Schema::hasTable('cars')
            ? Car::where('is_active', true)->orderBy('sort_order')->latest()->get()
            : collect();
        $isService = $request->routeIs('thank-you.service');

        return view('thank-you', compact('setting', 'cars', 'isService'));
    }

    public function lead(Request $request, InfomanCrmService $crm): JsonResponse
    {
        $isService = strtolower((string) $request->input('enquiry_type')) === 'service booking';

        $data = $request->validate([
            'model' => ['nullable', 'string', 'max:100'],
            'selected_offer_id' => ['nullable', 'integer', 'exists:offers,id'],
            'name' => ['required', 'string', 'max:120'],
            'city' => [$isService ? 'nullable' : 'required', 'string', 'max:100'],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'vehicle_reg_no' => [$isService ? 'required' : 'nullable', 'string', 'max:50'],
            'enquiry_type' => ['nullable', 'string', 'max:60'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'max:0'],
            'form_started_at' => ['nullable'],
        ], [
            'mobile.regex' => 'Please enter a valid 10-digit mobile number.',
            'vehicle_reg_no.required' => 'Please enter your vehicle registration number.',
        ]);

        if ($request->filled('website')) {
            return response()->json(['success' => false, 'message' => 'Thanks!'], 422);
        }

        try {
            $offerId = ! empty($data['selected_offer_id']) ? (int) $data['selected_offer_id'] : null;
            $offer = $offerId ? Offer::whereKey($offerId)->where('is_active', true)->first() : null;
            if ($offer && $offer->schedule_status !== 'active') {
                $offer = null;
            }
            if ($offerId && ! $offer) {
                return response()->json([
                    'success' => false,
                    'message' => 'That offer is no longer available. Please choose another offer.',
                ], 422);
            }

            $model = ! empty($data['model']) ? trim((string) $data['model']) : null;
            if (! $isService && ! $model && ! $offer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please choose a Tata model or offer.',
                ], 422);
            }

            $vendor = InfomanCrmService::detectVendor($request);

            // Always save a local copy in the database first
            $lead = Lead::create([
                'model' => $model ?: ($offer?->title ?? 'Tata Motors Enquiry'),
                'selected_offer_id' => $offer?->id,
                'name' => trim($data['name']),
                'city' => trim((string) (($data['city'] ?? '') ?: 'Lucknow')),
                'mobile' => trim($data['mobile']),
                'email' => $data['email'] ?? null,
                'vehicle_reg_no' => $data['vehicle_reg_no'] ?? null,
                'enquiry_type' => $data['enquiry_type'] ?? 'Best Offer',
                'source' => $vendor === 'WEbsite' ? 'Website' : $vendor,
                'utm_source' => $data['utm_source'] ?? $request->query('utm_source'),
                'utm_medium' => $data['utm_medium'] ?? $request->query('utm_medium'),
                'utm_campaign' => $data['utm_campaign'] ?? $request->query('utm_campaign'),
                'status' => 'new',
                'crm_status' => 'pending',
            ]);

            // Sync lead copy to Infoman eCRM API
            $crmSynced = false;
            try {
                $crmResult = $crm->sendLead($lead, $vendor);
                $crmSynced = (bool) ($crmResult['success'] ?? false);
                $crmNote = ($crmSynced ? 'CRM: Synced' : 'CRM: Failed') . " [{$vendor}]";
                $responseText = $crmResult['response'] ?? ($crmResult['error'] ?? null);

                $lead->update([
                    'crm_status' => $crmSynced ? 'synced' : 'failed',
                    'crm_response' => is_string($responseText) ? mb_substr($responseText, 0, 1000) : null,
                    'crm_synced_at' => $crmSynced ? now() : null,
                    'notes' => trim(($lead->notes ? $lead->notes . ' | ' : '') . $crmNote . ' (' . now()->format('d M H:i') . ')'),
                ]);
            } catch (\Throwable $crmEx) {
                report($crmEx);
                $lead->update([
                    'crm_status' => 'failed',
                    'crm_response' => mb_substr($crmEx->getMessage(), 0, 1000),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => $isService
                    ? 'Thank you! Your Tata Motors service booking request has been received. Our service advisor will contact you shortly.'
                    : 'Thanks! Your Tata Motors enquiry has been received. Our team will contact you shortly.',
                'lead_id' => $lead->id,
                'crm_synced' => $crmSynced,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'We could not save your enquiry right now. Please call us or try again shortly.',
            ], 500);
        }
    }
}
