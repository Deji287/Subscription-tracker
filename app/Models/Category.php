<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Subscription;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',

    ];

    // Relationships
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
