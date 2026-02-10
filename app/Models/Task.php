<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'deadline',
        'is_completed',
        'completed_at'
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk filter
    public function scopeToday($query)
    {
        return $query->whereDate('deadline', Carbon::today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('deadline', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }

    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_completed', false);
    }

    public function scopePriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    // Cek apakah deadline sudah lewat
    public function getIsOverdueAttribute()
    {
        return !$this->is_completed && $this->deadline < Carbon::today();
    }

    // Hitung hari tersisa
    public function getDaysLeftAttribute()
    {
        $deadline = Carbon::parse($this->deadline);
        $now = Carbon::now();
        
        if ($this->is_completed) {
            return 'Selesai';
        }
        
        if ($deadline->isToday()) {
            return 'Hari ini';
        }
        
        if ($deadline->isPast()) {
            return $now->diffInDays($deadline) . ' hari terlambat';
        }
        
        return $now->diffInDays($deadline) . ' hari lagi';
    }

    // Warna berdasarkan priority
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'high' => 'danger',
            'medium' => 'warning',
            'low' => 'success',
            default => 'secondary'
        };
    }

    // Warna berdasarkan deadline
    public function getDeadlineColorAttribute()
    {
        if ($this->is_completed) {
            return 'success';
        }
        
        if ($this->is_overdue) {
            return 'danger';
        }
        
        $daysLeft = Carbon::parse($this->deadline)->diffInDays(Carbon::today());
        
        if ($daysLeft == 0) {
            return 'warning';
        }
        
        if ($daysLeft <= 2) {
            return 'info';
        }
        
        return 'secondary';
    }
}