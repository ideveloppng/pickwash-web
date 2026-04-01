<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'name', 
        'slug', 
        'image', 
        'address', 
        'location_district', 
        'lat', 
        'lng', 
        'rating', 
        'status',
        'kyc_verified',
        'commission_rate',
        'delivery_base_fee', 
        'delivery_fee_per_km'
    ];

    /**
     * Relationship: A Vendor has many Services (Categories)
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Relationship: A Vendor has many Orders
     * FIXED: This was missing and caused the error
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relationship: A Vendor belongs to a User (Owner)
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}