<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\TaskController;
use App\Http\Controllers\Api\V1\FileController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ReportController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {

    // Health Check (No Auth Required)
    Route::get('health', function () {
        return response()->json(['status' => 'ok']);
    });

    // Auth
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        // Users
        Route::get('users', [UserController::class, 'index']);
        Route::post('users', [UserController::class, 'store']);
        Route::get('users/{id}', [UserController::class, 'show']);
        Route::put('users/{id}', [UserController::class, 'update']);
        Route::delete('users/{id}', [UserController::class, 'destroy']);

        // Tasks
        Route::get('tasks', [TaskController::class, 'index']);
        Route::post('tasks', [TaskController::class, 'store']);
        Route::get('tasks/{id}', [TaskController::class, 'show']);
        Route::put('tasks/{id}', [TaskController::class, 'update']);
        Route::delete('tasks/{id}', [TaskController::class, 'destroy']);
        Route::post('tasks/{id}/comments', [TaskController::class, 'addComment']);
        Route::post('tasks/{id}/assign', [TaskController::class, 'assign']);
        Route::post('tasks/{id}/unassign', [TaskController::class, 'unassign']);
        Route::post('tasks/{id}/files', [TaskController::class, 'uploadFiles']);
        Route::delete('tasks/{id}/files', [TaskController::class, 'deleteFile']);
        Route::post('tasks/{id}/submit', [TaskController::class, 'submitTask']);

        // Files
        Route::get('files', [FileController::class, 'index']);
        Route::post('files/upload', [FileController::class, 'upload']);
        Route::get('files/{id}', [FileController::class, 'download']);
        Route::delete('files/{id}', [FileController::class, 'destroy']);

        // Serve files from the public disk via API (proxy for /storage/*)
        Route::get('storage/{path}', function (string $path) {
            if (!Storage::disk('public')->exists($path)) {
                return response()->json(['message' => 'File not found'], 404);
            }
            return Storage::disk('public')->response($path);
        })->where('path', '.*');

        // Notifications
        Route::get('notifications', [NotificationController::class, 'index']);
        Route::post('notifications', [NotificationController::class, 'store']);
        // Define the static path before the parameterized route to prevent conflicts
        Route::put('notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::put('notifications/{id}', [NotificationController::class, 'markAsRead']);
        Route::delete('notifications/{id}', [NotificationController::class, 'destroy']);

        // Reports
        Route::get('reports/tasks-by-status', [ReportController::class, 'tasksByStatus']);
        Route::get('reports/tasks-by-user', [ReportController::class, 'tasksByUser']);
        Route::get('reports/files-count', [ReportController::class, 'filesCount']);
        Route::get('reports/recent-activity', [ReportController::class, 'recentActivity']);
    });
});
