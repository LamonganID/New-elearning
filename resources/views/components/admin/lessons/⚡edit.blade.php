<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\Storage;

new class extends Component
{
    use WithFileUploads;

    public Course $course;
    public Lesson $lesson;

    public string $title = '';
    public string $description = '';
    public $video;

    public function mount(Course $course, Lesson $lesson): void
    {
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $this->course = $course;
        $this->lesson = $lesson;

        $this->title = $lesson->title;
        $this->description = $lesson->description ?? '';
    }

    public function update(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => ['nullable', 'file', 'mimes:mp4,webm,mov', 'max:51200'],
        ]);

        $video = $validated['video'] ?? null;
        unset($validated['video']);

        $previousVideoPath = $this->lesson->video_path;

        if ($video) {
            $videoPath = $video->store('lessons/videos', 'local');

            if ($videoPath === false) {
                throw new \RuntimeException('Video gagal disimpan.');
            }

            $validated['video_path'] = $videoPath;
            $validated['video_status'] = 'ready';
        }

        $this->lesson->update($validated);

        if ($video && $previousVideoPath && ! Storage::disk('local')->delete($previousVideoPath)) {
            logger()->warning('Unable to delete replaced lesson video.', [
                'lesson_id' => $this->lesson->id,
                'video_path' => $previousVideoPath,
            ]);
        }

        session()->flash('success', 'Lesson berhasil diperbarui.');

        $this->redirectRoute(
            'lessons.index',
            ['course' => $this->course->id],
            navigate: true
        );
    }
};
?>

<div class="p-6 max-w-3xl mx-auto space-y-6">
    {{-- The biggest battle is the war against ignorance. - Mustafa Kemal Atatürk --}}

    <div>
        <h1 class="text-2xl font-bold">Edit Lesson</h1>

        <p class="text-gray-500 mt-1">
            Course: {{ $course->title }}
        </p>
    </div>

    <form wire:submit="update" class="space-y-5">

        <div>
            <label class="block font-medium mb-2">
                Judul Lesson
            </label>

            <input
                type="text"
                wire:model="title"
                class="w-full border rounded-lg px-4 py-2">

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
                class="w-full border rounded-lg px-4 py-2"></textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-medium mb-2">
                Ganti Video Lesson (opsional)
            </label>

            @if ($lesson->video_path)
                <p class="text-sm text-gray-500 mb-2">
                    Video saat ini: {{ basename($lesson->video_path) }}
                </p>
            @else
                <p class="text-sm text-gray-500 mb-2">
                    Lesson ini belum memiliki video.
                </p>
            @endif

            <input
                type="file"
                wire:model="video"
                accept="video/mp4,video/webm,video/quicktime"
                class="w-full border rounded-lg px-4 py-2">

            @error('video')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <p class="text-sm text-gray-500 mt-2">
                Format MP4, WEBM, MOV. Maksimal 50 MB. Kosongkan jika tidak ingin mengganti video.
            </p>

            <div wire:loading wire:target="video" class="text-blue-600 mt-2">
                Mengupload video sementara...
            </div>

            @if ($video)
                <p class="text-green-600 mt-2">
                    Video baru terpilih: {{ $video->getClientOriginalName() }}
                </p>
            @endif
        </div>

        <div class="flex gap-3">

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

                <span wire:loading.remove>Update Lesson</span>
                <span wire:loading>Memperbarui...</span>

            </button>

            <a
                href="{{ route('lessons.index', $course) }}"
                class="px-4 py-2 border rounded-lg">
                Batal
            </a>

        </div>

    </form>

</div>
