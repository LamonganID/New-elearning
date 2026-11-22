
<?php

use Livewire\Component;
use App\Models\Course;

new class extends Component
{
    public Course $course;

    public function mount(Course $course): void
    {
        abort_if($course->status !== 'published', 404);

        $this->course = $course;
    }

    public function enroll(): void
    {
        $this->course->enrollments()->firstOrCreate(
            [
                'user_id' => auth()->id(),
            ],
            [
                'enrolled_at' => now(),
            ]
        );

        session()->flash('success', 'Berhasil bergabung ke course.');
    }

    public function render()
    {
        $lessons = $this->course->lessons()
            ->orderBy('sort_order')
            ->get();

        $isEnrolled = $this->course->enrollments()
            ->where('user_id', auth()->id())
            ->exists();

        $completedLessonIds = collect();
        $completedLessons = 0;
        $totalLessons = $lessons->count();
        $progressPercentage = 0;
        $isCompleted = false;

        if ($isEnrolled) {
            $completedLessonIds = auth()->user()
                ->lessonProgress()
                ->whereIn('lesson_id', $lessons->pluck('id'))
                ->whereNotNull('completed_at')
                ->pluck('lesson_id');

            $completedLessons = $completedLessonIds->count();

            $progressPercentage = $totalLessons > 0
                ? round(($completedLessons / $totalLessons) * 100)
                : 0;

            $isCompleted = $totalLessons > 0
                && $completedLessons === $totalLessons;
        }

        return $this->view([
            'lessons' => $lessons,
            'isEnrolled' => $isEnrolled,
            'completedLessonIds' => $completedLessonIds,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedLessons,
            'progressPercentage' => $progressPercentage,
            'isCompleted' => $isCompleted,
        ]);
    }
};
?>
<div class="mx-auto max-w-5xl space-y-6 p-6 lg:p-8">

    <div>
        <h1 class="text-3xl font-bold">{{ $course->title }}</h1>

        <p class="text-gray-600 mt-3">
            {{ $course->description }}
        </p>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif


    @if ($isEnrolled)
        <div class="border rounded-xl p-5 space-y-3">

            <div class="flex items-center justify-between gap-3">
                <h2 class="font-semibold">Progress Course</h2>

                @if ($isCompleted)
                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                        Completed
                    </span>
                    <a href="{{ route('student.courses.certificate', $course) }}"
                        class="inline-flex items-center gap-2 px-5 py-3 bg-yellow-500
                            text-white font-semibold rounded-lg hover:bg-yellow-600">
                        <span>🏆</span>
                        Lihat Certificate
                    </a>
                @else
                    <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">
                        In Progress
                    </span>
                @endif
            </div>

            <div class="flex justify-between text-sm">
                <span>{{ $completedLessons }} dari {{ $totalLessons }} lesson selesai</span>
                <span class="font-semibold">{{ $progressPercentage }}%</span>
            </div>

            <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-neutral-700">
                <div
                    class="bg-green-600 h-3 rounded-full transition-all duration-300"
                    style="width: {{ $progressPercentage }}%">
                </div>
            </div>

            @if ($isCompleted)
                <p class="text-green-600 font-medium">
                    Selamat! Kamu telah menyelesaikan seluruh materi course ini.
                </p>
            @endif

        </div>
    @endif


    @if (!$isEnrolled)
        <button
            wire:click="enroll"
            class="px-5 py-2 bg-blue-600 text-white rounded-lg">
            Ikuti Course
        </button>
    @else

        <div class="border rounded-xl p-5 space-y-4">
            <h2 class="text-xl font-semibold">Daftar Materi</h2>
            @forelse ($lessons as $lesson)
                <div class="flex items-center justify-between gap-4 border-b pb-3">

                    <div>
                        <p class="font-medium">
                            {{ $lesson->sort_order }}. {{ $lesson->title }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $lesson->video_status === 'ready' ? 'Video tersedia' : 'Video belum tersedia' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        @if ($completedLessonIds->contains($lesson->id))
                            <span class="text-green-600 text-sm font-medium">
                                ✓ Selesai
                            </span>
                        @endif

                        @if ($lesson->video_status === 'ready')
                            <a href="{{ route('student.lessons.watch', [$course, $lesson]) }}"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                                Belajar
                            </a>
                        @endif

                    </div>

                </div>
            @empty
                <p>Course ini belum memiliki materi.</p>
            @endforelse
        </div>
    @endif

    <a href="{{ route('student.courses.index') }}" class="text-blue-600">
        ← Kembali ke katalog
    </a>
</div>