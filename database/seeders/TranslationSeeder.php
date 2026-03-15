<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Translation;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // You can use factories to create sample translations
        if (Translation::count() > 0) {
            $this->command->info('Translations already seeded. Skipping translation seeding.');
            return;
        }
        Translation::factory()->count(10000)->create();
    }
}
