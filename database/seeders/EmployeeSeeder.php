<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::create([
            'name' => 'Budi Santoso',
            'age' => 25,
            'address' => 'Jl. Melati Indah No. 10 Jakarta',
            'phone' => '081234567890'
        ]);

        Employee::create([
            'name' => 'Sinta Maharani',
            'age' => 28,
            'address' => 'Jl. Anggrek Putih No. 21 Bandung',
            'phone' => '081298765432'
        ]);

        Employee::create([
            'name' => 'Andi Pratama',
            'age' => 30,
            'address' => 'Jl. Kenanga Raya No. 8 Surabaya',
            'phone' => '081345678901'
        ]);
    }
}