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
        'kyc_document',
        'kyc_status',
        'commission_rate',
        'delivery_base_fee', 
        'delivery_fee_per_km',
        'offers_express', // REQUIRED
        'express_fee'     // REQUIRED
    ];

    protected $casts = [
        'offers_express' => 'boolean',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}