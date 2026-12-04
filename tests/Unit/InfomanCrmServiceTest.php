<?php

namespace Tests\Unit;

use App\Services\InfomanCrmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InfomanCrmServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_normalizes_vendors_and_detects_meta_google_website(): void
    {
        $this->assertSame('Meta', InfomanCrmService::normalizeVendor('facebook'));
        $this->assertSame('Meta', InfomanCrmService::normalizeVendor('ig'));
        $this->assertSame('Google', InfomanCrmService::normalizeVendor('adwords'));
        $this->assertSame('WEbsite', InfomanCrmService::normalizeVendor('organic'));

        $fbReq = Request::create('/leads', 'POST', ['fbclid' => 'abc123']);
        $this->assertSame('Meta', InfomanCrmService::detectVendor($fbReq));

        $gReq = Request::create('/leads', 'POST', ['gclid' => 'xyz999']);
        $this->assertSame('Google', InfomanCrmService::detectVendor($gReq));

        $webReq = Request::create('/leads', 'POST', []);
        $this->assertSame('WEbsite', InfomanCrmService::detectVendor($webReq));
    }

    public function test_it_sends_exact_infoman_ecrm_payload_and_headers(): void
    {
        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('"Record Inserted Successfully!"', 200),
        ]);

        $service = app(InfomanCrmService::class);
        $result = $service->sendLead([
            'name' => 'Rahul Sharma',
            'city' => 'Lucknow',
            'mobile' => '+91 9876543210',
            'email' => 'rahul@example.com',
            'model' => 'Tata Nexon',
            'enquiry_type' => 'Service Booking',
            'vehicle_reg_no' => 'UP32AB1234',
        ], 'facebook');

        $this->assertTrue($result['success']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame('"Record Inserted Successfully!"', $result['response']);

        Http::assertSent(function ($request) {
            $body = $request->data();

            return $request->url() === config('services.infoman_ecrm.url')
                && $request->hasHeader('Authorization', config('services.infoman_ecrm.token'))
                && $body[0]['Vendor'] === 'Meta'
                && $body[0]['ProspectName'] === 'Rahul Sharma'
                && $body[0]['Address'] === 'Lucknow'
                && $body[0]['MobileNo'] === '919876543210'
                && $body[0]['Make'] === 'TATA'
                && $body[0]['ModelEnquired'] === 'Tata Nexon'
                && str_contains($body[0]['SubModel'], 'Reg: UP32AB1234');
        });
    }
}
