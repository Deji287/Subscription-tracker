<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


use App\Models\User;
use App\Models\Category;
use App\Models\Payment;
use App\Models\Reminder;

class Subscription extends Model
{
    use HasFactory, SoftDeletes; // optional soft deletes

    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'description',
        'amount',
        'currency',
        'billing_cycle',
        'start_date',
        'next_billing_date',
        'end_date',
        'status',
        'payment_method',
        'url',
        'notes',
        'auto_renew',
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_billing_date' => 'date',
        'end_date' => 'date',
        'auto_renew' => 'boolean',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    // Helpers
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isCanceled()
    {
        return $this->status === 'canceled';
    }

    public function markAsCanceled()
    {
        $this->update(['status' => 'canceled', 'auto_renew' => false]);
    }

    public function calculateNextBillingDate(): \Carbon\Carbon
    {
        $start = $this->next_billing_date ?? $this->start_date;
        return match ($this->billing_cycle) {
            'weekly' => $start->copy()->addWeek(),
            'monthly' => $start->copy()->addMonth(),
            'quarterly' => $start->copy()->addMonths(3),
            'yearly' => $start->copy()->addYear(),
            default => $start->copy()->addMonth(),
        };
    }
}
