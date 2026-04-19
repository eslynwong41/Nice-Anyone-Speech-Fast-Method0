<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Announcement::create([
                'type' => $i % 2 == 0 ? 'special' : 'normal',
                'language' => 'en',
                'description' => "Announcement {$i}",
                'status' => 1,
                'admin_id' => 1,
            ]);
        }
    }
}
