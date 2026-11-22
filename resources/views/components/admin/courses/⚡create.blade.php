<?php

use Livewire\Component;

use App\Models\Course;
use Illuminate\Support\Str;
new class extends Component
{
    //
    public string $title = '';
    public string $slug = '';
    public string $description = '';
    public string $status = 'draft';

     public function updatedTitle(): void
    {
        $this->slug = Str::slug($this->title);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:courses,slug'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        Course::create($validated);

        session()->flash('success', 'Course berhasil ditambahkan.');

        $this->redirectRoute('courses.index', navigate: true);
    }
};
?>

<div class="mx-auto max-w-3xl space-y-6">
        {{-- Well begun is half done. - Aristotle --}}
    <div>
        <h1 class="text-2xl font-bold">Tambah Course</h1>
        <p class="text-sm text-gray-500">
            Buat course baru untuk platform pembelajaran.
        </p>
    </div>

    <form wire:submit="save" class="space-y-5 rounded-xl border border-gray-200 p-6">

        {{-- Title --}}
        <div>
            <label for="title" class="mb-1 block font-medium">
                Judul Course
            </label>

            <input
                type="text"
                id="title"
                wire:model.live="title"
                placeholder="Contoh: Belajar Laravel Dasar"
                class="w-full rounded-lg border border-gray-300 px-4 py-2"
            >

            @error('title')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Slug --}}
        <div>
            <label for="slug" class="mb-1 block font-medium">
                Slug
            </label>

            <input
                type="text"
                id="slug"
                wire:model="slug"
                class="w-full rounded-lg border border-gray-300 px-4 py-2"
            >

            @error('slug')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label for="description" class="mb-1 block font-medium">
                Deskripsi
            </label>

            <textarea
                id="description"
                wire:model="description"
                rows="5"
                placeholder="Jelaskan materi yang akan dipelajari..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2"
            ></textarea>

            @error('description')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="mb-1 block font-medium">
                Status
            </label>

            <select
                id="status"
                wire:model="status"
                class="w-full rounded-lg border border-gray-300 px-4 py-2"
            >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>

            @error('status')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3 pt-4">

            <a
                href="{{ route('courses.index') }}"
                class="rounded-lg border border-gray-300 px-4 py-2 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-black px-4 py-2 text-white hover:bg-gray-800 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    Simpan Course
                </span>

                <span wire:loading wire:target="save">
                    Menyimpan...
                </span>
            </button>

        </div>

    </form>
</div>