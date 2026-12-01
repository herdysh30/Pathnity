<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\User;
use App\Models\Vacancies;
use Illuminate\Database\Seeder;

class ApplicationsSeeder extends Seeder
{
    public function run(): void
    {
        $vacancies = Vacancies::take(6)->get();
        $users = User::where('role', 2)->take(5)->get();

        $statuses = ['pending', 'interview', 'accepted', 'rejected', 'interview-rejected'];

        foreach ($users as $uIdx => $user) {
            foreach ($vacancies as $vIdx => $vacancy) {
                if (($uIdx + $vIdx) % 2 !== 0) {
                    continue;
                }

                $status = $statuses[($uIdx + $vIdx) % count($statuses)];

                Application::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'vacancy_id' => $vacancy->id,
                    ],
                    [
                        'status' => $status,
                        'cover_letter' => "Halo, saya {$user->full_name}. Saya tertarik melamar posisi {$vacancy->title} di {$vacancy->organizer?->organization_name}.",
                        'resume' => 'resumes/B5d2JCoIzJoboCT6OBgpQlKRgz1JKTqyipuP7eHY.pdf',
                        'interview_message' => in_array($status, ['interview', 'accepted', 'interview-rejected'])
                            ? 'Selamat! Anda diundang wawancara online pada Senin pukul 10.00 WIB via Google Meet.'
                            : null,
                        'accept_message' => $status === 'accepted'
                            ? 'Selamat bergabung! Tim HR kami akan menghubungi Anda untuk proses onboarding.'
                            : null,
                    ]
                );
            }
        }
    }
}
