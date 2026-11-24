<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        // Два пола: Мужской и Женский
        Gender::factory()->count(2)->create();
    }
}
