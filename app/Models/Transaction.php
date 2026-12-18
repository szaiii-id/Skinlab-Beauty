<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'gateway_ref',
        'amount',
        'payment_method',
        'status',
        'paid_at',
    ];

    /**
     * Get the order that owns the Transaction
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
