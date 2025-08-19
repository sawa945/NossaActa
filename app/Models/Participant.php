<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participant extends Model
{
    protected $fillable = [
        'meeting_id',
        'name',
        'email',
        'phone',
        'role',
        'organization',
        'participation_type',
        'status',
        'joined_at',
        'left_at',
        'notes',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime',
    ];

    protected $dates = [
        'joined_at',
        'left_at',
    ];

    // Relacionamentos
    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    // Scopes
    public function scopeAttended($query)
    {
        return $query->where('status', 'attended');
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopePresenters($query)
    {
        return $query->where('participation_type', 'presenter');
    }

    public function scopeObservers($query)
    {
        return $query->where('participation_type', 'observer');
    }

    // Métodos
    public function isAttended(): bool
    {
        return $this->status === 'attended';
    }

    public function isAbsent(): bool
    {
        return $this->status === 'absent';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isPresenter(): bool
    {
        return $this->participation_type === 'presenter';
    }

    public function isObserver(): bool
    {
        return $this->participation_type === 'observer';
    }

    public function isAttendee(): bool
    {
        return $this->participation_type === 'attendee';
    }

    public function markAsAttended(): void
    {
        $this->update([
            'status' => 'attended',
            'joined_at' => now(),
        ]);
    }

    public function markAsAbsent(): void
    {
        $this->update(['status' => 'absent']);
    }

    public function leave(): void
    {
        $this->update(['left_at' => now()]);
    }

    public function getAttendanceDurationAttribute()
    {
        if ($this->joined_at && $this->left_at) {
            return $this->joined_at->diffInMinutes($this->left_at);
        }
        return null;
    }

    public function getFormattedJoinedAtAttribute()
    {
        return $this->joined_at ? $this->joined_at->format('H:i') : null;
    }

    public function getFormattedLeftAtAttribute()
    {
        return $this->left_at ? $this->left_at->format('H:i') : null;
    }
}
