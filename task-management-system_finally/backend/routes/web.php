<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Notifications\newEmailNotification;
use App\Models\User;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Support\Facades\Auth;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// require __DIR__.'/auth.php'; // File doesn't exist - commented out




Route::get('/send-notification', function () {
    $user = User::first();
    $user->notify(new newEmailNotification());
    return response()->json(['message' => 'Notification sent successfully']);
});

Route::get('/send-task', function () {
    $user = User::first();
    $creator = User::find(1); // or any valid user ID

    // Create a dummy task for testing
    $task = new \App\Models\Task([
        'id' => 999,
        'title' => 'Test Task from Route',
        'description' => 'This is a test task',
        'priority' => 'medium',
        'created_by' => $creator->id

    ]);

    $user->notify(new TaskAssignedNotification($task, $creator));
    return response()->json(['message' => 'Task notification sent successfully']);
});

Route::get('/', function () {
    return view('welcome');
});

// Public fallback to serve files stored on the 'public' disk at /storage/*
Route::get('/storage/{path}', function (string $path) {
    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }
    return Storage::disk('public')->response($path);
})->where('path', '.*');


// Dummy login route to prevent "Route [login] not defined" error
Route::get('/login', function () {
    return response()->json(['message' => 'This is an API-only application. Please use /api/v1/auth/login'], 401);
})->name('login');
