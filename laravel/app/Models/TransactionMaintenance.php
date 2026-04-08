<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionMaintenance extends Model
{
    use HasFactory;
    protected $table = 'transaksi_pemeliharaan';
    protected $primaryKey = 'ID';
    const CREATED_AT = 'TanggalMulai';
    const UPDATED_AT = 'TanggalSelesai';

    /**
     * Get the transactionCompalaint that owns the TransactionMaintenance.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function transactionCompalaint(): BelongsTo
    {
        return $this->belongsTo(TransactionComplaint::class, 'IdKeluhan', 'ID');
    }

    /**
     * Get the inventory that owns the TransactionMaintenance.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    }
}
