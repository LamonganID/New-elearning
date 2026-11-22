<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Course;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithPagination;

    public function delete(Course $course): void
    {
        $course->delete();
        session()->flash('success', 'Course berhasil dihapus.');
    }

    #[Computed]
    public function courses()
    {
        return Course::latest()->paginate(10);
    }

};
?>

<div class="mx-auto max-w-6xl space-y-6 p-6 lg:p-8">
        {{-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-sm text-gray-500">
                Kelola course pembelajaran.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="rounded-lg bg-black px-4 py-2 text-white hover:bg-gray-800">
            + Tambah Course
        </a>
    </div>

    @if (session('success'))
        <div class="rounded-lg bg-green-100 p-3 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <table class="w-full text-left text-sm">
            <thead class="">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Slug</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($this->courses as $course)
                    <tr wire:key="course-{{ $course->id }}"
                        class="border-t border-gray-200">

                        <td class="px-4 py-3">
                            {{ $this->courses->firstItem() + $loop->index }}
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $course->title }}
                        </td>

                        <td class="px-4 py-3 text-gray-500">
                            {{ $course->slug }}
                        </td>

                        <td class="px-4 py-3">
                            @if ($course->status === 'published')
                                <span class="rounded-full bg-green-100 px-2 py-1 text-green-700">
                                    Published
                                </span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2 py-1 text-gray-600">
                                    Draft
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <a href="{{ route('courses.edit', $course) }}"
                                   class="text-blue-600 hover:underline">
                                    Edit
                                </a>
                                <a href="{{ route('lessons.index', $course) }}"
                                   wire:navigate
                                   class="text-green-600 hover:underline">
                                    Kelola Lessons
                                </a>

                                <button
                                    wire:click="delete({{ $course->id }})"
                                    wire:confirm="Yakin ingin menghapus course ini?"
                                    class="text-red-600 hover:underline">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                            Belum ada course.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $this->courses->links() }}
    </div>

</div>
