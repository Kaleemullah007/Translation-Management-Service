<?php

namespace App\Console\Commands;

use App\Models\Translation;
use Illuminate\Console\Command;

class PopulateTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'populate:translations {count=100000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate the translations table with fake data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->argument('count');

        $this->info("Creating $count translations...");

        Translation::factory($count)->create();

        $this->info("$count translations created successfully.");
    }
}
