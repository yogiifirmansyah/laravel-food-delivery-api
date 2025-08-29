<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'customer_id',
        'order_number',
        'status',
        'subtotal',
        'delivery_fee',
        'tax_amount',
        'total_amount',
        'delivery_address',
        'delivery_city',
        'delivery_postal_code',
        'special_instructions',
        'estimated_delivery_time',
        'actual_delivery_time',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'estimated_delivery_time' => 'datetime',
        'actual_delivery_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class, 'order_id', 'order_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePreparing($query)
    {
        return $query->where('status', 'preparing');
    }

    public function scopeOnDelivery($query)
    {
        return $query->where('status', 'on_delivery');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'preparing', 'on_delivery']);
    }

    // Generate unique order number
    public static function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        } while (self::where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    // Get formatted total amount
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total_amount, 2);
    }

    // Check if order is overdue
    public function isOverdue(): bool
    {
        if (!$this->estimated_delivery_time) {
            return false;
        }

        return $this->status !== 'delivered' &&
            $this->status !== 'cancelled' &&
            Carbon::now()->isAfter($this->estimated_delivery_time);
    }

    // Get order age in minutes
    public function getAgeInMinutes(): int
    {
        return $this->created_at->diffInMinutes(Carbon::now());
    }

    // Update order status with validation
    public function updateStatus(string $newStatus): bool
    {
        $validTransitions = [
            'pending' => ['preparing', 'cancelled'],
            'preparing' => ['on_delivery', 'cancelled'],
            'on_delivery' => ['delivered', 'cancelled'],
            'delivered' => [],
            'cancelled' => []
        ];

        if (!in_array($newStatus, $validTransitions[$this->status] ?? [])) {
            return false;
        }

        $this->status = $newStatus;

        // Set actual delivery time when delivered
        if ($newStatus === 'delivered') {
            $this->actual_delivery_time = Carbon::now();
        }

        return $this->save();
    }
}
