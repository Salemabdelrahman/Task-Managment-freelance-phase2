<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\FileResource;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = File::query()->with(['uploader:id,name,email', 'task:id,title']);

        if ($search = $request->query('search')) {
            $query->where('filename_original', 'like', "%$search%");
        }
        if ($taskId = $request->query('taskId')) {
            $query->where('task_id', $taskId);
        }

        // Permission: non-admin users can only see their own uploaded files
        if (!$user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        return response()->json(FileResource::collection($query->latest()->get()));
    }

    public function upload(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|max:51200', // 50MB
            'taskId' => 'nullable|exists:tasks,id',
        ]);

        $storedPath = $request->file('file')->store('uploads', 'public');
        $file = File::create([
            'task_id' => $validated['taskId'] ?? null,
            'user_id' => $request->user()->id,
            'filename_original' => $request->file('file')->getClientOriginalName(),
            'path' => $storedPath,
            'mime_type' => $request->file('file')->getClientMimeType(),
            'size' => $request->file('file')->getSize(),
        ]);

        $file->load(['uploader:id,name,email', 'task:id,title']);
        return new FileResource($file);
    }

    public function download(string $id)
    {
        $file = File::findOrFail($id);
        return Storage::disk('public')->download($file->path, $file->filename_original);
    }

    public function destroy(string $id)
    {
        $file = File::findOrFail($id);
        Storage::disk('public')->delete($file->path);
        $file->delete();
        return response()->noContent();
    }
}
