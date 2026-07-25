<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $baseName = config('app.name');
        $current_year = date('Y');
        $values = [
            'general' => [
                'light_logo' => '/assets/images/logo/logo_dark.png',
                'dark_logo' => '/assets/images/logo/logo.png',
                'favicon' => '/assets/images/logo/logo-icon.png',
                'site_name' => $baseName,
                'copyright_text' => "Copyright {$current_year} © {$baseName} theme by pixelstrap",
                'right_side_footer' => "Hand crafted & made with",
                'footer_icon'=>'/assets/images/svg/heart.svg'
            ],
            'google_reCaptcha' => [
                'site_key' => null,
                'secret' => null,
                'status' => 1,
            ],
            'social_login' => [
                'google' => [
                    'google_client_id' => null,
                    'google_client_secret' => null,
                    'google_redirect_url' => null,
                    'google_login_status' => 1,
                ],

                'facebook' => [
                    'facebook_client_id' => null,
                    'facebook_client_secret' => null,
                    'facebook_redirect_url' => null,
                    'facebook_login_status' => 1,
                ],
            ],
        ];

        Setting::updateOrCreate(['values' => $values]);
    }
}
