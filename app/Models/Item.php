<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_id',
        'type',
        'name',
        'sku',
        'description',
        'sale_price',
        'ebay_price',
        'amazon_price',
        'purchase_price',
        'quantity',
        'category_id',
        'tax_id',
        'picture',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'sale_price' => 'decimal:4',
        'ebay_price' => 'decimal:4',
        'amazon_price' => 'decimal:4',
        'purchase_price' => 'decimal:4',
        'quantity' => 'integer',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class);
    }

    // Scope for products
    public function scopeProducts($query)
    {
        return $query->where('type', 'product');
    }

    // Scope for services
    public function scopeServices($query)
    {
        return $query->where('type', 'service');
    }

    // Get price based on customer group
    public function getPriceForGroup($customerGroupCode)
    {
        switch ($customerGroupCode) {
            case 'ebay':
                return $this->ebay_price;
            case 'amazon':
                return $this->amazon_price;
            default:
                return $this->sale_price;
        }
    }
}
