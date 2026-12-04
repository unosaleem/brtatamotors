<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TataMotorsAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_with_seeded_tata_content(): void
    {
        $home = $this->get('/')
            ->assertOk()
            ->assertSee('Tata Punch')
            ->assertSee('Tata Nexon')
            ->assertSee('Whatsapp | Email')
            ->assertSee('quote-banner-bg.jpg')
            ->assertSee('offers-swiper')
            ->assertSee('testimonials-swiper')
            ->assertSee('Arif Khan')
            ->assertSee('What services does BR Tata Dealership offer?');

        $html = $home->getContent();
        $this->assertLessThan(
            strpos($html, 'id="quick-quote"'),
            strpos($html, 'Featured Tata Models'),
            'Quick Quote section must appear after Featured Tata Models.'
        );

        $this->get('/service')
            ->assertOk()
            ->assertSee('Book A Tata Car Service')
            ->assertSee('Mechanical Repair')
            ->assertSee('Charbagh');

        $this->get('/thank-you')->assertOk()->assertSee('Thank You');
        $this->get('/thank-you-service')->assertOk()->assertSee('Service Appointment');
    }

    public function test_lead_submission_saves_local_copy_and_syncs_to_infoman_crm(): void
    {
        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('"Record Inserted Successfully!"', 200),
        ]);

        $response = $this->postJson('/leads', [
            'name' => 'Ankit Verma',
            'mobile' => '9876543210',
            'email' => 'ankit@example.com',
            'city' => 'Lucknow',
            'model' => 'Tata Punch',
            'enquiry_type' => 'Quick Quote',
            'utm_source' => 'google',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'crm_synced' => true,
            ]);

        $lead = Lead::where('mobile', '9876543210')->first();
        $this->assertNotNull($lead);
        $this->assertSame('Ankit Verma', $lead->name);
        $this->assertSame('Tata Punch', $lead->model);
        $this->assertSame('Google', $lead->source);
        $this->assertSame('synced', $lead->crm_status);
        $this->assertNotNull($lead->crm_synced_at);
    }

    public function test_lead_copy_is_still_saved_locally_even_if_crm_api_fails(): void
    {
        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('CRM Temporary Error', 500),
        ]);

        $response = $this->postJson('/leads', [
            'name' => 'Suresh Kumar',
            'mobile' => '9123456789',
            'city' => 'Lucknow',
            'model' => 'Tata Nexon',
            'enquiry_type' => 'Best Offer',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'crm_synced' => false,
            ]);

        $lead = Lead::where('mobile', '9123456789')->first();
        $this->assertNotNull($lead);
        $this->assertSame('failed', $lead->crm_status);
        $this->assertStringContainsString('CRM Temporary Error', (string) $lead->crm_response);
    }

    public function test_service_booking_requires_vehicle_reg_no_and_saves_lead(): void
    {
        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('"Record Inserted Successfully!"', 200),
        ]);

        $this->postJson('/leads', [
            'name' => 'Priya Singh',
            'mobile' => '9988776655',
            'enquiry_type' => 'Service Booking',
        ])->assertStatus(422)->assertJsonValidationErrors(['vehicle_reg_no']);

        $this->postJson('/leads', [
            'name' => 'Priya Singh',
            'mobile' => '9988776655',
            'vehicle_reg_no' => 'UP32CD5678',
            'model' => 'Tata Tiago',
            'enquiry_type' => 'Service Booking',
        ])->assertOk()->assertJson(['success' => true, 'crm_synced' => true]);

        $this->assertDatabaseHas('leads', [
            'name' => 'Priya Singh',
            'vehicle_reg_no' => 'UP32CD5678',
            'enquiry_type' => 'Service Booking',
            'crm_status' => 'synced',
        ]);
    }

    public function test_crm_check_endpoint_requires_key_and_runs_with_valid_key(): void
    {
        $this->getJson('/crm-check')->assertStatus(403);

        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('"Record Inserted Successfully!"', 200),
        ]);

        $this->getJson('/crm-check?key=brtata2026')
            ->assertOk()
            ->assertJsonPath('result.success', true)
            ->assertJsonPath('result.make', 'TATA');
    }

    public function test_admin_cms_crud_and_lead_management_workflows(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@brtatamotors.com')->firstOrFail();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'BrTata@2026',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('BR Tata Motors Overview');

        // Create Car
        $this->post('/admin/cars', [
            'name' => 'Tata Sierra EV',
            'category' => 'Electric',
            'ex_showroom_price' => '₹19,99,000*',
            'is_active' => '1',
        ])->assertRedirect('/admin/cars');
        $this->assertDatabaseHas('cars', ['name' => 'Tata Sierra EV']);

        // Create FAQ
        $this->post('/admin/faqs', [
            'page' => 'home',
            'category' => 'General Queries',
            'question' => 'Does BR Tata deliver across UP?',
            'answer' => 'Yes, we assist buyers across Lucknow and nearby districts.',
            'is_active' => '1',
        ])->assertRedirect('/admin/faqs');
        $this->assertTrue(Faq::where('question', 'Does BR Tata deliver across UP?')->exists());

        // Update Settings
        $this->put('/admin/settings', [
            'meta_title' => 'BR Tata Motors Updated Title',
            'crm_make' => 'TATA',
            'phone' => '+91 82380 80088',
        ])->assertRedirect('/admin/settings');
        $this->assertSame('BR Tata Motors Updated Title', Setting::current()->meta_title);

        // Lead CRM manual sync, spam toggle, CSV export
        Http::fake([
            'ecrminwappapi.infoman-ecrm.com/*' => Http::response('"Record Inserted Successfully!"', 200),
        ]);

        $lead = Lead::create([
            'name' => 'Manual Sync Lead',
            'city' => 'Lucknow',
            'mobile' => '9000011111',
            'model' => 'Tata Harrier',
            'crm_status' => 'failed',
        ]);

        $this->post("/admin/leads/{$lead->id}/sync-crm")->assertSessionHas('success');
        $this->assertSame('synced', $lead->fresh()->crm_status);

        $this->patch("/admin/leads/{$lead->id}/spam")->assertSessionHas('success');
        $this->assertSame('spam', $lead->fresh()->status);

        $this->get('/admin/leads/export')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->post('/admin/leads/test-crm')->assertSessionHas('success');

        // Verify all Admin CMS pages render cleanly
        foreach ([
            '/admin/sliders',
            '/admin/sliders/create',
            '/admin/cars',
            '/admin/cars/create',
            '/admin/offers',
            '/admin/offers/create',
            '/admin/videos',
            '/admin/videos/create',
            '/admin/testimonials',
            '/admin/testimonials/create',
            '/admin/faqs',
            '/admin/faqs/create',
            '/admin/leads',
            '/admin/settings',
        ] as $adminPath) {
            $this->get($adminPath)->assertOk();
        }

        // Videos & Testimonials & Offers store
        $this->post('/admin/videos', [
            'title' => 'Tata Punch Safety Video',
            'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => '1',
        ])->assertRedirect('/admin/videos');

        $this->post('/admin/testimonials', [
            'customer_name' => 'Test Buyer',
            'car_model' => 'Tata Curvv',
            'content' => 'Great showroom experience at BR Tata Motors.',
            'rating' => 5,
            'is_active' => '1',
        ])->assertRedirect('/admin/testimonials');

        $this->post('/admin/offers', [
            'title' => 'Year End Tata Bonus',
            'badge' => 'HOT DEAL',
            'is_active' => '1',
        ])->assertRedirect('/admin/offers');

        $this->assertDatabaseHas('videos', ['title' => 'Tata Punch Safety Video']);
        $this->assertDatabaseHas('testimonials', ['customer_name' => 'Test Buyer']);
        $this->assertDatabaseHas('offers', ['title' => 'Year End Tata Bonus']);
    }
}
