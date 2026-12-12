<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'center_name'    => 'Gabriella Children\'s Rehabilitation Centre',
            'center_email'   => 'info@gabriellacentre.or.tz',
            'center_phone'   => '+255 754 201 030',
            'center_address' => 'Mnadani, Hai District, Kilimanjaro, Tanzania',
            'center_website' => 'gabriellacentre.or.tz',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}