<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory;
    protected $table = 'master_jabatan';
    protected $primaryKey = 'KodeJabatan';
    public $timestamps = false;

    /**
     * Get all of the Employees for the Position.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function Employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'KodeJabatan', 'KodeJabatan');
    }
}
