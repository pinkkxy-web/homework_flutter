<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentsSeeder extends Seeder
{
    public function run()
    {
        $khmerNames = [
            'វួច​​ លីម',
            'បួ សម្បត្តិ',
            'គី​ ដារា',
            'លីវ​​ ស៊ីង',
            'មុម វិសាល',
            'រី បញ្ញា',
            'លី​ ហេង',
            'សាយ ណារី',
            'ខិន ឡយ',
            'សុខ​ រីសា',
        ];

        $latinNames = [
            'Vouch Lim',
            'Bour Sambath',
            'Ke Dara',
            'Liv Sing',
            'Mom Visal',
            'Ry Panha',
            'Ly Heng',
            'Say Nary',
            'Kin Lay',
            'Sok Rysa',
        ];

        // Clear table first (optional)
        Student::truncate();

        for ($i = 0; $i < count($khmerNames); $i++) {
            Student::create([
                'khmer_name' => $khmerNames[$i],
                'latin_name' => $latinNames[$i],
                'gender'     => ['male', 'female', 'other'][array_rand(['male', 'female', 'other'])],
                'dob'        => now()->subYears(rand(10, 50))->format('Y-m-d'),
                'address'    => 'Some address ' . ($i + 1),
                'tel'        => '012-' . rand(100, 999) . '-' . rand(1000, 9999),
            ]);
        }
    }
}