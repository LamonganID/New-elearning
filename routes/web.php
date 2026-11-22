
<?php

use App\Http\Middleware\EnsureTeamMembership;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'welcome')->name('home');

// DASHBOARD BERSAMA ADMIN & STUDENT
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::livewire('/courses', 'admin.courses.index')
        ->name('courses.index');

    Route::livewire('/courses/create', 'admin.courses.create')
        ->name('courses.create');

    Route::livewire('/courses/{course}/edit', 'admin.courses.edit')
        ->name('courses.edit');

    Route::livewire('/courses/{course}/lessons', 'admin.lessons.index')
        ->name('lessons.index');

    Route::livewire('/courses/{course}/lessons/create', 'admin.lessons.create')
        ->name('lessons.create');

    Route::livewire('/courses/{course}/lessons/{lesson}/edit', 'admin.lessons.edit')
        ->name('lessons.edit');
});

// STUDENT
Route::middleware(['auth', 'role:student'])->group(function () {

    Route::livewire('/student/courses', 'student.courses.index')
        ->name('student.courses.index');

    Route::livewire('/student/courses/{course}', 'student.courses.show')
        ->name('student.courses.show');

    Route::livewire('/student/courses/{course}/lessons/{lesson}', 'student.lessons.watch')
        ->name('student.lessons.watch');
    
    Route::livewire('/courses/{course}/certificate','student.courses.certificate')->name('student.courses.certificate');

    Route::get('/student/courses/{course}/lessons/{lesson}/video', function (
        Course $course,
        Lesson $lesson,
        Request $request,
    ) {
        abort_if($course->status !== 'published', 404);
        abort_if($lesson->course_id !== $course->id, 404);
        abort_if($lesson->video_status !== 'ready', 404);

        $user = $request->user();

        abort_unless($user !== null, 401);

        $enrolled = $course->enrollments()
            ->where('user_id', $user->getAuthIdentifier())
            ->exists();

        abort_unless($enrolled, 403);

        abort_if(
            !Storage::disk('local')->exists($lesson->video_path),
            404
        );

        $path = Storage::disk('local')->path($lesson->video_path);

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
            'Content-Disposition' => 'inline',
        ]);
    })->name('student.lessons.video');

});

// TEAM DASHBOARD BAWAAN
Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::view('dashboard', 'dashboard')
            ->name('teams.dashboard');
    });

require __DIR__.'/settings.php';
