<?php

use Livewire\Component;
use App\Models\Course;


new class extends Component
{
    public Course $course;
    public string $certificateNumber = '';
    public string $completedAt = '';

    public function mount(Course $course): void
    {
        abort_if($course->status !== 'published', 404);

        $this->course = $course;

        // Pastikan student sudah mengikuti course
        $isEnrolled = $course->enrollments()
                    ->where('user_id', auth()->id())
                    ->exists();

        abort_unless($isEnrolled, 403);

        // Ambil semua lesson dalam course
        $lessons = $course->lessons()->get();

        // Course harus memiliki lesson
        abort_if($lessons->isEmpty(), 403);

        // Ambil lesson yang sudah diselesaikan student
        $completedLessons = auth()->user()
            ->lessonProgress()
            ->whereIn('lesson_id', $lessons->pluck('id'))
            ->whereNotNull('completed_at')
            ->get();

        // Pastikan seluruh lesson telah selesai
        abort_if($completedLessons->count() !== $lessons->count(), 403);

        // Nomor sertifikat konsisten untuk student dan course
        $this->certificateNumber = 'CERT-' . strtoupper(
            substr(
                hash('sha256', auth()->id() . '-' . $course->id),
                0,
                12
            )
        );

        // Tanggal penyelesaian course
        $this->completedAt = $completedLessons
            ->max('completed_at')
            ->format('d F Y');
    }
};
?>

<div class="min-h-screen bg-gray-100 p-6">
    {{-- When there is no desire, all things are at peace. - Laozi --}}

    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center gap-3 print:hidden">
        <a href="{{ route('student.courses.show', $course) }}"
           class="text-blue-600 hover:underline">
            ← Kembali ke Course
        </a>

        <button onclick="window.print()"
            class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Print / Download PDF
        </button>
    </div>

    <div class="certificate-print-area max-w-4xl mx-auto bg-white p-8 md:p-16 shadow-lg
            border-8 border-double border-yellow-600 text-center">

        <p class="uppercase tracking-[0.3em] text-gray-500 text-sm">
            Certificate of Completion
        </p>

        <div class="mt-6 mb-8">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-yellow-700">
                CERTIFICATE
            </h1>

            <p class="text-lg tracking-widest mt-2 text-gray-600">
                OF ACHIEVEMENT
            </p>
        </div>

        <p class="text-gray-500 italic">
            This certificate is proudly presented to
        </p>

        <h2 class="text-3xl md:text-4xl font-bold mt-5 mb-5 text-gray-800">
            {{ auth()->user()->name ?: 'Nama Peserta' }}
        </h2>

        <div class="w-40 mx-auto border-b-2 border-yellow-600 mb-8"></div>

        <p class="text-gray-600 leading-relaxed max-w-2xl mx-auto">
            For successfully completing the course
            and demonstrating dedication to learning.
        </p>

        <h3 class="text-2xl font-semibold mt-6 text-gray-800">
            {{ $course->title }}
        </h3>

        <p class="text-gray-500 mt-8">
            Completed on {{ $completedAt }}
        </p>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">

            <div>
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto">
                    <p class="font-semibold">E-Learning Platform</p>
                    <p class="text-sm text-gray-500">Platform Administrator</p>
                </div>
            </div>

            <div>
                <div class="border-t border-gray-400 pt-3 max-w-xs mx-auto">
                    <p class="font-semibold">{{ $certificateNumber }}</p>
                    <p class="text-sm text-gray-500">Certificate Number</p>
                </div>
            </div>

        </div>

    </div>

</div>
<style>
    @media print {
        @page {
            size: landscape;
            margin: 10mm;
        }

        body {
            background: white !important;
        }

        body * {
            visibility: hidden;
        }

        .certificate-print-area,
        .certificate-print-area * {
            visibility: visible;
        }

        .certificate-print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            box-shadow: none !important;
            box-sizing: border-box;
        }

        .print\\:hidden {
            display: none !important;
        }
    }
</style>