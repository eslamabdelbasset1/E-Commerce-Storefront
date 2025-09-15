<?php

namespace App\Enums;

enum OrderStatus: string
{
    case CART = 'cart';
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public static function values(): array
    {
      return array_column(self::cases(), 'value');
    }
}
