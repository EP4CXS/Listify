<?php

namespace Database\Seeders;

use App\Models\DeanLister;
use Illuminate\Database\Seeder;

class DeanListerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DeanLister::factory()->count(25)->create();
    }
}
