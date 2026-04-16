<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionNeed extends Model
{
    use HasFactory;
    protected $table = 'transaksi_kebutuhan';
    
    // PERBAIKAN: Beri tahu Laravel kalau ID ini Auto-Increment dan Angka
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = null;

    /**
     * Get the categories that owns the TransactionNeed.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categories(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'KodeKategori', 'KodeKategori');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'NIP', 'NIP');
    }

    public function function_(): BelongsTo
    {
        // PERBAIKAN: Menambahkan kembali ::class yang sempat tertinggal
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'KodeSubKategori', 'KodeSubKategori');
    }
}