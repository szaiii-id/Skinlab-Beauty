<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Casting agar tipe data konsisten (terutama Desimal/Uang)
    protected $casts = [
        'order_status' => OrderStatus::class,
        'total_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============ CONSTANTS (delegasi ke enum kanonis) ============
    const STATUS_PENDING = OrderStatus::Pending;

    const STATUS_PROCESSING = OrderStatus::Processing;

    const STATUS_SHIPPED = OrderStatus::Shipped;

    const STATUS_COMPLETED = OrderStatus::Completed;

    const STATUS_CANCELLED = OrderStatus::Cancelled;

    const PAYMENT_UNPAID = 'unpaid';

    const PAYMENT_PAID = 'paid';

    const PAYMENT_EXPIRED = 'expired';

    const PAYMENT_FAILED = 'failed';

    // ============ RELASI DATABASE ============

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shippingAddress()
    {
        // Menggunakan withTrashed() sangat penting!
        // Jika User menghapus alamatnya, histori order TIDAK BOLEH error.
        return $this->belongsTo(UserAddress::class, 'shipping_address_id')->withTrashed();
    }

    public function cancellation()
    {
        return $this->hasOne(OrderCancellation::class);
    }

    public function returns()
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function returnRequest()
    {
        return $this->hasOne(OrderReturn::class);
    }

    // Relasi ke Review
    public function reviews()
    {
        return $this->hasMany(Review::class, 'order_id');
    }

    // ============ SCOPES ============

    public function scopeFilter($query, array $filters)
    {
        // Filter by Search (Order ID / Nama User)
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($qUser) use ($search) {
                        $qUser->where('name', 'like', '%'.$search.'%');
                    });
            });
        });

        // Filter by Status
        $query->when($filters['status'] ?? null, function ($query, $status) {
            if ($status !== 'all') {
                $query->where('order_status', $status);
            }
        });

        // Filter by Date
        $query->when($filters['date'] ?? null, function ($query, $date) {
            $query->whereDate('created_at', $date);
        });
    }
}
