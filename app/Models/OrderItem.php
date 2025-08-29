<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';
    protected $primaryKey = 'order_item_id';
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'item_id',
        'item_name',
        'item_price',
        'quantity',
        'line_total',
        'special_instructions',
    ];

    protected $casts = [
        'item_price' => 'decimal:2',
        'quantity' => 'integer',
        'line_total' => 'decimal:2',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'item_id', 'item_id');
    }

    // Get formatted line total
    public function getFormattedLineTotalAttribute(): string
    {
        return '$' . number_format($this->line_total, 2);
    }

    // Get formatted item price
    public function getFormattedItemPriceAttribute(): string
    {
        return '$' . number_format($this->item_price, 2);
    }

    // Calculate line total before saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($orderItem) {
            $orderItem->line_total = $orderItem->item_price * $orderItem->quantity;
        });
    }
}
