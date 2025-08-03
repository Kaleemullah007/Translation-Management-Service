<?php

namespace Database\Seeders;

use App\Models\Translation;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $batchSize = 1000;
        $total = 100000;

        for ($i = 0; $i < $total / $batchSize; $i++) {
            $translations = Translation::factory()->count($batchSize)->make()->toArray();

            // Bulk insert
            Translation::insert($translations);

            echo 'Batch '.($i + 1)."\n";
        }

    }
}
