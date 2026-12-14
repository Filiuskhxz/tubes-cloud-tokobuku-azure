<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_price',
        'payment_status',
        'xendit_external_id',
        'xendit_invoice_url',
        'stock_reduced_at',
        'reward_points_sent_at',
        'reward_points_status',
        'reward_points_response',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
