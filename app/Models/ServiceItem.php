<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'clothing_type',
        'price_colored',
        'price_white',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}