<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Task::with(['assignees', 'creator']);

        // Apply role-based filtering
        if ($user->isUser()) {
            $query->whereHas('assignees', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }
        // Viewers and admins can see all tasks

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->has('assignee')) {
            $query->whereHas('assignees', function ($q) use ($request) {
                $q->where('user_id', $request->assignee);
            });
        }

        if ($request->has('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $tasks = $query->orderBy('created_at', 'desc')->get();

        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Viewers are not allowed to create tasks
        if ($user->isViewer()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'assignees' => 'nullable|array',
            'assignees.*' => 'exists:users,id',
            'dueDate' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority ?? 'medium',
            'due_date' => $request->dueDate ? new \DateTime($request->dueDate) : null,
            'created_by' => $user->id,
            'status' => 'assigned',
            'status_history' => [
                [
                    'status' => 'assigned',
                    'timestamp' => now()->toISOString(),
                    'user' => $user->name,
                    'reason' => '',
                ]
            ],
            'comments' => [],
            'files' => [],
        ]);

        // Attach assignees
        if ($request->has('assignees') && is_array($request->assignees)) {
            $task->assignees()->attach($request->assignees);

            // Create notifications for assignees
            $notifications = [];
            foreach ($request->assignees as $assigneeId) {
                $notifications[] = [
                    'user_id' => $assigneeId,
                    'type' => 'task_assigned',
                    'title' => 'Task assigned',
                    'message' => "You were assigned to task: {$task->title}",
                    'data' => ['taskId' => $task->id],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            Notification::insert($notifications);
        }

        $task->load(['assignees', 'creator']);

        return response()->json(['task' => $task], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $task = Task::with(['assignees', 'creator', 'attachedFiles'])->findOrFail($id);

        // Check if user has access to this task
        if ($user->isUser() && !$task->assignees->contains($user->id) && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $task = Task::findOrFail($id);

        // Check permissions
        if ($user->isViewer()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        if ($user->isUser() && !$task->assignees->contains($user->id) && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:todo,in_progress,done,assigned,pending_approval,rejected',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'assignees' => 'nullable|array',
            'assignees.*' => 'exists:users,id',
            'dueDate' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $updateData = $request->only(['title', 'description', 'priority', 'dueDate']);

        if ($request->has('status')) {
            $task->updateStatus($request->status, $user->name);
        }

        if ($request->has('assignees')) {
            $task->assignees()->sync($request->assignees);
        }

        if ($request->has('dueDate')) {
            $updateData['due_date'] = new \DateTime($request->dueDate);
        }

        $task->update($updateData);
        $task->load(['assignees', 'creator']);

        return response()->json(['task' => $task]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $task = Task::findOrFail($id);

        // Only admins and task creators can delete tasks
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }

    /**
     * Add a comment to the task.
     */
    public function addComment(Request $request, string $id)
    {
        $user = Auth::user();
        $task = Task::findOrFail($id);

        // Check if user has access to this task
        if ($user->isUser() && !$task->assignees->contains($user->id) && $task->created_by !== $user->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'text' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 400);
        }

        $task->addComment($request->text, $user->name);
        $task->load(['assignees', 'creator']);

        return response()->json(['task' => $task]);
    }
}
