<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpecDevice extends Model
{
    use HasFactory;
    protected $table = 'spek_device';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get all of the inventories for the SpecDevice.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'ID', 'IdSpekDevice');
    }

    /**
     * Get all of the procurements for the SpecDevice.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'ID', 'IdSpekDevice');
    }
}
