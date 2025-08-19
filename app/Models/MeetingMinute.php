<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingMinute extends Model
{
    protected $fillable = [
        'meeting_id',
        'meeting_number',
        'meeting_date',
        'start_time',
        'end_time',
        'president_name',
        'secretary_name',
        'attendees_list',
        'absentees_list',
        'agenda_items',
        'discussions',
        'decisions',
        'action_items',
        'next_meeting',
        'additional_notes',
        'generation_method',
        'ai_generated_content',
        'manual_content',
        'pdf_file_path',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'meeting_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'approved_at' => 'datetime',
    ];

    protected $dates = [
        'meeting_date',
        'start_time',
        'end_time',
        'approved_at',
    ];

    // Relacionamentos
    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeReview($query)
    {
        return $query->where('status', 'review');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFinalized($query)
    {
        return $query->where('status', 'finalized');
    }

    public function scopeAiGenerated($query)
    {
        return $query->where('generation_method', '!=', 'manual');
    }

    // Métodos
    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isReview(): bool
    {
        return $this->status === 'review';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isFinalized(): bool
    {
        return $this->status === 'finalized';
    }

    public function isAiGenerated(): bool
    {
        return $this->generation_method !== 'manual';
    }

    public function hasPdf(): bool
    {
        return !empty($this->pdf_file_path);
    }

    public function approve(User $user): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
    }

    public function finalize(): void
    {
        $this->update(['status' => 'finalized']);
    }

    public function getFormattedMeetingDateAttribute()
    {
        return $this->meeting_date ? $this->meeting_date->format('d/m/Y') : null;
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? $this->start_time->format('H:i') : null;
    }

    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? $this->end_time->format('H:i') : null;
    }

    public function getDurationAttribute()
    {
        if ($this->start_time && $this->end_time) {
            return $this->start_time->diffInMinutes($this->end_time);
        }
        return null;
    }
}
