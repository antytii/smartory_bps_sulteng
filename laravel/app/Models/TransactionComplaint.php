<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionComplaint extends Model
{
    use HasFactory;
    protected $table = 'transaksi_keluhan';
    
    // PERBAIKAN: Beri tahu Laravel kalau ID ini Auto-Increment dan Angka
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdateAt';

    /**
     * Get the Inventory that owns the TransactionComplaint.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    }

    /**
     * Get the employee that owns the TransactionComplaint.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'NIP', 'NIP');
    }
}