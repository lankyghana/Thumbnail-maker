<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subject',
        'status',
        'priority',
        'assignee_id',
        'messages',
        'last_response_at',
    ];

    protected function casts(): array
    {
        return [
            'messages' => 'array',
            'last_response_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this ticket.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the assignee for this ticket.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    /**
     * Scope to get open tickets.
     */
    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['open', 'in_progress']);
    }

    /**
     * Add a message to the ticket.
     */
    public function addMessage(array $message): void
    {
        $messages = $this->messages ?? [];
        $messages[] = array_merge($message, [
            'timestamp' => now()->toISOString(),
            'id' => uniqid(),
        ]);
        
        $this->update([
            'messages' => $messages,
            'last_response_at' => now(),
        ]);
    }
}