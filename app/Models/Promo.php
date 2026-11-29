<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
        'type',
        'discount_value',
        'min_spend',
        'max_discount',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'discount_value' => 'integer',
        'min_spend' => 'integer',
        'max_discount' => 'integer',
    ];

    /**
     * Hitung besaran diskon berdasarkan nominal subtotal pesanan.
     */
    public function calculateDiscount(int $subtotal): int
    {
        if (!$this->is_active || $subtotal < $this->min_spend) {
            return 0;
        }

        if ($this->type === 'percentage') {
            $discount = (int) round(($this->discount_value / 100) * $subtotal);
            if ($this->max_discount !== null && $this->max_discount > 0 && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
            return $discount;
        }

        // Tipe 'fixed' (nominal tetap)
        return min($this->discount_value, $subtotal);
    }
}
