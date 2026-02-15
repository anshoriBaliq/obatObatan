<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_nota',
        'tgl_nota',
        'diskon',
        'total_bayar',
        'status',
        'rejection_reason',
        'customer_id',
        'user_id',
    ];

    protected $casts = [
        'tgl_nota' => 'date',
        'diskon' => 'decimal:2',
        'total_bayar' => 'decimal:2',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
