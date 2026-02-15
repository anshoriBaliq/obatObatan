<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'medicine_id',
        'batch_number',
        'jumlah',
        'stok_tersisa',
        'harga_beli_per_satuan',
        'total_harga',
        'tgl_kadaluarsa',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'stok_tersisa' => 'integer',
        'harga_beli_per_satuan' => 'decimal:2',
        'total_harga' => 'decimal:2',
        'tgl_kadaluarsa' => 'date',
    ];

    // Relationships
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
