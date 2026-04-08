<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Specification extends Model
{
    use HasFactory;
    protected $table = 'spesifikasi';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get the procurement that owns the Specification
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class, 'IdPengadaan', 'ID');
    }
}
