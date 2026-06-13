<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\OrderTracking;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'total',
        'status',
        'payment_method',
        'vendor_status',
        'transaction_id',
        'reference',
        'payment_provider',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderTrackings()
    {
        return $this->hasMany(OrderTracking::class)->orderBy('created_at', 'desc');
    }
}
