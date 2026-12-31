<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\HeroSlide;
use App\Models\InvestmentPackage;
use App\Models\LeadershipRank;
use App\Models\MarketingPayout;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InvestmentPlanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Admin Account (Root Sponsor with Referral Code)
        $existingAdmin = User::where('email', 'admin@brandvalue.com')->first();
        if ($existingAdmin) {
            $existingAdmin->update([
                'name' => 'Brand Value Admin',
                'password' => Hash::make('admin1234'),
                'is_admin' => true,
                'referral_code' => $existingAdmin->referral_code ?: 'BV-ADMIN01',
            ]);
        } else {
            User::create([
                'name' => 'Brand Value Admin',
                'email' => 'admin@brandvalue.com',
                'password' => Hash::make('admin1234'),
                'is_admin' => true,
                'referral_code' => 'BV-ADMIN01',
            ]);
        }

        // Backfill referral codes for any existing users without one
        User::whereNull('referral_code')->orWhere('referral_code', '')->get()->each(function (User $u) {
            $u->update(['referral_code' => User::generateUniqueReferralCode($u->is_admin ? 'BV-ADMIN' : 'BV-')]);
        });

        // 2. Site Settings (Dynamic — nothing hardcoded)
        $settings = [
            ['key' => 'brand_name', 'value' => 'Brand Value', 'group' => 'general', 'label' => 'Brand Name', 'type' => 'text'],
            ['key' => 'logo_initials', 'value' => 'BV', 'group' => 'general', 'label' => 'Logo Initials (shown if no logo image uploaded)', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => null, 'group' => 'general', 'label' => 'Website Logo (PNG/JPG/SVG/WEBP)', 'type' => 'image'],
            ['key' => 'site_favicon', 'value' => null, 'group' => 'general', 'label' => 'Website Favicon (PNG/ICO/SVG)', 'type' => 'image'],
            ['key' => 'project_title', 'value' => 'PSP & PSH Entrepreneur Project', 'group' => 'general', 'label' => 'Project Title', 'type' => 'text'],
            ['key' => 'project_subtitle', 'value' => 'মার্কেটিং ও ইনভেস্টমেন্ট প্ল্যান', 'group' => 'general', 'label' => 'Project Subtitle', 'type' => 'text'],
            ['key' => 'currency_symbol', 'value' => '৳', 'group' => 'general', 'label' => 'Currency Symbol', 'type' => 'text'],
            ['key' => 'footer_text', 'value' => '© 2026 Brand Value — PSP & PSH Entrepreneur Project. All rights reserved.', 'group' => 'general', 'label' => 'Footer Copyright Text', 'type' => 'text'],

            ['key' => 'hero_badge', 'value' => 'PSP & PSH Entrepreneur Project', 'group' => 'hero', 'label' => 'Hero Badge Text', 'type' => 'text'],
            ['key' => 'hero_headline', 'value' => 'Build Sustainable Wealth With Structured ROI & Share Growth', 'group' => 'hero', 'label' => 'Hero Headline', 'type' => 'text'],
            ['key' => 'hero_description', 'value' => 'Join our transparent entrepreneur investment ecosystem featuring monthly ROI packages, 5-layer team & referral payouts, leadership rank rewards, and live portfolio company shares.', 'group' => 'hero', 'label' => 'Hero Description', 'type' => 'textarea'],

            ['key' => 'packages_section_title', 'value' => '১. ইনভেস্টমেন্ট প্যাকেজ এবং মাসিক আর.ও.আই (Monthly ROI)', 'group' => 'sections', 'label' => 'Packages Section Title', 'type' => 'text'],
            ['key' => 'payouts_section_title', 'value' => '২. রেফার কমিশন (Referral Commission)', 'group' => 'sections', 'label' => 'Payouts Section Title', 'type' => 'text'],
            ['key' => 'ranks_section_title', 'value' => '৩. নেতৃত্ব পদমর্যাদা, বোনাস এবং ইনসেন্টিভ (Leadership Ranks)', 'group' => 'sections', 'label' => 'Ranks Section Title', 'type' => 'text'],
            ['key' => 'companies_section_title', 'value' => 'পোর্টফোলিও কোম্পানি ও শেয়ার পারফরম্যান্স (Companies & Share Growth)', 'group' => 'sections', 'label' => 'Companies Section Title', 'type' => 'text'],

            ['key' => 'whatsapp_number', 'value' => '8801700000000', 'group' => 'whatsapp', 'label' => 'WhatsApp Number (with country code, digits only e.g. 8801700000000)', 'type' => 'text'],
            ['key' => 'whatsapp_message', 'value' => 'Hello! I want to learn more about the PSP & PSH Entrepreneur Project investment plan.', 'group' => 'whatsapp', 'label' => 'Default WhatsApp Message', 'type' => 'textarea'],
            ['key' => 'whatsapp_button_label', 'value' => 'Chat on WhatsApp', 'group' => 'whatsapp', 'label' => 'WhatsApp Button Label', 'type' => 'text'],

            ['key' => 'contact_email', 'value' => 'info@brandvalue.com', 'group' => 'contact', 'label' => 'Contact Email', 'type' => 'email'],
            ['key' => 'contact_phone', 'value' => '+880 1700-000000', 'group' => 'contact', 'label' => 'Display Phone Number', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Dhaka, Bangladesh', 'group' => 'contact', 'label' => 'Office Address', 'type' => 'text'],

            ['key' => 'adibarta_base_url', 'value' => 'https://voice.adibarta.com/api/v1', 'group' => 'sms', 'label' => 'Adi Barta SMS API Base URL', 'type' => 'text'],
            ['key' => 'adibarta_api_key', 'value' => 'adb_4573bbf3171f0a329548b8c9be5d6413352540a6a1478790', 'group' => 'sms', 'label' => 'Adi Barta SMS API Key', 'type' => 'text'],
            ['key' => 'adibarta_gateway_id', 'value' => '22', 'group' => 'sms', 'label' => 'Adi Barta Gateway ID (Sender: 8809643214620)', 'type' => 'text'],
            ['key' => 'admin_notification_phone', 'value' => null, 'group' => 'sms', 'label' => 'Notification SMS Number (Admin phone for new package request alerts)', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            $existing = SiteSetting::where('key', $setting['key'])->first();
            if ($existing) {
                $existing->update([
                    'group' => $setting['group'],
                    'label' => $setting['label'],
                    'type' => $setting['type'],
                ]);
            } else {
                SiteSetting::create($setting);
            }
        }
        SiteSetting::clearCache();

        // 3. Investment Packages (from plan image)
        if (InvestmentPackage::count() === 0) {
            $packages = [
                [
                    'name' => 'প্যাকেজ ১ (Package 1)',
                    'min_amount' => 1000,
                    'max_amount' => 50000,
                    'range_label' => '১,০০০ - ৫০,০০০ টাকা',
                    'min_roi' => 3.00,
                    'max_roi' => 5.00,
                    'roi_label' => '৩% - ৫%',
                    'description' => 'Ideal starter tier for new entrepreneurs looking for steady monthly returns.',
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'প্যাকেজ ২ (Package 2)',
                    'min_amount' => 50000,
                    'max_amount' => 150000,
                    'range_label' => '৫০,০০০ - ১.৫ লক্ষ টাকা',
                    'min_roi' => 5.00,
                    'max_roi' => 7.00,
                    'roi_label' => '৫% - ৭%',
                    'description' => 'Most popular growth package with balanced monthly ROI and team leverage.',
                    'is_featured' => true,
                    'is_active' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'প্যাকেজ ৩ (Package 3)',
                    'min_amount' => 150000,
                    'max_amount' => null,
                    'range_label' => '১.৫ লক্ষ+ টাকা',
                    'min_roi' => 7.00,
                    'max_roi' => 10.00,
                    'roi_label' => '৭% - ১০%',
                    'description' => 'Executive tier unlocking maximum monthly ROI and priority leadership benefits.',
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($packages as $pkg) {
                InvestmentPackage::create($pkg);
            }
        }

        // 4. Marketing Payouts (Team Commission & Referral Commission from plan image)
        if (MarketingPayout::count() === 0) {
            $payouts = [
                // Team Commission
                ['type' => 'team', 'level_label' => '১ (1st Layer)', 'percentage' => 5.00, 'percentage_label' => '৫%', 'sort_order' => 1],
                ['type' => 'team', 'level_label' => '২ (2nd Layer)', 'percentage' => 8.00, 'percentage_label' => '৮%', 'sort_order' => 2],
                ['type' => 'team', 'level_label' => '৩ (3rd Layer)', 'percentage' => 3.00, 'percentage_label' => '৩%', 'sort_order' => 3],
                ['type' => 'team', 'level_label' => '৪ (4th Layer)', 'percentage' => 2.00, 'percentage_label' => '২%', 'sort_order' => 4],
                ['type' => 'team', 'level_label' => '৫ (5th Layer)', 'percentage' => 1.00, 'percentage_label' => '১%', 'sort_order' => 5],

                // Referral Commission
                ['type' => 'referral', 'level_label' => 'জেনারেশন ১ (1st Gen)', 'percentage' => 5.00, 'percentage_label' => '৫%', 'sort_order' => 1],
                ['type' => 'referral', 'level_label' => 'জেনারেশন ২ (2nd Gen)', 'percentage' => 2.00, 'percentage_label' => '২%', 'sort_order' => 2],
                ['type' => 'referral', 'level_label' => 'জেনারেশন ৩ (3rd Gen)', 'percentage' => 1.00, 'percentage_label' => '১%', 'sort_order' => 3],
                ['type' => 'referral', 'level_label' => 'জেনারেশন ৪ (4th Gen)', 'percentage' => 0.50, 'percentage_label' => '০.৫০%', 'sort_order' => 4],
                ['type' => 'referral', 'level_label' => 'জেনারেশন ৫ (5th Gen)', 'percentage' => 0.50, 'percentage_label' => '০.৫০%', 'sort_order' => 5],
            ];

            foreach ($payouts as $payout) {
                MarketingPayout::create($payout);
            }
        }

        // 5. Leadership Ranks (from plan image)
        if (LeadershipRank::count() === 0) {
            $ranks = [
                [
                    'rank_code' => '১. MO',
                    'rank_name' => 'Marketing Officer',
                    'target_label' => '৫ লক্ষ মোট লক্ষ্য (২.৫L + ২.৫L)',
                    'monthly_bonus' => 1500,
                    'bonus_label' => '১,৫০০ টাকা',
                    'incentive' => 'স্মার্টফোন',
                    'sort_order' => 1,
                ],
                [
                    'rank_code' => '২. MEx',
                    'rank_name' => 'Marketing Executive',
                    'target_label' => '১০ লক্ষ মোট লক্ষ্য (৫L + ৫L, min 5L single leg)',
                    'monthly_bonus' => 3000,
                    'bonus_label' => '৩,০০০ টাকা',
                    'incentive' => 'কক্সবাজার ট্যুর',
                    'sort_order' => 2,
                ],
                [
                    'rank_code' => '৩. MM',
                    'rank_name' => 'Marketing Manager',
                    'target_label' => '২০ লক্ষ মোট লক্ষ্য (১০L + ১০L, min 10L single leg)',
                    'monthly_bonus' => 6000,
                    'bonus_label' => '৬,০০০ টাকা',
                    'incentive' => 'ট্যুর ফান্ড',
                    'sort_order' => 3,
                ],
                [
                    'rank_code' => '৪. AGM',
                    'rank_name' => 'Assistant General Manager',
                    'target_label' => '৪০ লক্ষ মোট লক্ষ্য (২০L + ২০L)',
                    'monthly_bonus' => 12000,
                    'bonus_label' => '১২,০০০ টাকা',
                    'incentive' => 'গাড়ি ফান্ড',
                    'sort_order' => 4,
                ],
                [
                    'rank_code' => '৫. DGD',
                    'rank_name' => 'Deputy General Manager',
                    'target_label' => '১ কোটি মোট লক্ষ্য (৫০L + ৫০L)',
                    'monthly_bonus' => 25000,
                    'bonus_label' => '২৫,০০০ টাকা',
                    'incentive' => 'বাড়ি ফান্ড',
                    'sort_order' => 5,
                ],
                [
                    'rank_code' => '৬. GM',
                    'rank_name' => 'General Manager',
                    'target_label' => '২ কোটি মোট লক্ষ্য (১ কোটি + ১ কোটি)',
                    'monthly_bonus' => 50000,
                    'bonus_label' => '৫০,০০০ টাকা',
                    'incentive' => '১% কোম্পানির প্রফিট শেয়ার',
                    'sort_order' => 6,
                ],
                [
                    'rank_code' => '৭. EDC',
                    'rank_name' => 'Executive Director Club',
                    'target_label' => '৫ কোটি মোট লক্ষ্য (২.৫ কোটি + ২.৫ কোটি)',
                    'monthly_bonus' => 100000,
                    'bonus_label' => '১,০০,০০০ টাকা (১ লক্ষ)',
                    'incentive' => 'বিদেশ ভ্রমণ ফান্ড ও কোম্পানির ২% প্রফিট শেয়ার',
                    'sort_order' => 7,
                ],
            ];

            foreach ($ranks as $rank) {
                LeadershipRank::create($rank);
            }
        }

        // 6. Initial Portfolio Companies (Admin can add/edit/delete dynamically)
        if (Company::count() === 0) {
            $companies = [
                [
                    'name' => 'PSP Agro & Tech Ltd.',
                    'sector' => 'AgriTech & Supply Chain',
                    'share_value' => 1250.00,
                    'total_shares' => 10000,
                    'shares_sold' => 7450,
                    'growth_percent' => 18.40,
                    'description' => 'High-yield sustainable agriculture and cold-chain distribution network.',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'PSH Retail & Commerce',
                    'sector' => 'E-Commerce & FMCG',
                    'share_value' => 850.00,
                    'total_shares' => 15000,
                    'shares_sold' => 11200,
                    'growth_percent' => 14.75,
                    'description' => 'Fast-growing omnichannel consumer goods and franchise retail brand.',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'BrandValue Digital Ventures',
                    'sector' => 'FinTech & Software',
                    'share_value' => 2100.00,
                    'total_shares' => 8000,
                    'shares_sold' => 5600,
                    'growth_percent' => 24.10,
                    'description' => 'Enterprise digital infrastructure, payment solutions, and SaaS platforms.',
                    'sort_order' => 3,
                ],
            ];

            foreach ($companies as $company) {
                Company::create($company);
            }
        }

        // 7. Hero Slider Banners (Admin can add/edit/delete dynamically)
        if (HeroSlide::count() === 0) {
            $slides = [
                [
                    'badge' => 'PSP & PSH Entrepreneur Project',
                    'title' => 'সহজ ও স্বচ্ছ বিনিয়োগে নিয়মিত মাসিক আয়',
                    'subtitle' => '১,০০০ টাকা থেকে শুরু করে প্রতি মাসে ৩% থেকে ১০% পর্যন্ত সম্ভাব্য লাভ এবং সহজ ড্যাশবোর্ড সুবিধা।',
                    'cta_text' => 'প্যাকেজগুলো দেখুন',
                    'cta_link' => '#packages',
                    'bg_gradient' => 'from-navy-950 via-navy-900 to-indigo-950',
                    'sort_order' => 1,
                ],
                [
                    'badge' => '৫ লেয়ার মার্কেটিং পে-আউট',
                    'title' => 'টিম ও রেফারেল কমিশন থেকে বাড়তি উপার্জন',
                    'subtitle' => 'আপনার টিমের ৫টি লেয়ার ও ৫টি জেনারেশন থেকে আকর্ষণীয় কমিশন উপার্জনের সুবর্ণ সুযোগ।',
                    'cta_text' => 'কমিশন হিসাব দেখুন',
                    'cta_link' => '#payouts',
                    'bg_gradient' => 'from-emerald-950 via-navy-900 to-teal-900',
                    'sort_order' => 2,
                ],
                [
                    'badge' => 'লিডারশিপ র‍্যাংক ও পুরস্কার',
                    'title' => 'মাসিক ফিক্সড বোনাস ও গাড়ি-বাড়ি ফান্ড জিতুন',
                    'subtitle' => 'MO থেকে EDC পর্যন্ত ৭টি র‍্যাংকে মাসে ১,৫০০ থেকে ১,০০,০০০ টাকা বোনাস ও বিশেষ পুরস্কার।',
                    'cta_text' => 'র‍্যাংক সুবিধা দেখুন',
                    'cta_link' => '#ranks',
                    'bg_gradient' => 'from-indigo-950 via-purple-950 to-navy-900',
                    'sort_order' => 3,
                ],
            ];

            foreach ($slides as $slide) {
                HeroSlide::create($slide);
            }
        }
    }
}
