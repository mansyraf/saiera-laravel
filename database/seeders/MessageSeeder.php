<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Message;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
        [
            'repair_id' => 2,
            'sender' => 'user',
            'content' => 'My laptop is not turning on'
        ],
        [
            'repair_id' => 2,
            'sender' => 'ai',
            'content' => 'The battery may be faulty. Please check the connector.'
        ]
        ];

        foreach ($messages as $message) {
            Message::firstOrCreate($message);
        }
    }
}
