<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\User;
use App\Models\File;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();
            $query = Task::query()->with(['assignees:id,name,email', 'creator:id,name,email']);

            if ($status = $request->query('status')) {
                $query->where('status', $status);
            }
            if ($priority = $request->query('priority')) {
                $query->where('priority', $priority);
            }
            if ($assignee = $request->query('assignee')) {
                $query->whereHas('assignees', function ($q) use ($assignee) {
                    $q->where('users.id', $assignee);
                });
            }
            if ($q = $request->query('q')) {
                $query->where('title', 'like', "%$q%");
            }

            if ($user->hasRole('user')) {
                $query->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id));
            }

            $tasks = $query->latest()->get();
            return response()->json(TaskResource::collection($tasks));
        } catch (\Exception $e) {
            \Log::error('Task index error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error fetching tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreTaskRequest $request)
    {
        try {
            $user = $request->user();
            if ($user->hasRole('viewer')) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $data = $request->validated();
            $task = Task::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'priority' => $data['priority'] ?? 'medium',
                'due_date' => $data['dueDate'] ?? null,
                'created_by' => $user->id,
                'status' => 'todo',
                'status_history' => [
                    [
                        'status' => 'todo',
                        'timestamp' => now()->toISOString(),
                        'user' => $user->name,
                        'reason' => '',
                    ],
                ],
                'comments' => [],
                'files' => [],
            ]);

        if (!empty($data['assignees']) && is_array($data['assignees'])) {
            \Log::info('Task creation - assignees received', ['assignees' => $data['assignees']]);
            $pivotData = [];
            foreach ($data['assignees'] as $assigneeId) {
                $pivotData[$assigneeId] = [
                    'assigned_by' => $user->id,
                    'assigned_at' => now(),
                ];
            }
            $task->assignees()->sync($pivotData);

            // Send notifications to assignees
            foreach ($data['assignees'] as $assigneeId) {
                $assignee = User::find($assigneeId);
                if ($assignee) {
                    \Log::info('Task creation - sending notification', [
                        'assignee_id' => $assignee->id,
                        'assignee_email' => $assignee->email,
                        'task_id' => $task->id,
                        'task_title' => $task->title
                    ]);

                    // Send email using the WORKING method (improved version)
                    try {
                        $testEmail = $assignee->email;
                        $subject = 'مهمة جديدة موكلة إليك: ' . $task->title;

                        // HTML email with Arabic content and button
                        $message = '
                        <div style="font-family: Arial, sans-serif; direction: rtl; text-align: right; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f9f9f9;">
                            <div style="background-color: #007bff; color: white; padding: 20px; border-radius: 10px 10px 0 0; text-align: center;">
                                <h1 style="margin: 0; font-size: 24px;">نظام إدارة المهام</h1>
                            </div>
                            <div style="padding: 30px; background-color: white; border-radius: 0 0 10px 10px;">
                                <h2 style="color: #333; margin-bottom: 20px;">مرحباً ' . $assignee->name . '،</h2>
                                <p style="font-size: 16px; color: #666; line-height: 1.6;">تم تكليفك بمهمة جديدة من قبل <strong>' . $user->name . '</strong></p>

                                <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; border-right: 4px solid #007bff;">
                                    <h3 style="color: #007bff; margin-top: 0;">تفاصيل المهمة:</h3>
                                    <p style="margin: 10px 0;"><strong>عنوان المهمة:</strong> ' . $task->title . '</p>
                                    <p style="margin: 10px 0;"><strong>الوصف:</strong> ' . ($task->description ?? 'لا يوجد وصف') . '</p>
                                    <p style="margin: 10px 0;"><strong>الأولوية:</strong>
                                        <span style="background-color: ' . ($task->priority === 'high' ? '#dc3545' : ($task->priority === 'medium' ? '#ffc107' : '#28a745')) . '; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                            ' . ($task->priority === 'high' ? 'عالية' : ($task->priority === 'medium' ? 'متوسطة' : 'منخفضة')) . '
                                        </span>
                                    </p>
                                    <p style="margin: 10px 0;"><strong>تاريخ الاستحقاق:</strong> ' . ($task->due_date ?? 'غير محدد') . '</p>
                                </div>

                                <div style="text-align: center; margin: 30px 0;">
                                    <a href="' . config('app.url') . '/tasks.html?task=' . $task->id . '" style="background-color: #007bff; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        عرض المهمة
                                    </a>
                                </div>

                                <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">
                                <p style="font-size: 14px; color: #999; text-align: center;">
                                    شكراً لاستخدامك نظام إدارة المهام!<br>
                                    هذه رسالة آلية، لا ترد عليها.
                                </p>
                            </div>
                        </div>';

                        $headers = [
                            'From: نظام إدارة المهام <noreply@enjaz.tqf.org.sa>',
                            'MIME-Version: 1.0',
                            'Content-Type: text/html; charset=UTF-8'
                        ];

                        $sent = @mail($testEmail, $subject, $message, implode("\r\n", $headers));

                        if ($sent) {
                            \Log::info('Task creation - email sent successfully', ['assignee_email' => $assignee->email]);
                        } else {
                            \Log::error('Task creation - email failed', ['assignee_email' => $assignee->email]);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to send email: ' . $e->getMessage());
                    }

                    // Database notification (for in-app notifications)
                    try {
                        $assignee->notify(new TaskAssignedNotification($task, $user));
                        \Log::info('Task creation - database notification sent', ['assignee_email' => $assignee->email]);
                    } catch (\Exception $e) {
                        \Log::warning('Failed to create database notification: ' . $e->getMessage());
                    }

                } else {
                    \Log::warning('Task creation - assignee not found', ['assignee_id' => $assigneeId]);
                }
            }
        } else {
            \Log::info('Task creation - no assignees provided', ['task_id' => $task->id]);
        }

            $task->load(['assignees:id,name,email', 'creator:id,name,email']);
            return new TaskResource($task);
        } catch (\Exception $e) {
            \Log::error('Task creation error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error creating task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id, Request $request)
    {
        $user = $request->user();
        $task = Task::with(['assignees:id,name,email', 'creator:id,name,email', 'files'])->findOrFail($id);

        if ($user->hasRole('user') && ! $task->assignees->pluck('id')->contains($user->id)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, string $id)
    {
        try {
            $user = $request->user();
            if ($user->hasRole('viewer')) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $task = Task::findOrFail($id);
            $data = $request->validated();

            // Check if task is submitted and user is not admin
            if ($task->submitted && !$user->hasRole('admin')) {
                return response()->json([
                    'message' => 'لا يمكن التعديل. المهمة مُرسلة ومغلقة. المدير فقط يمكنه إعادة فتحها.'
                ], 403);
            }

            // Track status change
            $oldStatus = $task->status;
            $statusChanged = false;

            if (array_key_exists('title', $data)) $task->title = $data['title'];
            if (array_key_exists('description', $data)) $task->description = $data['description'];
            if (array_key_exists('priority', $data)) $task->priority = $data['priority'];

            if (array_key_exists('status', $data) && $data['status'] !== $oldStatus) {
                $task->status = $data['status'];
                $statusChanged = true;

                // If admin changes status back to in_progress, reopen the task
                if ($user->hasRole('admin') && $data['status'] === 'in_progress' && $task->submitted) {
                    $task->submitted = false;
                    $task->submitted_at = null;
                    $task->submitted_by = null;
                }
            }

            if (array_key_exists('dueDate', $data)) $task->due_date = $data['dueDate'];

            $task->save();

            if (isset($data['assignees']) && is_array($data['assignees'])) {
                // Get current assignees before sync
                $oldAssigneeIds = $task->assignees->pluck('id')->toArray();

                $pivotData = [];
                foreach ($data['assignees'] as $assigneeId) {
                    $pivotData[$assigneeId] = [
                        'assigned_by' => $user->id,
                        'assigned_at' => now(),
                    ];
                }
                $task->assignees()->sync($pivotData);

                // Send email notifications to newly added assignees
                $newAssigneeIds = array_diff($data['assignees'], $oldAssigneeIds);
                foreach ($newAssigneeIds as $assigneeId) {
                    $assignee = User::find($assigneeId);
                    if ($assignee) {
                        try {
                            $assignee->notify(new TaskAssignedNotification($task, $user));
                        } catch (\Exception $e) {
                            \Log::warning('Failed to send email notification: ' . $e->getMessage());
                        }
                    }
                }
            }

            // Load relationships FIRST
            $task->load(['assignees:id,name,email', 'creator:id,name,email']);

            // Send notification about status change (AFTER load)
            if ($statusChanged) {
                $statusLabels = [
                    'in_progress' => 'تحت الإجراء',
                    'done' => 'تم التنفيذ',
                    'rejected' => 'اعتذار',
                ];
                $statusLabel = $statusLabels[$data['status']] ?? $data['status'];
                $this->sendTaskNotification($task, $user, 'status', "قام {$user->name} بتحديث حالة المهمة إلى: {$statusLabel}");
            }

            return new TaskResource($task);

        } catch (\Exception $e) {
            \Log::error('Task update error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error updating task',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id, Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('viewer')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $task = Task::findOrFail($id);
        $task->delete();
        return response()->noContent();
    }

    public function addComment(string $id, Request $request)
    {
        $request->validate(['text' => 'required|string|max:2000']);
        $task = Task::findOrFail($id);
        $user = $request->user();

        // Check if task is submitted and user is not admin
        if ($task->submitted && !$user->hasRole('admin')) {
            return response()->json([
                'message' => 'لا يمكن إضافة تعليق. المهمة مُرسلة ومغلقة.'
            ], 403);
        }

        $comments = $task->comments ?? [];
        $comments[] = [
            'id' => (string) str()->uuid(),
            'text' => $request->input('text'),
            'author' => $user->name,
            'author_id' => $user->id,
            'timestamp' => now()->toISOString(),
        ];
        $task->comments = $comments;
        $task->save();

        // Load relationships FIRST
        $task->load(['assignees:id,name,email', 'creator:id,name,email']);

        // Send notification (AFTER load)
        $this->sendTaskNotification($task, $user, 'comment', "قام {$user->name} بإضافة تعليق على المهمة");

        return new TaskResource($task);
    }

    public function assign(string $id, Request $request)
    {
        $request->validate(['userId' => 'required|exists:users,id']);
        $task = Task::findOrFail($id);
        $userId = $request->input('userId');

        $task->assignees()->syncWithoutDetaching([
            $userId => [
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
            ],
        ]);

        // Send email notification to the assigned user
        $assignee = User::find($userId);
        if ($assignee) {
            try {
                Log::debug('Assign: notifying user about task assignment', [
                    'assignee_id' => $assignee->id,
                    'assignee_email' => $assignee->email,
                    'task_id' => $task->id,
                ]);
                $assignee->notify(new TaskAssignedNotification($task, $request->user()));
                Log::debug('Assign: notification dispatched');
            } catch (\Throwable $e) {
                Log::error('Assign: failed to send TaskAssignedNotification: '.$e->getMessage());
            }
        }

        $task->load(['assignees:id,name,email', 'creator:id,name,email']);
        return new TaskResource($task);
    }

    public function unassign(string $id, Request $request)
    {
        $request->validate(['userId' => 'required|exists:users,id']);
        $task = Task::findOrFail($id);
        $task->assignees()->detach($request->input('userId'));
        $task->load(['assignees:id,name,email', 'creator:id,name,email']);
        return new TaskResource($task);
    }

    public function uploadFiles(string $id, Request $request)
    {
        try {
            // Validate files
            if (!$request->hasFile('files')) {
                return response()->json(['message' => 'No files uploaded'], 400);
            }

            $task = Task::findOrFail($id);
            $user = $request->user();

            // Check permission - Allow both admin and assignees
            if (!$user->hasRole('admin') && !$task->assignees->pluck('id')->contains($user->id)) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            // Check if task is submitted and user is not admin
            if ($task->submitted && !$user->hasRole('admin')) {
                return response()->json([
                    'message' => 'لا يمكن رفع ملفات. المهمة مُرسلة ومغلقة.'
                ], 403);
            }

            $existingFiles = $task->files ?? [];
            $uploadedFiles = $request->file('files');

            // Handle single file or array of files
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [$uploadedFiles];
            }

            foreach ($uploadedFiles as $uploaded) {
                // Generate unique filename
                $filename = time() . '_' . uniqid() . '_' . $uploaded->getClientOriginalName();

                // Store file in public storage
                $path = $uploaded->storeAs('task_files', $filename, 'public');

                // 1) Keep existing embedded JSON entry on the task (backward compatibility)
                $existingFiles[] = [
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'name' => $uploaded->getClientOriginalName(),
                    'filename' => $filename,
                    'path' => url('api/v1/storage/' . $path),
                    'url' => url('api/v1/storage/' . $path),
                    'size' => $uploaded->getSize(),
                    'uploaded_by' => $user->name,
                    'uploaded_by_id' => $user->id,
                    'uploaded_at' => now()->toISOString(),
                ];

                // 2) Also create a central File record so it appears in the Files library
                File::create([
                    'task_id' => $task->id,
                    'user_id' => $user->id,
                    'filename_original' => $uploaded->getClientOriginalName(),
                    'path' => $path, // stored relative path on public disk
                    'mime_type' => $uploaded->getClientMimeType(),
                    'size' => $uploaded->getSize(),
                ]);
            }

            $task->files = $existingFiles;
            $task->save();

            // Load relationships FIRST
            $task->load(['assignees:id,name,email', 'creator:id,name,email']);

            // Send notification (AFTER load)
            $fileCount = count($uploadedFiles);
            $this->sendTaskNotification($task, $user, 'file', "قام {$user->name} برفع {$fileCount} ملف للمهمة");

            return new TaskResource($task);

        } catch (\Exception $e) {
            \Log::error('File upload error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error uploading files',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit task (employee marks task as done and submits it)
     */
    public function submitTask(string $id, Request $request)
    {
        try {
            $user = $request->user();
            $task = Task::findOrFail($id);

            // Only assignees can submit
            if (!$task->assignees->pluck('id')->contains($user->id)) {
                return response()->json(['message' => 'فقط الموظف المُسند له المهمة يمكنه إرسالها'], 403);
            }

            // Task must be in done status to be submitted
            if ($task->status !== 'done') {
                return response()->json(['message' => 'يجب تحويل حالة المهمة إلى "تم التنفيذ" قبل الإرسال'], 400);
            }

            // Already submitted
            if ($task->submitted) {
                return response()->json(['message' => 'المهمة مُرسلة بالفعل'], 400);
            }

            // Submit the task
            $task->submitted = true;
            $task->submitted_at = now();
            $task->submitted_by = $user->id;
            $task->save();

            // Load relationships
            $task->load(['assignees:id,name,email', 'creator:id,name,email']);

            // Send notification to admin/creator
            $this->sendTaskNotification($task, $user, 'submit', "قام {$user->name} بإرسال المهمة وإغلاقها");

            return new TaskResource($task);

        } catch (\Exception $e) {
            \Log::error('Task submit error: ' . $e->getMessage());
            return response()->json([
                'message' => 'خطأ في إرسال المهمة',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a file from task
     */
    public function deleteFile(string $id, Request $request)
    {
        try {
            $request->validate(['fileId' => 'required|string']);

            $task = Task::findOrFail($id);
            $user = $request->user();
            $fileId = $request->input('fileId');

            // Check permission - Allow both admin and assignees
            if (!$user->hasRole('admin') && !$task->assignees->pluck('id')->contains($user->id)) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            // Check if task is submitted and user is not admin
            if ($task->submitted && !$user->hasRole('admin')) {
                return response()->json([
                    'message' => 'لا يمكن حذف الملفات. المهمة مُرسلة ومغلقة.'
                ], 403);
            }

            $files = $task->files ?? [];
            $fileToDelete = null;
            $newFiles = [];

            foreach ($files as $file) {
                if ($file['id'] === $fileId) {
                    $fileToDelete = $file;
                } else {
                    $newFiles[] = $file;
                }
            }

            if (!$fileToDelete) {
                return response()->json(['message' => 'الملف غير موجود'], 404);
            }

            // Delete physical file
            $filename = $fileToDelete['filename'] ?? null;
            if ($filename) {
                $filePath = storage_path('app/public/task_files/' . $filename);
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Update task files
            $task->files = $newFiles;
            $task->save();

            $task->load(['assignees:id,name,email', 'creator:id,name,email']);

            return new TaskResource($task);

        } catch (\Exception $e) {
            \Log::error('File delete error: ' . $e->getMessage());
            return response()->json([
                'message' => 'خطأ في حذف الملف',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notification to relevant users about task activity
     * IMPORTANT: Call this AFTER $task->load() to ensure relationships are loaded
     */
    private function sendTaskNotification($task, $currentUser, $type, $message)
    {
        try {
            // Safety check: ensure relationships are loaded
            if (!$task->relationLoaded('creator') || !$task->relationLoaded('assignees')) {
                \Log::warning('sendTaskNotification called before relationships loaded');
                return;
            }

            // Get all relevant users (creator + assignees) except current user
            $usersToNotify = collect();

            // Add task creator (with null check)
            if ($task->creator && $task->creator->id !== $currentUser->id) {
                $usersToNotify->push($task->creator);
            }

            // Add assignees (with null check)
            if ($task->assignees) {
                foreach ($task->assignees as $assignee) {
                    if ($assignee && $assignee->id !== $currentUser->id) {
                        $usersToNotify->push($assignee);
                    }
                }
            }

            // Remove duplicates
            $usersToNotify = $usersToNotify->unique('id');

            // Send Laravel notification to each user
            foreach ($usersToNotify as $user) {
                try {
                    $user->notify(new \App\Notifications\TaskActivityNotification(
                        $task,
                        $currentUser,
                        $type,
                        $message
                    ));
                } catch (\Exception $e) {
                    \Log::warning('Failed to send notification to user ' . $user->id . ': ' . $e->getMessage());
                    // Continue with other users even if one fails
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to send task notification: ' . $e->getMessage());
            // Don't throw - notification failure shouldn't break the main operation
        }
    }
}
