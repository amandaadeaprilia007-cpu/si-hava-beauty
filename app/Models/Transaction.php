<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'transaction_type',
        'shipping_cost',
        'address_id',
        'total_price',
        'tax',
        'discount',
        'final_price',
        'payment_method',
        'payment_proof',
        'payment_at',
        'status'
    ];

    protected $casts = [
        'payment_at' => 'datetime',
        'shipping_cost' => 'decimal:2',
        'final_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }
}

