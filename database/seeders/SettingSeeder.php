<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'store_name' => 'City Auto Tech',
            'currency' => '$',
            'whatsapp_number' => '+212600000000',
            'low_stock_threshold' => '5',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
