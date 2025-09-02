<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'payment_method',
        'payment_status',
        'currency',
        'amount',
        'user_id',
        'product_id',
        'course_id',
        'billing_name',
        'billing_email',
        'billing_address',
        'billing_city',
        'billing_zip',
        'billing_country',
        'shipping_name',
        'shipping_email',
        'shipping_address',
        'shipping_city',
        'shipping_zip',
        'shipping_country',
        'shipping_method',
        'shipping_tracking_number',
        'shipping_status',
        'shipping_carrier',
        'shipping_cost',
        'shipping_tax',
        'shipping_discount',
        'shipping_total',
        'status',
        'notes'
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'shipping_tax' => 'decimal:2',
        'shipping_discount' => 'decimal:2',
        'shipping_total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown',
        };
    }
    public function getPaymentStatusLabelAttribute()
    {
        return match ($this->payment_status) {
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
            default => 'Unknown',
        };
    }
    public function getShippingStatusLabelAttribute()
    {
        return match ($this->shipping_status) {
            'pending' => 'Pending',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            default => 'Unknown',
        };
    }
    public function getShippingMethodLabelAttribute()
    {
        return match ($this->shipping_method) {
            'standard' => 'Standard',
            'express' => 'Express',
            default => 'Unknown',
        };
    }
}
