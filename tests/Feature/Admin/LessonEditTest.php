<?php

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('lesson video can be replaced while editing', function () {
    Storage::fake('local');
    $course = Course::create([
        'title' => 'Test Course',
        'slug' => 'test-course',
        'description' => 'A course used for tests.',
        'status' => 'published',
    ]);
    $lesson = Lesson::create([
        'course_id' => $course->id,
        'title' => 'Original Lesson',
        'video_status' => 'ready',
    ]);

    $oldVideoPath = 'lessons/videos/old-video.mp4';
    Storage::disk('local')->put($oldVideoPath, 'old video');
    $lesson->update(['video_path' => $oldVideoPath]);

    Livewire::test('admin.lessons.edit', ['course' => $course, 'lesson' => $lesson])
        ->set('video', UploadedFile::fake()->create('new-video.mp4', 100, 'video/mp4'))
        ->call('update')
        ->assertHasNoErrors();

    $lesson->refresh();

    expect($lesson->video_path)->not->toBe($oldVideoPath)
        ->and($lesson->video_status)->toBe('ready');

    Storage::disk('local')->assertMissing($oldVideoPath);
    Storage::disk('local')->assertExists($lesson->video_path);
});

test('lesson video remains unchanged when no replacement is selected', function () {
    Storage::fake('local');
    $course = Course::create([
        'title' => 'Test Course',
        'slug' => 'test-course',
        'description' => 'A course used for tests.',
        'status' => 'published',
    ]);
    $lesson = Lesson::create([
        'course_id' => $course->id,
        'title' => 'Original Lesson',
        'video_status' => 'ready',
    ]);

    $videoPath = 'lessons/videos/current-video.mp4';
    Storage::disk('local')->put($videoPath, 'current video');
    $lesson->update(['video_path' => $videoPath]);

    Livewire::test('admin.lessons.edit', ['course' => $course, 'lesson' => $lesson])
        ->set('title', 'Updated Lesson')
        ->call('update')
        ->assertHasNoErrors();

    $lesson->refresh();

    expect($lesson->title)->toBe('Updated Lesson')
        ->and($lesson->video_path)->toBe($videoPath);

    Storage::disk('local')->assertExists($videoPath);
});
