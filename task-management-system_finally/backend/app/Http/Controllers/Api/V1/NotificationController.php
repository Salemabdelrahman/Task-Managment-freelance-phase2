<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get user notifications
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            // Get notifications for current user
            $query = $user->notifications();

            // Filter unread only
            if ($request->boolean('unreadOnly')) {
                $query->whereNull('read_at');
            }

            // Limit results
            $limit = $request->query('limit', 50);
            $query->limit((int) $limit);

            $notifications = $query->latest()->get();

            // Format notifications
            // $formatted = $notifications->map(function ($notification) {
            //     $data = $notification->data ?? [];

            //     return [
            //         'id' => $notification->id,
            //         'type' => $data['type'] ?? 'info',
            //         'message' => $data['message'] ?? '',
            //         'task_id' => $data['task_id'] ?? null,
            //         'task_title' => $data['task_title'] ?? null,
            //         'assigned_by' => $data['assigned_by'] ?? null,
            //         'assigned_by_id' => $data['assigned_by_id'] ?? null,
            //         'read_at' => $notification->read_at ? $notification->read_at->toISOString() : null,
            //         'created_at' => $notification->created_at->toISOString(),
            //     ];
            // });
            $formatted = $notifications->map(function ($notification) {
                $data = $notification->data ?? [];

                // توليد رابط ذكي حسب نوع الإشعار
                $redirectUrl = null;
                if (!empty($data['task_id'])) {
                    // Frontend deep-link: open tasks page and auto-open task details modal
                    $redirectUrl = "/tasks.html?taskId=" . $data['task_id'];
                } elseif (!empty($data['project_id'])) {
                    $redirectUrl = "/projects.html?projectId=" . $data['project_id'];
                }

                return [
                    'id' => $notification->id,
                    'type' => $data['type'] ?? 'info',
                    'message' => $data['message'] ?? '',
                    'task_id' => $data['task_id'] ?? null,
                    'task_title' => $data['task_title'] ?? null,
                    'assigned_by' => $data['assigned_by'] ?? null,
                    'assigned_by_id' => $data['assigned_by_id'] ?? null,
                    'redirect_url' => $redirectUrl, // 👈 أضفناها هنا
                    'read_at' => $notification->read_at ? $notification->read_at->toISOString() : null,
                    'created_at' => $notification->created_at->toISOString(),
                ];
            });


            return response()->json(['data' => $formatted]);

        } catch (\Exception $e) {
            \Log::error('Notification index error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error fetching notifications',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(string $id, Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $notification = $user->notifications()->findOrFail($id);

            // Manually mark as read for custom Notification model
            $notification->read_at = now();
            $notification->save();

            return response()->json([
                'message' => 'Notification marked as read',
                'notification' => [
                    'id' => $notification->id,
                    'read_at' => optional($notification->read_at)->toISOString(),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Mark as read error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error marking notification as read',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete notification
     */
    public function destroy(string $id, Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            $notification = $user->notifications()->findOrFail($id);
            $notification->delete();

            return response()->json([
                'message' => 'Notification deleted'
            ]);

        } catch (\Exception $e) {
            \Log::error('Delete notification error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error deleting notification',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all as read
     */
   public function markAllAsRead()
    {
        try {
            $user = auth()->user();

            if (!$user) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }

            // Mark all unread custom notifications as read
            $user->notifications()
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            return response()->json(['message' => 'All notifications marked as read']);
        } catch (\Exception $e) {
            \Log::error('Mark all as read error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Server Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
