<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionTransfer extends Model
{
    use HasFactory;
    protected $table = 'transaksi_pemindahan';
    
    // PERBAIKAN: Beri tahu Laravel kalau ID ini Auto-Increment dan Angka
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = null;

    /**
     * Get the employee that owns the TransactionTransfer.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'PemilikSebelumnya', 'NIP');
    }

    /**
     * Get the employee that owns the TransactionTransfer.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee1(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'PemilikBaru', 'NIP');
    }

    /**
     * Get the inventory that owns the TransactionTransfer.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    }
}