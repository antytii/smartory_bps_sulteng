<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;
    protected $table = 'master_ruangan';
    protected $primaryKey = 'KodeRuangan';
    public $timestamps = false;

    /**
     * Get all of the inventories for the Room.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'KodeRuangan', 'KodeRuangan');
    }

    /**
     * Get the function_ that owns the Room
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function function_(): BelongsTo
    {
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }
}
