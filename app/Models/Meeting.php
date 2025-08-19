<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Meeting extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_time',
        'end_time',
        'location',
        'meeting_type',
        'platform',
        'meeting_link',
        'meeting_id',
        'president_name',
        'secretary_name',
        'expected_participants',
        'actual_participants',
        'agenda',
        'objectives',
        'status',
        'audio_file_path',
        'transcript_file_path',
        'meeting_settings',
        'created_by',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'meeting_settings' => 'array',
    ];

    protected $dates = [
        'start_time',
        'end_time',
    ];

    // Relacionamentos
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function meetingMinute(): HasOne
    {
        return $this->hasOne(MeetingMinute::class);
    }

    // Scopes
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOnline($query)
    {
        return $query->where('meeting_type', 'online');
    }

    public function scopePresential($query)
    {
        return $query->where('meeting_type', 'presential');
    }

    // Métodos
    public function isOnline(): bool
    {
        return $this->meeting_type === 'online';
    }

    public function isPresential(): bool
    {
        return $this->meeting_type === 'presential';
    }

    public function isHybrid(): bool
    {
        return $this->meeting_type === 'hybrid';
    }

    public function hasAudio(): bool
    {
        return !empty($this->audio_file_path);
    }

    public function hasTranscript(): bool
    {
        return !empty($this->transcript_file_path);
    }

    public function getDurationAttribute()
    {
        if ($this->start_time && $this->end_time) {
            return $this->start_time->diffInMinutes($this->end_time);
        }
        return null;
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? $this->start_time->format('d/m/Y H:i') : null;
    }

    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? $this->end_time->format('d/m/Y H:i') : null;
    }
}
