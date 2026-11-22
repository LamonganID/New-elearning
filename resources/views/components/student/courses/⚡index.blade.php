<?php

use Livewire\Component;
use App\Models\Course;
new class extends Component
{
    //
    public function render()
    {
        return $this->view([
            'courses' => Course::where('status', 'published')
                ->latest()
                ->paginate(9),
        ]);
    }
};
?>

<div class="mx-auto max-w-6xl space-y-7 p-6 lg:p-8">
    <div>
        <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Katalog Pembelajaran</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">Temukan Course</h1>
        <p class="mt-2 text-slate-600 dark:text-slate-300">Pilih materi yang sesuai dengan tujuan belajarmu.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        @forelse ($courses as $course)
            <div class="group flex min-h-64 flex-col rounded-xl border border-slate-200 p-5 transition hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg">
                <div class="mb-5 flex size-11 items-center justify-center rounded-xl text-indigo-600 dark:text-indigo-300">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                    </svg>
                </div>

                <h2 class="text-lg font-bold text-slate-950 dark:text-white">
                    {{ $course->title }}
                </h2>

                <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600 dark:text-slate-300">
                    {{ Str::limit($course->description, 120) }}
                </p>

                <a href="{{ route('student.courses.show', $course) }}"
                   class="mt-5 inline-flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-800 transition group-hover:border-indigo-600 group-hover:bg-indigo-600 group-hover:text-white dark:border-neutral-700 dark:text-slate-200 dark:group-hover:text-white">
                    <span>Lihat Course</span><span>→</span>
                </a>

            </div>
        @empty
            <p>Belum ada course yang tersedia.</p>
        @endforelse

    </div>

    {{ $courses->links() }}

</div>