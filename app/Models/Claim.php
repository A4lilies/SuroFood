<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'claim_code',
        'food_item_id',
        'user_id',
        'quantity',
        'total_price',
        'pickup_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'pickup_time' => 'datetime',
        ];
    }

    public function foodItem(): BelongsTo
    {
        return $this->belongsTo(FoodItem::class);
    }

    public function claimer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
