<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;
    protected $table = 'supplier';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get all of the procurements for the Supplier.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'ID', 'IdSupplier');
    }
}
