<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'invoice_number',
        'customer_name',
        'sale_date',
        'payment_method',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }
}
