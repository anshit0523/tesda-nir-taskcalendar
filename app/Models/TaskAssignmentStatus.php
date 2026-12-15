<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskAssignmentStatus extends Model
{
    protected $fillable = [
        'status_name',
        'description',
    ];

    public function taskAssignments(): HasMany
    {
        return $this->hasMany(TaskAssignment::class, 'assignment_status_id');
    }
}
