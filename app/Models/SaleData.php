<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleData extends Model
{
    use HasFactory;

    protected $table = 'sales_data';

    protected $fillable = [
        'product',
        'category',
        'amount',
        'quantity',
        'date',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];
}
