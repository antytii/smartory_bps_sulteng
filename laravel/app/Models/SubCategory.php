<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubCategory extends Model
{
    use HasFactory;
    protected $table = 'subkategori_barang';
    protected $primaryKey = 'KodeSubKategori';
    // protected $fillable = ['SubKategori'];
    public $timestamps = false;

    /**
     * Get all of the inventories for the SubCategory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'KodeSubKategori', 'KodeSubKategori');
    }

    /**
     * Get all of the procurements for the SubCategory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'KodeSubKategori', 'KodeSubKategori');
    }

    public function transactionNeeds(): HasMany
    {
        return $this->hasMany(TransactionNeed::class, 'KodeSubKategori', 'KodeSubKategori');
    }
}
