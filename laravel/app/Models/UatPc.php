<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UatPc extends Model
{
    use HasFactory;
    protected $table = 'uat_pc';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * Get the procurement that owns the UatPc.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class, 'IdPengadaan', 'ID');
    }
}
