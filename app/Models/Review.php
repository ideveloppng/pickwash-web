<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    protected $fillable = ['order_id', 'vendor_id', 'user_id', 'rating', 'comment'];
}