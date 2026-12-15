<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskAssignment extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'assigned_by',
        'assignment_status_id',
        'assigned_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
        ];
    }

    // The task associated with this assignment
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    // Employee assigned to the task
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Employee who assigned the task
    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // Individual assignment progress
    public function assignmentStatus(): BelongsTo
    {
        return $this->belongsTo(
            TaskAssignmentStatus::class,
            'assignment_status_id'
        );
    }
}
