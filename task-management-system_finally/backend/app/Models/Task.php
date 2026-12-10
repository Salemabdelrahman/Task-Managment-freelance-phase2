<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title','description','status','priority','due_date','created_by','status_history','comments','files','opened_at','completed_at','approved_at','submitted','submitted_at','submitted_by'
    ];

    protected $casts = [
        'status_history' => 'array',
        'comments' => 'array',
        'files' => 'array',
        'submitted' => 'boolean',
        'due_date' => 'datetime',
        'opened_at' => 'datetime',
        'completed_at' => 'datetime',
        'approved_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignees()
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['assigned_by','assigned_at'])
            ->withTimestamps();
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }
}
