<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Tagseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = ['mobile', 'web', 'desktop', 'api', 'database', 'ui', 'ux', 'performance', 'security', 'accessibility'];



        foreach ($tags as $tag) {
            if (!Tag::where('name', $tag)->exists()) {

                Tag::create(['name' => $tag]);
            }
        }

        $this->command->info('Seeded tags.');
    }
}
