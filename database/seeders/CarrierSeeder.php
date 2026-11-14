<?php

namespace Database\Seeders;

use App\Enums\CarrierType;
use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            [
                'name' => 'Maersk Line',
                'code' => 'MAEU',
                'type' => CarrierType::SEA,
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+45 33 63 33 63',
                'description' => 'World leading container shipping and integrated logistics provider operating across 130 countries.',
                'is_active' => true,
            ],
            [
                'name' => 'Mediterranean Shipping Co.',
                'code' => 'MSCU',
                'type' => CarrierType::SEA,
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'description' => 'Global container transport and logistics enterprise operating modern neo-panamax containerships.',
                'is_active' => true,
            ],
            [
                'name' => 'Evergreen Marine Corp.',
                'code' => 'EGLV',
                'type' => CarrierType::SEA,
                'contact_email' => 'service@evergreen-marine.com',
                'contact_phone' => '+886 2 2505 7766',
                'description' => 'Major ocean freight carrier operating ultra-large container vessels on transpacific & Europe routes.',
                'is_active' => true,
            ],
            [
                'name' => 'Emirates SkyCargo',
                'code' => 'EK',
                'type' => CarrierType::AIR,
                'contact_email' => 'cargo@emirates.com',
                'contact_phone' => '+971 4 707 1111',
                'description' => 'Premier air freight division connecting global hubs through modern Boeing 777F freighters.',
                'is_active' => true,
            ],
            [
                'name' => 'DHL Express Aviation',
                'code' => 'DHL',
                'type' => CarrierType::AIR,
                'contact_email' => 'aviation@dhl.com',
                'contact_phone' => '+49 228 1820',
                'description' => 'Time-definite international express air cargo network connecting 220+ countries and territories.',
                'is_active' => true,
            ],
            [
                'name' => 'DB Schenker Overland',
                'code' => 'DBS',
                'type' => CarrierType::LAND,
                'contact_email' => 'logistics@dbschenker.com',
                'contact_phone' => '+49 201 8781 0',
                'description' => 'Comprehensive road & intermodal freight network spanning pan-European and cross-border corridors.',
                'is_active' => true,
            ],
        ];

        foreach ($carriers as $data) {
            Carrier::firstOrCreate(['code' => $data['code']], $data);
        }
    }
}
