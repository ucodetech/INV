<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sale_number', 'user_id', 'sale_type', 'customer_name', 'customer_phone',
        'subtotal', 'discount', 'tax', 'total',
        'payment_method', 'status', 'notes', 'sale_date'
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    // Polymorphic relation to get stock movements for this sale
    public function stockMovements()
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    
    public function scopeCredit($query)
    {
        return $query->where('status', 'credit');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('sale_date', today());
    }

    public function isCredit()
    {
        return $this->status === 'credit';
    }
}
