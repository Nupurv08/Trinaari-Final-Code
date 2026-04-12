<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    // Aapki table ka naam
    protected $table = 'orders';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'merchant_tid',     // PhonePe unique Transaction ID
        'transaction_id',    // PhonePe Success Reference ID
        'customer_name',
        'total_amount',
        'status',           // 'Pending', 'Success', 'Failed'
        'payment_method',   // 'PhonePe'
        'address'           // Shipping address
    ];

    /**
     * Default values for attributes.
     */
    protected $attributes = [
        'status' => 'Pending',
        'payment_method' => 'PhonePe',
    ];

    /**
     * Data casting (Amount ko hamesha decimal/float mein rakhne ke liye)
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    /**
     * Relationship: Order kis user ka hai
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}