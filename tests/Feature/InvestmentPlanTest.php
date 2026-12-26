<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\InvestmentPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvestmentPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(InvestmentPlanSeeder::class);
    }

    public function test_welcome_page_displays_dynamic_plan_and_whatsapp(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('PSP & PSH Entrepreneur Project');
        $response->assertSee('প্যাকেজ ১');
        $response->assertSee('Sales Officer');
        $response->assertSee('PSP Agro');
        $response->assertSee('https://wa.me/8801700000000');
    }

    public function test_contact_page_stores_message_and_attachment(): void
    {
        Storage::fake('public');

        $this->get('/contact')->assertStatus(200);

        $file = UploadedFile::fake()->image('receipt.jpg');

        $response = $this->post('/contact', [
            'name' => 'Test Visitor',
            'email' => 'visitor@example.com',
            'phone' => '+8801711111111',
            'subject' => 'Share Inquiry',
            'message' => 'Please share more details about Package 2.',
            'attachment' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.com',
            'subject' => 'Share Inquiry',
            'attachment_original_name' => 'receipt.jpg',
        ]);

        $msg = ContactMessage::first();
        Storage::disk('public')->assertExists($msg->attachment_path);
    }

    public function test_admin_requires_authentication_and_can_manage_companies_and_settings(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->actingAs($admin);

        $this->get('/admin')->assertStatus(200);

        // Add company
        $this->post('/admin/companies', [
            'name' => 'Dynamic Test Corp',
            'sector' => 'Energy',
            'share_value' => 1500,
            'total_shares' => 5000,
            'shares_sold' => 2500,
            'growth_percent' => 19.5,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('companies', [
            'name' => 'Dynamic Test Corp',
            'shares_sold' => 2500,
        ]);

        // Update WhatsApp number dynamically
        $this->post('/admin/settings', [
            'settings' => [
                'whatsapp_number' => '+880 1899-123456',
            ],
        ])->assertRedirect();

        $this->assertEquals('8801899123456', SiteSetting::getValue('whatsapp_number'));

        // Verify updated company & WhatsApp appear on homepage
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Dynamic Test Corp');
        $home->assertSee('https://wa.me/8801899123456');
    }

    public function test_admin_can_upload_logo_and_ico_favicon_and_serve_via_media_route(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->actingAs($admin);

        $logo = UploadedFile::fake()->image('logo.png', 200, 60);
        $favicon = UploadedFile::fake()->create('favicon.ico', 10, 'image/x-icon');

        $response = $this->post('/admin/settings', [
            'files' => [
                'site_logo' => $logo,
                'site_favicon' => $favicon,
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $logoPath = SiteSetting::getValue('site_logo');
        $faviconPath = SiteSetting::getValue('site_favicon');

        $this->assertNotEmpty($logoPath);
        $this->assertNotEmpty($faviconPath);

        Storage::disk('public')->assertExists($logoPath);
        Storage::disk('public')->assertExists($faviconPath);

        $this->get('/media/' . $logoPath)->assertStatus(200);
        $this->get('/media/' . $faviconPath)->assertStatus(200);
    }
}
