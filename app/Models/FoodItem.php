<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'offer_type',
        'name',
        'category',
        'description',
        'normal_price',
        'discount_price',
        'stock',
        'district',
        'pickup_address',
        'pickup_window',
        'best_before',
        'image_path',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'best_before' => 'datetime',
        ];
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}
