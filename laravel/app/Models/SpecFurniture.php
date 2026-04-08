<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SpecFurniture extends Model
{
    use HasFactory;
    protected $table = 'spek_furniture';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get the inventories that owns the SpecFurniture.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'ID', 'IdSpekFurniture');
    }

    /**
     * Get all of the procurements for the SpecFurniture.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'ID', 'IdSpekFurniture');
    }
}
