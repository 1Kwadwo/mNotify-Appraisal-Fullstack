<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoalTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'period',
        'description',
        'instructions',
        'start_date',
        'deadline',
        'is_active',
        'is_published',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'deadline' => 'datetime',
        'is_active' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function employeeGoals()
    {
        return $this->hasMany(EmployeeGoal::class);
    }

    public function isAvailableForSubmission()
    {
        return $this->is_active && 
               $this->is_published && 
               now()->between($this->start_date, $this->deadline);
    }

    public function isExpired()
    {
        return now()->isAfter($this->deadline);
    }

    public function getStatusAttribute()
    {
        if (!$this->is_published) return 'draft';
        if ($this->isExpired()) return 'expired';
        if ($this->isAvailableForSubmission()) return 'active';
        return 'scheduled';
    }
}