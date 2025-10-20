<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'action_text',
        'action_url',
        'priority',
        'is_read',
        'read_at',
        'related_appraisal_id',
        'sent_by_user_id',
        'created_by',
        'metadata'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function relatedAppraisal()
    {
        return $this->belongsTo(Appraisal::class, 'related_appraisal_id');
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by_user_id');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByPriority($query, $priority = null)
    {
        if ($priority) {
            return $query->where('priority', $priority);
        }
        
        return $query->orderByRaw("
            CASE priority 
                WHEN 'urgent' THEN 1 
                WHEN 'high' THEN 2 
                WHEN 'medium' THEN 3 
                WHEN 'low' THEN 4 
                ELSE 5 
            END
        ");
    }

    // Helper methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => Carbon::now()
        ]);
    }

    public static function createReminder($userId, $title, $message, $appraisalId = null, $sentByUserId = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'reminder',
            'title' => $title,
            'message' => $message,
            'action_text' => 'View Appraisal',
            'action_url' => $appraisalId ? route('appraisals.show', $appraisalId) : route('dashboard'),
            'priority' => 'high',
            'related_appraisal_id' => $appraisalId,
            'sent_by_user_id' => $sentByUserId
        ]);
    }

    public static function createAlert($userId, $type, $title, $message, $priority = 'medium', $actionText = null, $actionUrl = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_text' => $actionText,
            'action_url' => $actionUrl,
            'priority' => $priority
        ]);
    }

    public static function sendReminder($userId, $title, $message, $actionUrl = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'reminder',
            'title' => $title,
            'message' => $message,
            'action_text' => 'Take Action',
            'action_url' => $actionUrl ?: route('dashboard'),
            'priority' => 'high',
            'sent_by_user_id' => auth()->id()
        ]);
    }

    public static function sendAlert($userId, $title, $message, $priority = 'urgent')
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'alert',
            'title' => $title,
            'message' => $message,
            'priority' => $priority,
            'sent_by_user_id' => auth()->id()
        ]);
    }

    public static function sendInfo($userId, $title, $message, $actionUrl = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => 'info',
            'title' => $title,
            'message' => $message,
            'action_text' => 'View Details',
            'action_url' => $actionUrl ?: route('dashboard'),
            'priority' => 'medium',
            'sent_by_user_id' => auth()->id()
        ]);
    }

    public static function createForUser($userId, $type, $title, $message, $options = [])
    {
        return self::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $options['action_url'] ?? null,
            'action_text' => $options['action_text'] ?? null,
            'priority' => $options['priority'] ?? 'medium',
            'sent_by_user_id' => $options['created_by'] ?? auth()->id(),
            'related_appraisal_id' => $options['appraisal_id'] ?? null
        ]);
    }
}