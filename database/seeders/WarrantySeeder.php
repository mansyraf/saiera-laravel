<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Warranty;

class WarrantySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warranties = [
        [
            'repair_id' => 2,
            'component_name' => 'Battery',
            'serial_number' => 'BAT123456',
            'provider' => 'TechFix',
            'warranty_duration' => 6,
            'warranty_start_date' => now(),
            'warranty_end_date' => now()->addMonths(6)
        ]
        ];

        foreach ($warranties as $warranty) {
            Warranty::firstOrCreate($warranty);
        }
    }
}
