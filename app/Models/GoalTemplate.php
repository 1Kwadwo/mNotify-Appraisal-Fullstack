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
        'published_at',
        'published_by',
        'publish_message',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'deadline' => 'datetime',
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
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

    // Relationship to the user who published the template
    public function publishedBy()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    // Scope for published templates
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    // Scope for unpublished templates
    public function scopeUnpublished($query)
    {
        return $query->where('is_published', false);
    }

    // Method to publish the goal template
    public function publish(User $user, string $message = null): bool
    {
        try {
            $this->update([
                'is_published' => true,
                'published_at' => now(),
                'published_by' => $user->id,
                'publish_message' => $message,
            ]);

            // Send notifications to all employees
            \App\Services\NotificationService::sendGoalFormPublishedNotifications($this);

            return true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to publish goal template', [
                'template_id' => $this->id,
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    // Method to unpublish the template
    public function unpublish(): bool
    {
        return $this->update([
            'is_published' => false,
            'published_at' => null,
            'published_by' => null,
            'publish_message' => null,
        ]);
    }

    // Check if template is published
    public function isPublished(): bool
    {
        return $this->is_published;
    }
}