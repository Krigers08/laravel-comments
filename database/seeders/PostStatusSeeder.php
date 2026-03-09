<?php

namespace Database\Seeders;

use App\Models\PostStatus;
use Illuminate\Database\Seeder;

class PostStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'draft'],
            ['name' => 'published'],
            ['name' => 'scheduled'],
            ['name' => 'review'],
            ['name' => 'archived'],
            ['name' => 'deleted']
        ];

        foreach ($statuses as $status) {
            PostStatus::firstOrCreate(['name' => $status['name']], $status);
        }
    }
}
