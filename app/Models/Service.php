<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'name',
        'description',
        'price',
        'icon',
        'category'
    ];

    /**
     * Get the items/sub-prices for this service (e.g., Shirt, Trousers prices)
     */
    public function items(): HasMany
    {
        return $this->hasMany(ServiceItem::class);
    }

    /**
     * Get the Vendor that owns this service
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }
}