<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'name' => 'Ahmed Khan',
                'designation' => 'Senior Flutter Developer',
                'joining_date' => Carbon::today()->subYears(7)->toDateString(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sara Thomas',
                'designation' => 'UI/UX Designer',
                'joining_date' => Carbon::today()->subYears(5)->toDateString(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rahul Nair',
                'designation' => 'Backend Developer',
                'joining_date' => Carbon::today()->subYears(3)->toDateString(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Aisha Ali',
                'designation' => 'Project Manager',
                'joining_date' => Carbon::today()->subYears(8)->toDateString(),
                'status' => 'inactive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'John Mathew',
                'designation' => 'QA Engineer',
                'joining_date' => Carbon::today()->subYears(6)->toDateString(),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}