<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = File::with(['uploader', 'task']);

        // Apply filters
        if ($request->has('taskId')) {
            $query->where('task_id', $request->taskId);
        }

        if ($request->has('search')) {
            $query->where('original_name', 'like', '%' . $request->search . '%');
        }

        // Regular users can only see files they uploaded or files from tasks assigned to them
        if ($user->isUser()) {
            $query->where(function ($q) use ($user) {
                $q->where('uploaded_by', $user->id)
                  ->orWhereHas('task.assignees', function ($taskQuery) use ($user) {
                      $taskQuery->where('user_id', $user->id);
                  });
            });
        }

        $files = $query->orderBy('created_at', 'desc')->get();

        return response()->json($files);
    }

    /**
     * Store a newly uploaded file.
     */
    public function upload(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:' . (config('app.max_file_size', 10240)), // 10MB default
            'taskId' => 'nullable|exists:tasks,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads', $filename, 'public');

        $fileRecord = File::create([
            'filename' => $filename,
            'original_name' => $originalName,
            'mimetype' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
            'uploaded_by' => $user->id,
            'task_id' => $request->taskId,
        ]);

        // If file is attached to a task, add it to task's files array
        if ($request->taskId) {
            $task = Task::findOrFail($request->taskId);
            
            // Check if user has access to this task
            if ($user->isUser() && !$task->assignees->contains($user->id) && $task->created_by !== $user->id) {
                // Delete the uploaded file
                Storage::disk('public')->delete($path);
                $fileRecord->delete();
                
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $task->addFile([
                'name' => $originalName,
                'size' => $file->getSize(),
                'type' => $file->getMimeType(),
                'uploadedBy' => $user->name,
                'url' => asset('storage/' . $path),
            ]);
        }

        $fileRecord->load(['uploader', 'task']);

        return response()->json($fileRecord, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $file = File::with(['uploader', 'task'])->findOrFail($id);

        // Check permissions
        if ($user->isUser()) {
            $hasAccess = $file->uploaded_by === $user->id;
            
            if (!$hasAccess && $file->task_id) {
                $hasAccess = $file->task->assignees->contains($user->id) || $file->task->created_by === $user->id;
            }

            if (!$hasAccess) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
        }

        return response()->json($file);
    }

    /**
     * Download the specified file.
     */
    public function download(string $id)
    {
        $user = Auth::user();
        $file = File::findOrFail($id);

        // Check permissions
        if ($user->isUser()) {
            $hasAccess = $file->uploaded_by === $user->id;
            
            if (!$hasAccess && $file->task_id) {
                $hasAccess = $file->task->assignees->contains($user->id) || $file->task->created_by === $user->id;
            }

            if (!$hasAccess) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
        }

        if (!Storage::disk('public')->exists($file->path)) {
            return response()->json(['message' => 'File not found'], 404);
        }

        return Storage::disk('public')->download($file->path, $file->original_name);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $file = File::findOrFail($id);

        // Check permissions
        if ($user->isUser()) {
            $hasAccess = $file->uploaded_by === $user->id;
            
            if (!$hasAccess && $file->task_id) {
                $hasAccess = $file->task->assignees->contains($user->id) || $file->task->created_by === $user->id;
            }

            if (!$hasAccess) {
                return response()->json(['message' => 'Forbidden'], 403);
            }
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        // Remove from task files array if attached to a task
        if ($file->task_id) {
            $task = $file->task;
            $files = $task->files ?? [];
            $files = array_filter($files, function ($f) use ($file) {
                return $f['name'] !== $file->original_name;
            });
            $task->update(['files' => array_values($files)]);
        }

        $file->delete();

        return response()->json(['message' => 'File deleted successfully']);
    }
}
