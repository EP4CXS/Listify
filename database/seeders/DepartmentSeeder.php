<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'College of Art and Science',
            'College of Teacher Education',
            'College of Information and Education',
            'College of Business Management',
            'College of Engineering and Technology',
        ];

        foreach ($departments as $name) {
            Department::updateOrCreate([
                'name' => $name,
            ], [
                'code' => strtoupper(substr(preg_replace('/[^A-Z]/', '', $name), 0, 4)),
                'description' => "{$name} department.",
            ]);
        }
    }
}
