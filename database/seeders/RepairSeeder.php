<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Repair;

class RepairSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $repairs = [
        [
            'user_id' => 2,
            'device_type' => 'Laptop',
            'symptoms' => 'Laptop not powering on',
            'suspected_components' => 'Battery',
            'repair_mode' => 'chat',
            'status' => 'active'
        ],
        [
            'user_id' => 2,
            'device_type' => 'Laptop',
            'symptoms' => 'Screen flickering',
            'suspected_components' => 'Display cable',
            'repair_mode' => 'camera',
            'status' => 'completed'
        ],
        ];
        foreach ($repairs as $repair) {
            Repair::firstOrCreate($repair);
        }
    }
}
