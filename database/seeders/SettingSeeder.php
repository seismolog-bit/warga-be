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
        $settings = [
            ['key' => 'restaurant_name', 'value' => 'Warmindo Bang Gaga'],
            ['key' => 'restaurant_address', 'value' => 'Jl. Kelapa Dua Raya No. 1, Tangerang'],
            ['key' => 'restaurant_phone', 'value' => '081234567890'],
            ['key' => 'tax_percentage', 'value' => '10'],
            ['key' => 'service_fee', 'value' => '0'],
            ['key' => 'currency_symbol', 'value' => 'Rp'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], ['value' => $setting['value']]);
        }
    }
}
