<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    use HasFactory;

    protected $table = 'deliveries';
    protected $primaryKey = 'delivery_id';

    protected $fillable = [
        'order_id',
        'driver_name',
        'driver_phone',
        'vehicle_info',
        'delivery_status',
        'pickup_time',
        'delivery_time',
        'delivery_notes',
    ];

    protected $casts = [
        'pickup_time' => 'datetime',
        'delivery_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    // Scopes
    public function scopeAssigned($query)
    {
        return $query->where('delivery_status', 'assigned');
    }

    public function scopePickedUp($query)
    {
        return $query->where('delivery_status', 'picked_up');
    }

    public function scopeInTransit($query)
    {
        return $query->where('delivery_status', 'in_transit');
    }

    public function scopeDelivered($query)
    {
        return $query->where('delivery_status', 'delivered');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('delivery_status', ['assigned', 'picked_up', 'in_transit']);
    }

    public function scopeByDriver($query, string $driverPhone)
    {
        return $query->where('driver_phone', $driverPhone);
    }

    // Update delivery status with automatic timestamps
    public function updateDeliveryStatus(string $newStatus): bool
    {
        $this->delivery_status = $newStatus;

        switch ($newStatus) {
            case 'picked_up':
                $this->pickup_time = Carbon::now();
                break;
            case 'delivered':
                if (!$this->pickup_time) {
                    $this->pickup_time = Carbon::now()->subMinutes(10); // Estimate pickup time
                }
                $this->delivery_time = Carbon::now();
                break;
        }

        return $this->save();
    }

    // Get delivery duration in minutes
    public function getDeliveryDurationAttribute(): ?int
    {
        if (!$this->pickup_time || !$this->delivery_time) {
            return null;
        }

        return $this->pickup_time->diffInMinutes($this->delivery_time);
    }

    // Check if delivery is overdue based on estimated delivery time
    public function isOverdue(): bool
    {
        if (!$this->order->estimated_delivery_time) {
            return false;
        }

        return $this->delivery_status !== 'delivered' &&
            Carbon::now()->isAfter($this->order->estimated_delivery_time);
    }
}
