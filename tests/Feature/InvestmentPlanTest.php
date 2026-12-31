<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\DailyProfit;
use App\Models\InvestmentPackage;
use App\Models\PackageRequest;
use App\Models\PaymentOption;
use App\Models\PhoneOtp;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\InvestmentPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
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
        $response->assertSee('Marketing Officer');
        $response->assertSee('Assistant General Manager');
        $response->assertSee('Executive Director Club');
        $response->assertSee('PSP Agro');
        $response->assertSee('https://wa.me/8801700000000');

        // Unauthenticated guests hitting investor dashboard redirect cleanly to investor login
        $this->get('/investor/dashboard')->assertRedirect('/investor/login');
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

    public function test_investor_otp_registration_package_request_and_admin_receipt_approval(): void
    {
        Storage::fake('public');
        config(['services.adibarta.api_key' => 'test_key']);

        Http::fake([
            'https://voice.adibarta.com/api/v1/sms/send' => Http::response([
                'status' => 'success',
                'request_id' => 999,
            ], 200),
        ]);

        // 1. Send OTP to valid BD phone (requires valid referral code)
        $otpRes = $this->postJson('/investor/send-otp', [
            'phone' => '01712345678',
            'referral_code' => 'BV-ADMIN01',
        ]);
        $otpRes->assertStatus(200);
        $otpRecord = PhoneOtp::where('phone', '8801712345678')->first();
        $this->assertNotNull($otpRecord);

        // 2. Register with required referral code + NID photo (NID number & email optional) + OTP
        $nidFile = UploadedFile::fake()->image('nid.jpg');
        $regRes = $this->post('/investor/register', [
            'referral_code' => 'BV-ADMIN01',
            'name' => 'Rahim Uddin',
            'phone' => '01712345678',
            'otp_code' => $otpRecord->otp_code,
            'nid_image' => $nidFile,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $regRes->assertRedirect('/investor/dashboard');

        $member = User::where('phone', '8801712345678')->first();
        $this->assertNotNull($member);
        $this->assertNotNull($member->referral_code);
        $this->assertEquals(User::where('email', 'admin@brandvalue.com')->first()->id, $member->referred_by_id);
        $this->assertNotNull($member->phone_verified_at);
        $this->assertNotNull($member->nid_image_path);
        Storage::disk('public')->assertExists($member->nid_image_path);

        // 3. Member cannot request under 6 months or without accepting minimum term
        $pkg = InvestmentPackage::first();
        $this->actingAs($member)->post('/investor/request-package', [
            'investment_package_id' => $pkg->id,
            'amount' => 50000,
            'duration_months' => 3,
            'accept_min_term' => '1',
        ])->assertSessionHasErrors('duration_months');

        $this->actingAs($member)->post('/investor/request-package', [
            'investment_package_id' => $pkg->id,
            'amount' => 50000,
            'duration_months' => 6,
        ])->assertSessionHasErrors('accept_min_term');

        // Member requests a package with valid minimum 6-month duration
        $this->actingAs($member)->post('/investor/request-package', [
            'investment_package_id' => $pkg->id,
            'amount' => 50000,
            'duration_months' => 6,
            'accept_min_term' => '1',
            'member_note' => 'Call me after 5 PM',
        ])->assertRedirect();

        $pkgRequest = PackageRequest::where('user_id', $member->id)->first();
        $this->assertNotNull($pkgRequest);
        $this->assertEquals(6, $pkgRequest->duration_months);
        $this->assertEquals('pending', $pkgRequest->status);

        // 4. Admin views members & requests, provides bank/mobile banking info
        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->actingAs($admin);

        $this->get('/admin/members')->assertStatus(200)->assertSee('Rahim Uddin');
        $this->get('/admin/requests')->assertStatus(200)->assertSee('Rahim Uddin');

        $this->post("/admin/requests/{$pkgRequest->id}/payment-info", [
            'payment_instructions' => 'bKash Personal: 01700000000 | DBBL A/C: 123456789',
            'admin_note' => 'Please send payment and confirm.',
        ])->assertRedirect();
        $this->assertEquals('awaiting_payment', $pkgRequest->fresh()->status);

        // 5. Member sees payment details and confirms payment with TrxID + screenshot
        $proof = UploadedFile::fake()->image('bkash-proof.png');
        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee('bKash Personal: 01700000000');

        $this->actingAs($member)->post("/investor/requests/{$pkgRequest->id}/confirm-payment", [
            'payment_method' => 'bKash',
            'member_payment_number' => '01712345678',
            'member_transaction_id' => 'TRX998877',
            'member_payment_proof' => $proof,
        ])->assertRedirect();

        $pkgRequest->refresh();
        $this->assertEquals('payment_submitted', $pkgRequest->status);
        Storage::disk('public')->assertExists($pkgRequest->member_payment_proof_path);

        // 6. Admin confirms payment received & issues formal receipt
        $receipt = UploadedFile::fake()->image('receipt.png');
        $this->actingAs($admin)->post("/admin/requests/{$pkgRequest->id}/approve", [
            'payment_receipt' => $receipt,
            'admin_note' => 'bKash verified',
        ])->assertRedirect();

        $pkgRequest->refresh();
        $this->assertEquals('approved', $pkgRequest->status);
        $this->assertNotEmpty($pkgRequest->receipt_number);
        Storage::disk('public')->assertExists($pkgRequest->payment_receipt_path);

        // 7. Member & Admin can view formal printable receipt
        $this->actingAs($member)->get("/receipt/{$pkgRequest->id}")
            ->assertStatus(200)
            ->assertSee($pkgRequest->receipt_number)
            ->assertSee('Official Payment Receipt')
            ->assertSee('TRX998877');
    }

    public function test_admin_can_create_payment_options_and_send_in_one_click(): void
    {
        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->actingAs($admin);

        // Create two reusable payment options
        $this->post('/admin/payment-options', [
            'name' => 'bKash Personal',
            'type' => 'bkash',
            'details' => 'Send Money to 01711000000',
            'is_active' => 1,
            'sort_order' => 1,
        ])->assertRedirect();

        $this->post('/admin/payment-options', [
            'name' => 'Nagad Merchant',
            'type' => 'nagad',
            'details' => 'Payment to 01811000000',
            'is_active' => 1,
            'sort_order' => 2,
        ])->assertRedirect();

        $bkash = PaymentOption::where('name', 'bKash Personal')->first();
        $this->assertNotNull($bkash);

        $this->get('/admin/payment-options')->assertStatus(200)->assertSee('bKash Personal')->assertSee('Nagad Merchant');

        // Create a member & package request
        $member = User::create([
            'name' => 'Karim',
            'phone' => '8801911223344',
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);
        $pkg = InvestmentPackage::first();
        $pkgReq = PackageRequest::create([
            'user_id' => $member->id,
            'investment_package_id' => $pkg->id,
            'amount' => 25000,
            'status' => 'pending',
        ]);

        // Admin sees multi-select option checkboxes on /admin/requests and sends specific subset
        $this->get('/admin/requests')->assertStatus(200)->assertSee('Send Selected Option(s)')->assertSee('Send All Options (2)');

        // Send only 1 option -> member portal locks payment_method with NO <select name="payment_method">
        $this->post("/admin/requests/{$pkgReq->id}/payment-info", [
            'payment_option_ids' => [$bkash->id],
        ])->assertRedirect();

        $pkgReq->refresh();
        $this->assertEquals('awaiting_payment', $pkgReq->status);
        $this->assertEquals([$bkash->id], $pkgReq->sent_payment_option_ids);

        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee('নির্ধারিত মাধ্যম')
            ->assertDontSee('name="payment_method" required');

        // Send both options (multiple selected) -> member sees selectable cards
        $nagad = PaymentOption::where('name', 'Nagad Merchant')->first();
        $this->actingAs($admin)->post("/admin/requests/{$pkgReq->id}/payment-info", [
            'payment_option_ids' => [$bkash->id, $nagad->id],
        ])->assertRedirect();

        $pkgReq->refresh();
        $this->assertStringContainsString('01711000000', $pkgReq->payment_instructions);
        $this->assertStringContainsString('01811000000', $pkgReq->payment_instructions);
        $this->assertCount(2, $pkgReq->sent_payment_option_ids);

        // Member sees selectable option cards and can submit ONLY a receipt screenshot
        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee('bKash Personal')
            ->assertSee('Nagad Merchant');

        // Legacy custom instruction (sent_payment_option_ids = null) also locks first line & hides dropdown
        $legacyReq = PackageRequest::create([
            'user_id' => $member->id,
            'investment_package_id' => $pkg->id,
            'amount' => 15000,
            'payment_instructions' => "Islami bank\nAcc: 2050 2424",
            'status' => 'awaiting_payment',
        ]);
        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee('Islami bank')
            ->assertDontSee('name="payment_method" required');

        Storage::fake('public');
        $receiptOnly = UploadedFile::fake()->image('only-receipt.png');
        $this->actingAs($member)->post("/investor/requests/{$pkgReq->id}/confirm-payment", [
            'payment_method' => 'Nagad Merchant',
            'member_payment_proof' => $receiptOnly,
        ])->assertRedirect();

        $pkgReq->refresh();
        $this->assertEquals('payment_submitted', $pkgReq->status);
        $this->assertEquals('Nagad Merchant', $pkgReq->payment_method);
        Storage::disk('public')->assertExists($pkgReq->member_payment_proof_path);
    }

    public function test_member_can_set_profile_picture_from_direct_camera(): void
    {
        Storage::fake('public');

        $member = User::create([
            'name' => 'Camera Member',
            'phone' => '8801722334455',
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // 1x1 valid PNG base64 captured from camera canvas
        $tinyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

        $this->actingAs($member)->post('/investor/profile-photo', [
            'profile_photo_data' => $tinyPng,
        ])->assertRedirect();

        $member->refresh();
        $this->assertNotNull($member->profile_photo_path);
        Storage::disk('public')->assertExists($member->profile_photo_path);

        $this->get('/media/' . $member->profile_photo_path)->assertStatus(200);
        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee($member->profile_photo_path);

        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->actingAs($admin)->get('/admin/members')
            ->assertStatus(200)
            ->assertSee($member->profile_photo_path);
    }

    public function test_admin_sends_sms_on_every_package_request_step_update(): void
    {
        config(['services.adibarta.api_key' => 'test_key']);
        Http::fake([
            'https://voice.adibarta.com/api/v1/sms/send' => Http::response([
                'status' => 'success',
                'request_id' => 101,
            ], 200),
        ]);

        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $member = User::create([
            'name' => 'SMS Investor',
            'phone' => '8801733445566',
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);
        $pkg = InvestmentPackage::first();
        $pkgReq = PackageRequest::create([
            'user_id' => $member->id,
            'investment_package_id' => $pkg->id,
            'amount' => 30000,
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        // 1. Contacted
        $this->patch("/admin/requests/{$pkgReq->id}/contacted")
            ->assertRedirect()
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'SMS notification sent'));

        // 2. Payment info sent
        $this->post("/admin/requests/{$pkgReq->id}/payment-info", [
            'payment_instructions' => "bKash Personal\n01700000000",
        ])->assertRedirect()
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'SMS notification sent'));

        // 3. Approved with formal receipt
        $this->post("/admin/requests/{$pkgReq->id}/approve", [
            'admin_note' => 'Verified',
        ])->assertRedirect()
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'SMS notification sent'));

        // 4. Rejected
        $this->patch("/admin/requests/{$pkgReq->id}/reject", [
            'admin_note' => 'Duplicate entry',
        ])->assertRedirect()
            ->assertSessionHas('success', fn ($msg) => str_contains($msg, 'SMS notification sent'));

        Http::assertSentCount(4);
        Http::assertSent(fn ($req) => $req['number'] === '8801733445566' && str_contains($req['message'], 'রসিদ নং:'));
    }

    public function test_daily_profits_credit_idempotently_and_show_member_balance_and_appreciation(): void
    {
        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $member = User::create([
            'name' => 'Tanvir Ahmed',
            'phone' => '8801755667788',
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // Package 1 has min_roi = 3, max_roi = 5 -> avg 4%/month -> 40 Tk/day on 30,000 Tk
        $pkg = InvestmentPackage::orderBy('sort_order')->first();
        $req = PackageRequest::create([
            'user_id' => $member->id,
            'investment_package_id' => $pkg->id,
            'amount' => 30000,
            'status' => 'approved',
            'approved_at' => now(),
            'receipt_number' => 'BV-TEST-0001',
        ]);

        // Run artisan command twice for same day -> should only credit ONCE
        $this->artisan('profits:credit')->assertExitCode(0);
        $this->artisan('profits:credit')->assertExitCode(0);

        $this->assertEquals(1, DailyProfit::where('package_request_id', $req->id)->count());
        $expectedDaily = round((30000 * ((float) $pkg->min_roi + (float) $pkg->max_roi) / 2) / 100 / 30, 2);
        $this->assertEquals($expectedDaily, (float) DailyProfit::where('package_request_id', $req->id)->sum('amount'));

        // Member portal displays appreciation banner, balance, daily profit history, and inspire card
        $this->actingAs($member)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee('Tanvir Ahmed')
            ->assertSee('আস্থা ও')
            ->assertSee(number_format($expectedDaily, 2))
            ->assertSee('আয় আরও বাড়ানোর সুযোগ');

        // Admin Daily Profits page renders & manual run skips duplicate
        $this->actingAs($admin)->get('/admin/profits')
            ->assertStatus(200)
            ->assertSee('Tanvir Ahmed')
            ->assertSee(number_format($expectedDaily, 2));

        $this->actingAs($admin)->post('/admin/profits/run', [
            'profit_date' => now()->toDateString(),
        ])->assertRedirect()->assertSessionHas('success', fn ($m) => str_contains($m, 'skipped 1'));
    }

    public function test_referral_code_is_required_and_commissions_distribute_up_chain(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@brandvalue.com')->first();
        $this->assertEquals('BV-ADMIN01', $admin->referral_code);

        // 1. Check referral endpoint validates valid & invalid codes
        $this->getJson('/investor/check-referral?code=BV-ADMIN01')
            ->assertStatus(200)
            ->assertJson(['valid' => true, 'code' => 'BV-ADMIN01']);

        $this->getJson('/investor/check-referral?code=INVALID999')
            ->assertStatus(404)
            ->assertJson(['valid' => false]);

        // 2. Cannot send OTP or register without valid referral code
        $this->postJson('/investor/send-otp', ['phone' => '01811223344'])
            ->assertStatus(422);

        $this->postJson('/investor/send-otp', ['phone' => '01811223344', 'referral_code' => 'BADCODE'])
            ->assertStatus(422);

        $nid = UploadedFile::fake()->image('nid-fail.jpg');
        $this->post('/investor/register', [
            'name' => 'No Ref User',
            'phone' => '01811223344',
            'otp_code' => '123456',
            'nid_image' => $nid,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('referral_code');

        $this->assertNull(User::where('phone', '8801811223344')->first());

        // 3. Build 2-level referral chain: Admin (BV-ADMIN01) -> Member A -> Member B
        $memberA = User::create([
            'name' => 'Sponsor A',
            'phone' => '8801811111111',
            'referred_by_id' => $admin->id,
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);
        $this->assertNotEmpty($memberA->referral_code);

        $memberB = User::create([
            'name' => 'Investor B',
            'phone' => '8801822222222',
            'referred_by_id' => $memberA->id,
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);

        // 4. Approve Member B's 100,000 Tk request -> distributes ONE-TIME Referral (left card / 'team') on investment
        $pkg = InvestmentPackage::orderBy('sort_order')->first();
        $req = PackageRequest::create([
            'user_id' => $memberB->id,
            'investment_package_id' => $pkg->id,
            'amount' => 100000,
            'duration_months' => 6,
            'status' => 'payment_submitted',
        ]);

        $this->actingAs($admin)->post("/admin/requests/{$req->id}/approve", [
            'admin_note' => 'Verified',
        ])->assertRedirect();

        // One-time on 100,000 investment:
        // Level 1 (Member A): 5% = 5,000.00
        // Level 2 (Admin):    8% = 8,000.00
        $this->assertDatabaseHas('referral_commissions', [
            'beneficiary_id' => $memberA->id,
            'source_user_id' => $memberB->id,
            'payout_type' => 'team',
            'period_key' => 'onetime',
            'level' => 1,
            'amount' => 5000.00,
        ]);
        $this->assertDatabaseHas('referral_commissions', [
            'beneficiary_id' => $admin->id,
            'source_user_id' => $memberB->id,
            'payout_type' => 'team',
            'period_key' => 'onetime',
            'level' => 2,
            'amount' => 8000.00,
        ]);
        $this->assertEquals(0, \App\Models\ReferralCommission::where('payout_type', 'referral')->count());

        // 5. Credit daily profit for Member B (Package 1 avg 4%/30 = 133.33)
        // -> distributes MONTHLY-ON-PROFIT Referral (right card / 'referral') pro-rata daily
        $this->artisan('profits:credit')->assertExitCode(0);
        $expectedDailyProfit = round((100000 * (((float) $pkg->min_roi + (float) $pkg->max_roi) / 2)) / 100 / 30, 2);
        $expectedL1ProfitComm = round($expectedDailyProfit * 0.05, 2);
        $expectedL2ProfitComm = round($expectedDailyProfit * 0.02, 2);

        $this->assertDatabaseHas('referral_commissions', [
            'beneficiary_id' => $memberA->id,
            'source_user_id' => $memberB->id,
            'payout_type' => 'referral',
            'level' => 1,
            'amount' => $expectedL1ProfitComm,
        ]);
        $this->assertDatabaseHas('referral_commissions', [
            'beneficiary_id' => $admin->id,
            'source_user_id' => $memberB->id,
            'payout_type' => 'referral',
            'level' => 2,
            'amount' => $expectedL2ProfitComm,
        ]);

        // Idempotency check: re-running both creates 0 duplicate entries
        $rerun = app(\App\Services\ReferralCommissionService::class)->distributeForApprovedRequest($req->fresh());
        $this->assertEquals(0, $rerun['entries_created']);
        $this->artisan('profits:credit')->assertExitCode(0);
        $this->assertEquals(4, \App\Models\ReferralCommission::count());

        // 6. Verify Welcome, Member A dashboard, and Admin Referrals / Members views display everything
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('এককালীন রেফার কমিশন')
            ->assertSee('মাসিক রেফার কমিশন');

        $this->actingAs($memberA)->get('/investor/dashboard')
            ->assertStatus(200)
            ->assertSee($memberA->referral_code)
            ->assertSee('Investor B')
            ->assertSee(number_format(5000 + $expectedL1ProfitComm, 2));

        $this->actingAs($admin)->get('/admin/referrals')
            ->assertStatus(200)
            ->assertSee('BV-ADMIN01')
            ->assertSee('Sponsor A')
            ->assertSee('Investor B')
            ->assertSee(number_format(8000 + $expectedL2ProfitComm, 2));

        $this->actingAs($admin)->get('/admin/members')
            ->assertStatus(200)
            ->assertSee('BV-ADMIN01')
            ->assertSee($memberA->referral_code);
    }

    public function test_admin_notification_sms_is_sent_on_new_member_package_request(): void
    {
        Http::fake([
            'https://voice.adibarta.com/api/v1/sms/send' => Http::response([
                'status' => 'success',
                'request_id' => 777,
            ], 200),
        ]);

        $admin = User::where('email', 'admin@brandvalue.com')->first();

        // Save admin notification SMS number dynamically in Settings
        $this->actingAs($admin)->get('/admin/settings')
            ->assertStatus(200)
            ->assertSee('Notification SMS Number');

        $this->actingAs($admin)->post('/admin/settings', [
            'settings' => [
                'admin_notification_phone' => '01799887766',
            ],
        ])->assertRedirect();

        $this->assertEquals('8801799887766', SiteSetting::getValue('admin_notification_phone'));

        $member = User::create([
            'name' => 'Kamal Hossain',
            'phone' => '8801711002233',
            'referred_by_id' => $admin->id,
            'password' => bcrypt('secret123'),
            'phone_verified_at' => now(),
            'is_admin' => false,
            'is_active' => true,
        ]);

        $pkg = InvestmentPackage::orderBy('sort_order')->first();
        $this->actingAs($member)->post('/investor/request-package', [
            'investment_package_id' => $pkg->id,
            'amount' => 25000,
            'duration_months' => 12,
            'accept_min_term' => '1',
            'member_note' => 'Call morning',
        ])->assertRedirect();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sms/send')
                && ($request['number'] ?? '') === '8801799887766'
                && str_contains((string) ($request['message'] ?? ''), 'Kamal Hossain')
                && str_contains((string) ($request['message'] ?? ''), '25,000');
        });

        // Also notifies admin on payment proof submission
        $pkgReq = PackageRequest::where('user_id', $member->id)->first();
        $this->actingAs($member)->post("/investor/requests/{$pkgReq->id}/confirm-payment", [
            'payment_method' => 'bKash',
            'member_transaction_id' => 'TRX556677',
        ])->assertRedirect();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sms/send')
                && ($request['number'] ?? '') === '8801799887766'
                && str_contains((string) ($request['message'] ?? ''), 'TRX556677');
        });

        // Also notifies admin on visitor contact message
        $this->post('/contact', [
            'name' => 'Sadia Islam',
            'email' => 'sadia@example.com',
            'phone' => '01812345678',
            'subject' => 'Investment Query',
            'message' => 'Please call me.',
        ])->assertRedirect();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sms/send')
                && ($request['number'] ?? '') === '8801799887766'
                && str_contains((string) ($request['message'] ?? ''), 'Sadia Islam');
        });
    }
}
