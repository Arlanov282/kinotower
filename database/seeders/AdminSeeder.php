<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Админ по умолчанию: admin@kinotower.ru / admin123
        Admin::factory()->create([
            'name' => 'Администратор',
            'email' => 'admin@kinotower.ru',
            'password' => 'admin123',
        ]);
    }
}
