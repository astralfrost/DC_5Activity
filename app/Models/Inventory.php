<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;
    
    protected $fillable = ['product_id', 'quantity', 'minimum_stock', 'maximum_stock', 'location'];
    
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}