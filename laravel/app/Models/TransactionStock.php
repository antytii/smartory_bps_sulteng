<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransactionStock extends Model
{
    use HasFactory;
    protected $table = 'transaksi_stock';
    protected $primaryKey = 'ID';
    protected $casts = ['CREATED_AT' => 'date:Y-m-d'];

    /**
     * Get the procurement that owns the TransactionStock
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class, 'IdPengadaan', 'ID');
    }

    /**
     * Get the function_ that owns the TransactionStock
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function function_(): BelongsTo
    {
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }

    /**
     * Get the employee that owns the TransactionStock
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'Penerima', 'NIP');
    }

    /**
     * Get the inventory that owns the TransactionStock
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    }
}
