<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'chalisa',
                'lastname' => 'Azizah',
                'email' => 'chalisa.azizah@gmail.com',
                'age' => 20,
                'position_id' => 1
            ],
            [
                'firstname' => 'farisah',
                'lastname' => 'zaina',
                'email' => 'farisah.zaina@gmail.com',
                'age' => 25,
                'position_id' => 2
            ],
            [
                'firstname' => 'nurul',
                'lastname' => 'widad',
                'email' => 'nurul.widad@gmail.com',
                'age' => 45,
                'position_id' => 3
            ],
        ]);
    }
}
