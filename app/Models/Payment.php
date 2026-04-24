<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Subscription;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'paid_at',
        'amount',
        'currency',
        'transaction_id',
        'status',
        'notes',
    ];

    protected $casts = [
        'paid_at' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}
