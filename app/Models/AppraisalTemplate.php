<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppraisalTemplate extends Model
{
    use HasFactory;

    // Columns that can be mass-assigned
    protected $fillable = [
        'name',
        'period',
        'kpi_weight',
        'competency_weight',
        'is_active',
        'is_published',
        'published_at',
        'published_by',
        'publish_message',
    ];

    // Casts for proper data types
    protected $casts = [
        'kpi_weight' => 'decimal:2',
        'competency_weight' => 'decimal:2',
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // Optional: define relationship to appraisals
    public function appraisals()
    {
        return $this->hasMany(Appraisal::class, 'template_id');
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

    // Method to publish the template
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
            \App\Services\NotificationService::sendAppraisalTemplatePublishedNotifications($this);

            return true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to publish template', [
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