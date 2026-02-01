<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'sku', 'description', 'unit',
        'retail_price', 'wholesale_tiers', 
        'current_stock', 'reorder_level', 'track_stock',
        'cost_price', 'is_active'
    ];

    protected $casts = [
        'wholesale_tiers' => 'array',
        'track_stock' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = ['is_low_stock'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->where('track_stock', true)
                     ->whereColumn('current_stock', '<=', 'reorder_level');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('track_stock', true)
                     ->where('current_stock', '<=', 0);
    }

    public function getIsLowStockAttribute()
    {
        return $this->track_stock && $this->current_stock <= $this->reorder_level;
    }

    /**
     * Get the applicable price based on quantity.
     * Checks wholesale tiers first, falls back to retail price.
     */
    public function getPriceForQuantity($quantity)
    {
        $tiers = $this->wholesale_tiers ?? []; // Expecting array of ['min_qty' => x, 'price' => y]
        
        // Sort tiers by min_qty descending to find the highest matching tier
        usort($tiers, function ($a, $b) {
            return $b['min_qty'] <=> $a['min_qty'];
        });

        foreach ($tiers as $tier) {
            if ($quantity >= $tier['min_qty']) {
                return $tier['price'];
            }
        }

        return $this->retail_price;
    }
    
    public function getRecalculatedStock()
    {
         // Recalculate from stock movements if needed
         return $this->stockMovements()->selectRaw('SUM(CASE WHEN type="in" THEN quantity WHEN type="out" THEN -quantity ELSE quantity END) as distinct_quantity')->value('distinct_quantity');
    }
}
