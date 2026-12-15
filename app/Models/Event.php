<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'created_by',
        'event_type_id',
        'event_status_id',
        'approved_by',
        'title',
        'description',
        'start_datetime',
        'end_datetime',
        'venue',
        'is_all_day',
        'memorandum_reference',
        'memorandum_file_path',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'approved_at' => 'datetime',
            'is_all_day' => 'boolean',
        ];
    }

    // Employee who created the event
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Employee who approved the event
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Event category
    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type_id');
    }

    // Event approval status
    public function eventStatus(): BelongsTo
    {
        return $this->belongsTo(EventStatus::class, 'event_status_id');
    }

    // Employees participating in the event
    public function participants(): HasMany
    {
        return $this->hasMany(EventParticipant::class);
    }
}
