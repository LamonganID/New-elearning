<?php

use Livewire\Component;
use App\Models\Course;
use App\Models\Lesson;

new class extends Component
{
    public Course $course;
    public Lesson $lesson;

    public function mount(Course $course, Lesson $lesson): void
    {
        abort_if($course->status !== 'published', 404);
        abort_if($lesson->course_id !== $course->id, 404);
        abort_if($lesson->video_status !== 'ready', 404);

        $isEnrolled = $course->enrollments()
            ->where('user_id', auth()->id())
            ->exists();

        abort_unless($isEnrolled, 403);

        $this->course = $course;
        $this->lesson = $lesson;
    }

    public function markAsCompleted(): void
    {
        abort_if($this->lesson->course_id !== $this->course->id, 403);

        $user = auth()->user();

        $isEnrolled = $this->course->enrollments()
            ->where('user_id', $user->id)
            ->exists();

        abort_unless($isEnrolled, 403);

        $user->lessonProgress()->firstOrCreate(
            [
                'lesson_id' => $this->lesson->id,
            ],
            [
                'completed_at' => now(),
            ]
        );

        session()->flash('success', 'Lesson berhasil diselesaikan.');
    }

    public function render()
    {
        $lessons = $this->course->lessons()
            ->orderBy('sort_order')
            ->get();

        $lessonIds = $lessons->pluck('id');

        $completedLessonIds = auth()->user()
            ->lessonProgress()
            ->whereIn('lesson_id', $lessonIds)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id');

        $totalLessons = $lessons->count();
        $completedLessons = $completedLessonIds->count();

        $progressPercentage = $totalLessons > 0
            ? round(($completedLessons / $totalLessons) * 100)
            : 0;

        return $this->view([
            'lessons' => $lessons,
            'completedLessonIds' => $completedLessonIds,
            'totalLessons' => $totalLessons,
            'completedLessons' => $completedLessons,
            'progressPercentage' => $progressPercentage,
        ]);
    }
};
?>

<div class="p-6 max-w-6xl mx-auto space-y-6">
    {{-- Header --}}
    <div>
        <a href="{{ route('student.courses.show', $course) }}"
           class="text-blue-600 hover:underline">
            ← {{ $course->title }}
        </a>

        <h1 class="text-2xl font-bold mt-3">
            {{ $lesson->title }}
        </h1>

        @if ($lesson->description)
            <p class="text-gray-600 dark:text-gray-400 mt-2">
                {{ $lesson->description }}
            </p>
        @endif
    </div>

    {{-- Success Notification --}}
    @if (session()->has('success'))
        <div class="p-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Course Progress --}}
    <div class="border rounded-xl p-5 dark:border-neutral-700">

        <div class="flex justify-between items-center mb-2">
            <h2 class="font-semibold">
                Progress Pembelajaran
            </h2>

            <span class="text-sm font-medium">
                {{ $completedLessons }}/{{ $totalLessons }} Lesson
            </span>
        </div>

        <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-neutral-700">
            <div
                class="bg-blue-600 h-3 rounded-full transition-all duration-300"
                style="width: {{ $progressPercentage }}%">
            </div>
        </div>

        <p class="text-sm text-gray-500 mt-2">
            {{ $progressPercentage }}% selesai
        </p>
    </div>

    {{-- Video Player --}}
    <div class="bg-black rounded-xl overflow-hidden">
        <video
            controls
            preload="metadata"
            class="w-full aspect-video"
            src="{{ route('student.lessons.video', [$course, $lesson]) }}">
            Browser Anda tidak mendukung video.
        </video>
    </div>

    {{-- Mark Completed --}}
    <div class="border rounded-xl p-5 dark:border-neutral-700">

        @if ($completedLessonIds->contains($lesson->id))
            <div class="text-green-600 font-medium">
                ✓ Lesson ini sudah selesai
            </div>
        @else
            <button
                wire:click="markAsCompleted"
                wire:loading.attr="disabled"
                class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 disabled:opacity-50">

                <span wire:loading.remove wire:target="markAsCompleted">
                    Tandai Lesson Selesai
                </span>

                <span wire:loading wire:target="markAsCompleted">
                    Menyimpan progress...
                </span>
            </button>
        @endif
    </div>

    {{-- Lesson List --}}
    <div class="border rounded-xl p-5 dark:border-neutral-700">

        <h2 class="font-semibold text-lg mb-4">
            Materi Course
        </h2>

        <div class="space-y-2">
            @foreach ($lessons as $item)
                <a
                    href="{{ route('student.lessons.watch', [$course, $item]) }}"
                    class="flex items-center justify-between gap-3 p-3 border rounded-lg hover:bg-gray-50 dark:border-neutral-700 dark:hover:bg-neutral-800">

                    <div>
                        <span class="text-sm text-gray-500">
                            Lesson {{ $item->sort_order }}
                        </span>

                        <p class="font-medium">
                            {{ $item->title }}
                        </p>
                    </div>

                    @if ($completedLessonIds->contains($item->id))
                        <span class="text-green-600 text-sm font-medium">
                            ✓ Selesai
                        </span>
                    @else
                        <span class="text-gray-600 text-sm">
                            Belum selesai
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>
