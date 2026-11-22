<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

new class extends Component
{
    public Course $course;

    public function mount(Course $course): void
    {
        $this->course = $course;
    }

    public function delete(Lesson $lesson): void
    {
        abort_if($lesson->course_id !== $this->course->id, 403);

        DB::transaction(function () use ($lesson) {
            $lesson->delete();

            $this->normalizeOrder();
        });

        session()->flash('success', 'Lesson berhasil dihapus.');
    }

    public function moveUp(int $lessonId): void
    {
        $this->reorderLesson($lessonId, -1);
    }

    public function moveDown(int $lessonId): void
    {
        $this->reorderLesson($lessonId, 1);
    }

    private function reorderLesson(int $lessonId, int $direction): void
    {
        DB::transaction(function () use ($lessonId, $direction) {

            $lessons = $this->course->lessons()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $currentIndex = $lessons->search(
                fn ($lesson) => $lesson->id === $lessonId
            );

            // Lesson harus berasal dari course ini
            abort_if($currentIndex === false, 403);

            $targetIndex = $currentIndex + $direction;

            // Tidak boleh melewati batas urutan
            if ($targetIndex < 0 || $targetIndex >= $lessons->count()) {
                return;
            }

            // Tukar posisi lesson
            $orderedIds = $lessons->pluck('id')->values()->all();

            [$orderedIds[$currentIndex], $orderedIds[$targetIndex]] =
                [$orderedIds[$targetIndex], $orderedIds[$currentIndex]];

            // Simpan ulang urutan ke database
            foreach ($orderedIds as $index => $id) {
                $this->course->lessons()
                    ->where('id', $id)
                    ->update([
                        'sort_order' => $index + 1,
                    ]);
            }
        });
    }

    private function normalizeOrder(): void
    {
        $lessons = $this->course->lessons()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($lessons as $index => $lesson) {
            $lesson->update([
                'sort_order' => $index + 1,
            ]);
        }
    }

    #[Computed]
    public function lessons()
    {
        return $this->course->lessons()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }
};
?>
<div class="p-6 space-y-6">
        {{-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger --}}

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Lessons</h1>
            <p class="text-gray-500 mt-1">
                Course: {{ $course->title }}
            </p>
        </div>

        <a href="{{ route('lessons.create', $course) }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg">
            + Tambah Lesson
        </a>
    </div>

    @if (session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto border rounded-xl">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Urutan</th>
                    <th class="p-3 text-left">Judul Lesson</th>
                    <th class="p-3 text-left">Status Video</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($this->lessons as $lesson)
                    <tr class="border-t">
                        
                        <td class="p-3">
                            <div class="flex items-center gap-2">

                                <span class="w-6 text-center">
                                    {{ $lesson->sort_order }}
                                </span>

                                {{-- Tombol naik --}}
                                <button
                                    wire:click="moveUp({{ $lesson->id }})"
                                    wire:loading.attr="disabled"
                                    class="px-2 py-1 border rounded hover:bg-gray-100 disabled:opacity-50"
                                    title="Naikkan urutan">

                                    ↑
                                </button>

                                {{-- Tombol turun --}}
                                <button
                                    wire:click="moveDown({{ $lesson->id }})"
                                    wire:loading.attr="disabled"
                                    class="px-2 py-1 border rounded hover:bg-gray-100 disabled:opacity-50"
                                    title="Turunkan urutan">

                                    ↓
                                </button>

                            </div>
                        </td>

                        <td class="p-3 font-medium">
                            {{ $lesson->title }}
                        </td>

                        <td class="p-3">
                            {{ ucfirst($lesson->video_status) }}
                        </td>

                        <td class="p-3 flex gap-2">
                            <a href="{{ route('lessons.edit', [$course, $lesson]) }}"
                               class="text-blue-600 hover:underline">
                                Edit
                            </a>

                            <button
                                wire:click="delete({{ $lesson->id }})"
                                wire:confirm="Yakin ingin menghapus lesson ini?"
                                class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-6 text-center text-gray-500">
                            Belum ada lesson pada course ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('courses.index') }}"
       wire:navigate
       class="text-gray-600 hover:underline">
        ← Kembali ke Courses
    </a>

</div>