<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Employee::create([
            'NIP'     => '999060800',
            'email'    => 'naflah@bsp.go.id',
            'role'    => 'admin',
            'Password' => bcrypt('password'),
            'KodeFungsi' => 3,
            'KodeJabatan' => 1,
        ]);
    }
}
