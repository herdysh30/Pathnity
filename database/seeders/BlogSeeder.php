<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'Tips Interview Kerja Agar Lolos Tahap HR & User',
                'author' => 'Tim Redaksi Pathnity',
                'slug' => 'tips-interview',
                'image' => 'blogs/meeting-2284501_1280.jpg',
                'category_id' => 3,
                'description' => 'Persiapkan diri sebelum wawancara dengan riset mendalam tentang perusahaan, latihan metode STAR untuk menjawab pertanyaan perilaku, dan siapkan pertanyaan balik yang menunjukkan antusiasme Anda terhadap peran yang dilamar.',
            ],
            [
                'title' => 'Cara Membuat CV ATS-Friendly yang Menarik Recruiter',
                'author' => 'Tim Redaksi Pathnity',
                'slug' => 'tips-membuat-cv',
                'image' => 'blogs/desk-3139127_1280.jpg',
                'category_id' => 3,
                'description' => 'Gunakan struktur yang bersih, fokus pada pencapaian terukur dengan angka, dan sesuaikan kata kunci keahlian dengan deskripsi lowongan kerja agar CV Anda mudah terbaca oleh sistem ATS maupun HRD.',
            ],
            [
                'title' => 'Perbedaan Resume dan CV serta Kapan Menggunakannya',
                'author' => 'Herdy S',
                'slug' => 'tips-membuat-resume',
                'image' => 'blogs/office-desk-6952919_1280.jpg',
                'category_id' => 3,
                'description' => 'Memahami perbedaan resume satu halaman yang ringkas untuk posisi industri dan CV komprehensif untuk kebutuhan akademik atau riset membantu Anda mengirim dokumen lamaran yang tepat sasaran.',
            ],
            [
                'title' => 'Menulis Cover Letter Singkat Namun Berdampak',
                'author' => 'Herdy S',
                'slug' => 'tips-membuat-cover-letter',
                'image' => 'blogs/mug-6966047_1280.jpg',
                'category_id' => 3,
                'description' => 'Cover letter bukan sekadar mengulang isi CV. Ceritakan motivasi utama Anda, hubungkan pengalaman relevan dengan tantangan perusahaan, dan tutup dengan ajakan diskusi yang profesional.',
            ],
            [
                'title' => 'Membangun Portofolio Online untuk Fresh Graduate',
                'author' => 'Tim Redaksi Pathnity',
                'slug' => 'membangun-portofolio-online',
                'image' => 'blogs/laptop-6062423_1280.jpg',
                'category_id' => 1,
                'description' => 'Tampilkan studi kasus proyek nyata, dokumentasi kode, atau pengalaman volunteer Anda secara terstruktur agar perekrut dapat melihat bukti kemampuan Anda secara langsung.',
            ],
            [
                'title' => 'Panduan Memulai Karier di Bidang Web Development',
                'author' => 'Herdy S',
                'slug' => 'panduan-karier-web-development',
                'image' => 'blogs/workspace-1280538_1280.jpg',
                'category_id' => 1,
                'description' => 'Pelajari fondasi HTML, CSS, JavaScript, serta arsitektur backend modern sebelum mendalami framework populer seperti Laravel dan Tailwind CSS untuk membangun aplikasi skala produksi.',
            ],
            [
                'title' => 'Manfaat Mengikuti Kegiatan Volunteer Bagi Pengembangan Diri',
                'author' => 'Tim Redaksi Pathnity',
                'slug' => 'manfaat-kegiatan-volunteer',
                'image' => 'blogs/journey-1130732_1280.jpg',
                'category_id' => 4,
                'description' => 'Kegiatan kerelawanan melatih kepemimpinan, empati sosial, komunikasi lintas tim, serta memperluas jejaring profesional yang sangat dihargai di dunia kerja modern.',
            ],
            [
                'title' => 'Mengelola Keseimbangan Kerja dan Kesehatan Mental',
                'author' => 'Tim Redaksi Pathnity',
                'slug' => 'keseimbangan-kerja-dan-kesehatan-mental',
                'image' => 'blogs/man-597178_1280.jpg',
                'category_id' => 3,
                'description' => 'Menetapkan batasan waktu kerja, menjaga komunikasi sehat dengan tim, dan meluangkan waktu istirahat berkualitas merupakan kunci produktivitas jangka panjang.',
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::firstOrCreate(['slug' => $blog['slug']], $blog);
        }
    }
}
