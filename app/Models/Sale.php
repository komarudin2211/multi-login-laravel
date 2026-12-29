<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category', 'product', 'quantity', 'price', 'sold_at'])]
class Sale extends Model
{
    protected function casts(): array
    {
        return [
            'sold_at' => 'date',
            'price' => 'decimal:2',
        ];
    }

    public function revenue(): float
    {
        return $this->quantity * (float) $this->price;
    }
}
