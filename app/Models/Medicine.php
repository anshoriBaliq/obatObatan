<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'jenis',
        'detail_obat',
        'satuan',
        'stok',
        'harga_beli',
        'harga_jual',
        'supplier_id',
        'status',
    ];

    protected $casts = [
        'stok' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
    ];

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    /**
     * Get purchase details with available stock ordered by FEFO (First Expired First Out)
     * Batch dengan tanggal kadaluarsa terdekat akan diambil terlebih dahulu
     */
    public function batchesFEFO()
    {
        return $this->hasMany(PurchaseDetail::class)
            ->where('stok_tersisa', '>', 0)
            ->orderBy('tgl_kadaluarsa', 'asc')
            ->orderBy('created_at', 'asc');
    }

    /**
     * Get batch terdekat yang akan expired (FEFO)
     */
    public function getNextExpiringBatch()
    {
        return $this->batchesFEFO()->first();
    }

    /**
     * Get semua batch yang masih ada stoknya
     */
    public function getAvailableBatches()
    {
        return $this->batchesFEFO()->get();
    }

    /**
     * Get batch yang akan expired dalam X hari
     */
    public function getBatchesExpiringSoon($days = 30)
    {
        return $this->hasMany(PurchaseDetail::class)
            ->where('stok_tersisa', '>', 0)
            ->whereNotNull('tgl_kadaluarsa')
            ->whereDate('tgl_kadaluarsa', '<=', now()->addDays($days))
            ->orderBy('tgl_kadaluarsa', 'asc')
            ->get();
    }

    /**
     * Ambil stok berdasarkan FEFO untuk penjualan
     * Mengembalikan array batch yang perlu dikurangi
     */
    public function allocateStockFEFO($quantity)
    {
        $batches = $this->batchesFEFO()->get();
        $allocated = [];
        $remaining = $quantity;

        foreach ($batches as $batch) {
            if ($remaining <= 0) break;

            $takeFromBatch = min($batch->stok_tersisa, $remaining);

            $allocated[] = [
                'batch_id' => $batch->id,
                'batch_number' => $batch->batch_number,
                'quantity' => $takeFromBatch,
                'expiry_date' => $batch->tgl_kadaluarsa,
                'harga_beli' => $batch->harga_beli_per_satuan,
            ];

            $remaining -= $takeFromBatch;
        }

        if ($remaining > 0) {
            throw new \Exception("Stok tidak mencukupi. Kurang: {$remaining}");
        }

        return $allocated;
    }

    /**
     * Get all suppliers yang pernah supply obat ini dari purchase history
     * Dengan detail total pembelian, transaksi terakhir, dll
     */
    public function getSuppliersFromPurchases()
    {
        return \DB::table('purchase_details')
            ->join('purchases', 'purchase_details.purchase_id', '=', 'purchases.id')
            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
            ->where('purchase_details.medicine_id', $this->id)
            ->select(
                'suppliers.id',
                'suppliers.kode_supplier',
                'suppliers.nama_supplier',
                'suppliers.alamat',
                'suppliers.no_telp',
                \DB::raw('COUNT(DISTINCT purchases.id) as total_transaksi'),
                \DB::raw('SUM(purchase_details.jumlah) as total_quantity'),
                \DB::raw('MAX(purchases.tgl_nota) as last_purchase_date'),
                \DB::raw('AVG(purchase_details.harga_beli_per_satuan) as avg_price')
            )
            ->groupBy('suppliers.id', 'suppliers.kode_supplier', 'suppliers.nama_supplier', 'suppliers.alamat', 'suppliers.no_telp')
            ->orderBy('last_purchase_date', 'desc')
            ->get();
    }
}
