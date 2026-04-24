<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Subscription;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'days_before',
        'type',
        'is_sent',
    ];

    protected $casts = [
        'days_before' => 'integer',
        'is_sent' => 'boolean',
    ];

    // Relationships
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    // Helper to mark as sent
    public function markAsSent()
    {
        $this->update(['is_sent' => true]);
    }
}
