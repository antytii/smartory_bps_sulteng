<?php

namespace App\Models;

use App\Models\Procurement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Function_ extends Model
{
    use HasFactory;
    protected $table = 'master_fungsi';
    protected $primaryKey = 'KodeFungsi';
    public $timestamps = false;

    /**
     * Get all of the employees for the Function_.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'KodeFungsi', 'KodeFungsi');
    }

    public function transactionNeeds(): HasMany
    {
        return $this->hasMany(TransactionNeed::class, 'KodeFungsi', 'KodeFungsi');
    }

    /**
     * Get all of the procurements for the Function_
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'KodeFungsi', 'KodeFungsi');
    }

    /**
     * Get all of the room for the Function_
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function room(): HasMany
    {
        return $this->hasMany(Room::class, 'KodeFungsi', 'KodeFungsi');
    }
}
