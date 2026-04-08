<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpecVehicle extends Model
{
    use HasFactory;
    protected $table = 'spek_kendaraan';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get all of the inventories for the SpecVehicle.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'ID', 'IdSpekKendaraan');
    }

    /**
     * Get all of the procurements for the SpecVehicle.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'ID', 'IdSpekKendaraan');
    }
}
