<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;
    protected $table = 'kategori_barang';
    protected $primaryKey = 'KodeKategori';
    public $timestamps = false;

    /**
     * Get all of the Inventories for the category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function Inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'KodeKategori', 'KodeKategori');
    }

    /**
     * Get all of the transactionNeeds for the category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionNeeds(): HasMany
    {
        return $this->hasMany(TransactionNeed::class, 'KodeKategori', 'KodeKategori');
    }
}
