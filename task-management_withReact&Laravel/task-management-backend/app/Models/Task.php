<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'created_by',
        'opened_at',
        'completed_at',
        'approved_at',
        'status_history',
        'comments',
        'files',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'due_date' => 'datetime',
        'opened_at' => 'datetime',
        'completed_at' => 'datetime',
        'approved_at' => 'datetime',
        'status_history' => 'array',
        'comments' => 'array',
        'files' => 'array',
    ];

    /**
     * Get the user who created this task.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the users assigned to this task.
     */
    public function assignees()
    {
        return $this->belongsToMany(User::class, 'task_assignees');
    }

    /**
     * Get the files attached to this task.
     */
    public function attachedFiles()
    {
        return $this->hasMany(File::class);
    }

    /**
     * Add a comment to the task.
     */
    public function addComment($text, $author)
    {
        $comments = $this->comments ?? [];
        $comments[] = [
            'id' => uniqid(),
            'text' => $text,
            'author' => $author,
            'timestamp' => now()->toISOString(),
        ];
        $this->update(['comments' => $comments]);
    }

    /**
     * Add a file to the task.
     */
    public function addFile($fileData)
    {
        $files = $this->files ?? [];
        $files[] = [
            'id' => uniqid(),
            'name' => $fileData['name'],
            'size' => $fileData['size'],
            'type' => $fileData['type'],
            'uploadedBy' => $fileData['uploadedBy'],
            'uploadedAt' => now()->toISOString(),
            'url' => $fileData['url'],
        ];
        $this->update(['files' => $files]);
    }

    /**
     * Update task status and add to history.
     */
    public function updateStatus($status, $user, $reason = null)
    {
        $statusHistory = $this->status_history ?? [];
        $statusHistory[] = [
            'status' => $status,
            'timestamp' => now()->toISOString(),
            'user' => $user,
            'reason' => $reason,
        ];

        $this->update([
            'status' => $status,
            'status_history' => $statusHistory,
        ]);

        // Update timestamps based on status
        if ($status === 'in_progress' && !$this->opened_at) {
            $this->update(['opened_at' => now()]);
        } elseif ($status === 'done' && !$this->completed_at) {
            $this->update(['completed_at' => now()]);
        } elseif ($status === 'pending_approval' && !$this->approved_at) {
            $this->update(['approved_at' => now()]);
        }
    }
}
