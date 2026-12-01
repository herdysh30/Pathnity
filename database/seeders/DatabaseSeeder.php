<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo Admin Account
        User::firstOrCreate(
            ['email' => 'admin@pathnity.test'],
            [
                'first_name' => 'Admin',
                'last_name' => 'Pathnity',
                'username' => 'admin_pathnity',
                'password' => Hash::make('password'),
                'gender' => 'Male',
                'phone_number' => '081100000001',
                'birth_date' => '1998-01-01',
                'address' => 'Bandung, Jawa Barat',
                'headline' => 'Platform Administrator',
                'role' => 0,
            ]
        );

        // Demo Regular User Account
        $demoUser = User::firstOrCreate(
            ['email' => 'user@pathnity.test'],
            [
                'first_name' => 'Herdy',
                'last_name' => 'Syafrudin',
                'username' => 'herdy_user',
                'password' => Hash::make('password'),
                'gender' => 'Male',
                'phone_number' => '081200000002',
                'birth_date' => '2002-05-15',
                'address' => 'Bandung, Jawa Barat',
                'headline' => 'Fullstack Web Developer & Community Volunteer',
                'role' => 2,
            ]
        );

        if ($demoUser->experiences()->count() === 0) {
            Experience::create([
                'user_id' => $demoUser->id,
                'title' => 'Backend Developer Intern',
                'company' => 'PT. Inovasi Digital Nusantara',
                'location' => 'Bandung, Jawa Barat',
                'start_date' => '2024-02-01',
                'end_date' => '2024-08-01',
                'is_current' => false,
                'description' => 'Mengembangkan REST API menggunakan Laravel, optimasi query database, dan integrasi OAuth.',
            ]);
        }

        if ($demoUser->educations()->count() === 0) {
            Education::create([
                'user_id' => $demoUser->id,
                'institution' => 'Universitas Pasundan',
                'degree' => 'S1 Teknik Informatika',
                'field_of_study' => 'Software Engineering',
                'start_year' => 2022,
                'end_year' => 2026,
                'description' => 'Fokus pada pengembangan aplikasi web, basis data, dan sistem terdistribusi.',
            ]);
        }

        if ($demoUser->skills()->count() === 0) {
            foreach (['Laravel', 'PHP', 'Tailwind CSS', 'SQLite / MySQL', 'REST API'] as $skill) {
                Skill::create([
                    'user_id' => $demoUser->id,
                    'name' => $skill,
                    'level' => 'Intermediate',
                ]);
            }
        }

        User::factory(8)->create();

        $this->call([
            CategorySeeder::class,
            TypeSeeder::class,
            OrganizerSeeder::class,
            VacanciesSeeder::class,
            BlogSeeder::class,
            ApplicationsSeeder::class,
        ]);
    }
}
