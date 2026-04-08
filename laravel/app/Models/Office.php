<?php

namespace App\Models;

use App\Models\Procurement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Office extends Model
{
    use HasFactory;
    protected $table = 'master_kantor';
    protected $primaryKey = 'KodeWilayah';
    public $timestamps = false;

    /**
     * Get all of the procurements for the Office
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'KodeWilayah', 'KodeWilayah');
    }

    /**
     * Get all of the employees for the Office
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'KodeWilayah', 'KodeWilayah');
    }
}
