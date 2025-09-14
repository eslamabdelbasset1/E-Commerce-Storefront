<?php

namespace App\Models;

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
        $this->update(['status' => 'pending']);
        return $this;
    }

    public function markAsProcessing()
    {
        $this->update(['status' => 'processing']);
        return $this;
    }

    public function markAsShipped()
    {
        $this->update(['status' => 'shipped']);
        return $this;
    }

    public function markAsDelivered()
    {
        $this->update(['status' => 'delivered']);
        return $this;
    }

    public function markAsCompleted()
    {
        $this->update(['status' => 'completed']);
        return $this;
    }

    public function markAsCancelled()
    {
        $this->update(['status' => 'cancelled']);
        return $this;
    }

    public function canBeCancelled()
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    public function canUpdateStatus($newStatus)
    {
        $statusFlow = [
            'pending' => ['processing', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['delivered'],
            'delivered' => ['completed'],
            'completed' => [],
            'cancelled' => [],
        ];

        return in_array($newStatus, $statusFlow[$this->status] ?? []);
    }
}
