<?php

namespace Database\Seeders;

use App\Models\BookmMnagement;
use Illuminate\Database\Seeder;

class BookmMnagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BookmMnagement::factory(20)->create();
    }
}
    