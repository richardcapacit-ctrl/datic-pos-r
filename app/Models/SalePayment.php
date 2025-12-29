<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'currency_code',
        'amount_original',
        'exchange_rate',
        'amount_pyg',
        'payment_method',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
