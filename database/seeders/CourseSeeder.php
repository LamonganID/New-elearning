<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Seed sample courses and lessons.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Belajar Laravel Dasar',
                'slug' => 'belajar-laravel-dasar',
                'description' => 'Pelajari dasar Laravel, mulai dari routing hingga membangun aplikasi web sederhana.',
                'status' => 'published',
                'lessons' => [
                    'Pengenalan Laravel dan instalasi',
                    'Routing dan controller',
                    'Blade dan layout aplikasi',
                ],
            ],
            [
                'title' => 'PHP untuk Web Development',
                'slug' => 'php-web-development',
                'description' => 'Materi dasar PHP untuk memahami sintaks, pengolahan form, dan koneksi database.',
                'status' => 'published',
                'lessons' => [
                    'Sintaks dan tipe data PHP',
                    'Form dan validasi input',
                    'Menghubungkan PHP dengan database',
                ],
            ],
            [
                'title' => 'Dasar-Dasar SQL',
                'slug' => 'dasar-dasar-sql',
                'description' => 'Pelajari cara membaca dan mengelola data menggunakan query SQL.',
                'status' => 'draft',
                'lessons' => [
                    'Mengenal tabel dan SELECT',
                    'Filter data dengan WHERE',
                    'Relasi tabel dan JOIN',
                ],
            ],
        ];

        foreach ($courses as $courseData) {
            $lessonTitles = $courseData['lessons'];
            unset($courseData['lessons']);

            $course = Course::updateOrCreate(
                ['slug' => $courseData['slug']],
                $courseData
            );

            foreach ($lessonTitles as $index => $title) {
                $course->lessons()->updateOrCreate(
                    ['title' => $title],
                    [
                        'description' => "Materi tentang {$title}.",
                        'sort_order' => $index + 1,
                        'video_status' => 'uploading',
                    ]
                );
            }
        }
    }
}
