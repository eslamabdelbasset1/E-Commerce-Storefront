<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'total_price', 'status', 'shipping_address', 'shipping_phone'];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Status management methods
    public function markAsPending()
    {
        $this->update(['status' => OrderStatus::PENDING->value]);
        return $this;
    }

    public function markAsProcessing()
    {
        $this->update(['status' => OrderStatus::PROCESSING->value]);
        return $this;
    }

    public function markAsShipped()
    {
        $this->update(['status' => OrderStatus::SHIPPED->value]);
        return $this;
    }

    public function markAsDelivered()
    {
        $this->update(['status' => OrderStatus::DELIVERED->value]);
        return $this;
    }

    public function markAsCompleted()
    {
        $this->update(['status' => OrderStatus::COMPLETED->value]);
        return $this;
    }

    public function markAsCancelled()
    {
        $this->update(['status' => OrderStatus::CANCELLED->value]);
        return $this;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, [OrderStatus::PENDING->value, OrderStatus::PROCESSING->value]);
    }

    public function canUpdateStatus($newStatus)
    {
        $statusFlow = [
            OrderStatus::PENDING->value => [OrderStatus::PROCESSING->value, OrderStatus::CANCELLED->value],
            OrderStatus::PROCESSING->value => [OrderStatus::SHIPPED->value,  OrderStatus::CANCELLED->value],
            OrderStatus::SHIPPED->value => [OrderStatus::DELIVERED->value],
            OrderStatus::DELIVERED->value => [OrderStatus::COMPLETED->value],
            OrderStatus::COMPLETED->value => [],
            OrderStatus::CANCELLED->value => [],
        ];

        return in_array($newStatus, $statusFlow[$this->status] ?? []);
    }
}
