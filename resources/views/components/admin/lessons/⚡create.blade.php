<?php

use App\Models\Course;
use App\Models\Lesson;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    //
   use WithFileUploads;

    public Course $course;

    public string $title = '';
    public string $description = '';

    public $video;

    public function mount(Course $course): void
    {
        $this->course = $course;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => ['required', 'file', 'mimes:mp4,webm,mov', 'max:51200'],
        ]);

        $nextOrder = $this->course->lessons()->max('sort_order') ?? 0;

        $videoPath = $this->video->store('lessons/videos', 'local');

        Lesson::create([
            'course_id' => $this->course->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'video_path' => $videoPath,
            'video_status' => 'ready',
            'sort_order' => $nextOrder + 1,
        ]);

        session()->flash('success', 'Lesson berhasil ditambahkan.');

        $this->redirectRoute(
            'lessons.index',
            ['course' => $this->course->id],
            navigate: true
        );
    }

};
?>


<div class="p-6 max-w-3xl mx-auto space-y-6">
    {{-- No surplus words or unnecessary actions. - Marcus Aurelius --}}

    <div>
        <h1 class="text-2xl font-bold">Tambah Lesson</h1>

        <p class="text-gray-500 mt-1">
            Course: {{ $course->title }}
        </p>
    </div>

    <form wire:submit="save" class="space-y-5">

        <div>
            <label class="block font-medium mb-2">
                Judul Lesson
            </label>

            <input
                type="text"
                wire:model="title"
                class="w-full border rounded-lg px-4 py-2"
                placeholder="Contoh: Pengenalan Laravel">

            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-medium mb-2">
                Deskripsi Lesson
            </label>

            <textarea
                wire:model="description"
                rows="5"
                class="w-full border rounded-lg px-4 py-2"
                placeholder="Jelaskan isi materi lesson"></textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-medium mb-2">
                Video Lesson
            </label>

            <input
                type="file"
                wire:model="video"
                accept="video/mp4,video/webm,video/quicktime"
                class="w-full border rounded-lg px-4 py-2">

            @error('video')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <p class="text-sm text-gray-500 mt-2">
                Format MP4, WEBM, MOV. Maksimal 50 MB.
            </p>

            <div wire:loading wire:target="video" class="text-blue-600 mt-2">
                Mengupload video sementara...
            </div>

            @if ($video)
                <p class="text-green-600 mt-2">
                    Video terpilih: {{ $video->getClientOriginalName() }}
                </p>
            @endif
        </div>

        <div class="flex gap-3">

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

                <span wire:loading.remove>Simpan Lesson</span>
                <span wire:loading>Menyimpan...</span>

            </button>

            <a
                href="{{ route('lessons.index', $course) }}"
                class="px-4 py-2 border rounded-lg">
                Batal
            </a>

        </div>

    </form>
</div>