<x-layouts::app :title="__('Dashboard')">
    <livewire:pages::teams.pending-invitations-modal />

    <div class="mx-auto flex h-full w-full max-w-6xl flex-1 flex-col gap-7 p-6 lg:p-8">
        <div>
            <p class="text-sm font-semibold text-indigo-600">Ringkasan Pembelajaran</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">Dashboard</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-300">Selamat datang kembali, {{ auth()->user()->name }}.</p>
        </div>

        @if (auth()->user()->role === 'admin')
            @php
                $totalCourses = \App\Models\Course::count();
                $publishedCourses = \App\Models\Course::where('status', 'published')->count();
                $totalLessons = \App\Models\Lesson::count();
            @endphp

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Total Course</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $totalCourses }}</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Course Published</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $publishedCourses }}</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Total Lesson</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $totalLessons }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                <h2 class="text-lg font-bold text-slate-950 dark:text-white">Manajemen E-Learning</h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Kelola course dan materi pembelajaran.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('courses.index') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">Kelola Course</a>
                    <a href="{{ route('courses.create') }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-600 dark:border-neutral-700 dark:text-slate-200 dark:hover:text-indigo-300">Tambah Course</a>
                </div>
            </div>
        @elseif (auth()->user()->role === 'student')
            @php
                $user = auth()->user();
                $enrollments = $user->enrollments()->with('course.lessons')->latest()->get();
                $availableCourses = \App\Models\Course::where('status', 'published')->count();
                $completedLessonIds = $user->lessonProgress()->whereNotNull('completed_at')->pluck('lesson_id');
                $completedLessons = $completedLessonIds->count();
                $totalEnrolledCourses = $enrollments->count();
            @endphp

            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Course Diikuti</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $totalEnrolledCourses }}</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Lesson Selesai</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $completedLessons }}</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Course Tersedia</p>
                    <p class="mt-3 text-4xl font-bold text-slate-950 dark:text-white">{{ $availableCourses }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 p-6 dark:border-neutral-700">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-950 dark:text-white">Progress Belajar Saya</h2>
                    <a href="{{ route('student.courses.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">Jelajahi Course →</a>
                </div>

                @forelse ($enrollments as $enrollment)
                    @php
                        $course = $enrollment->course;
                        $lessonIds = $course->lessons->pluck('id');
                        $totalLessons = $lessonIds->count();
                        $completedCount = $completedLessonIds->intersect($lessonIds)->count();
                        $percentage = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
                    @endphp

                    <div class="mb-6 rounded-xl border border-neutral-200 p-4 last:mb-0 dark:border-neutral-700">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-bold text-slate-950 dark:text-white">{{ $course->title }}</h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $completedCount }} dari {{ $totalLessons }} lesson selesai</p>
                            </div>
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-bold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-200">{{ $percentage }}%</span>
                        </div>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-neutral-700">
                            <div class="h-full rounded-full bg-indigo-600 transition-all" style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="mt-3 flex justify-end">
                            <a href="{{ route('student.courses.show', $course) }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">Lihat Course →</a>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-slate-600 dark:text-slate-300">Kamu belum mengikuti course apa pun.</p>
                        <a href="{{ route('student.courses.index') }}" class="mt-4 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white">Mulai Belajar</a>
                    </div>
                @endforelse
            </div>
        @endif
    </div>
</x-layouts::app>
