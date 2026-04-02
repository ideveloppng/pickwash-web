<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_id',
        'items',
        'subtotal',
        'service_fee',
        'total_amount',
        'pickup_date',
        'pickup_time',
        'starch_level',
        'status',
        'payment_status',
        'proof_of_payment',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'items' => 'array', // This turns the JSON string back into a readable array
        ];
    }

    /**
     * Get the Vendor this order belongs to
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * Get the User who placed the order
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function review() {
        return $this->hasOne(Review::class);
    }
}