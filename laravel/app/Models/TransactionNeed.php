<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionNeed extends Model
{
    use HasFactory;
    protected $table = 'transaksi_kebutuhan';
    protected $primaryKey = 'ID';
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
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'KodeSubKategori', 'KodeSubKategori');
    }

    // public function inventory(): BelongsTo
    // {
    //     return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    // }
}
