<?php

namespace App\Notifications;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskActivityNotification extends Notification
{
    protected $task;
    protected $actionBy;
    protected $actionType;
    protected $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task, User $actionBy, string $actionType, string $message)
    {
        $this->task = $task;
        $this->actionBy = $actionBy;
        $this->actionType = $actionType;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        // Only database notification (no email to avoid spam)
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'assigned_by' => $this->actionBy->name,
            'assigned_by_id' => $this->actionBy->id,
            'type' => $this->actionType,
            'message' => $this->message . ': ' . $this->task->title,
        ];
    }
}
