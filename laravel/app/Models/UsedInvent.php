<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsedInvent extends Model
{
    use HasFactory;
    protected $table = 'used_invent';
    protected $primaryKey = 'KodeSubKategori';
    public $timestamps = false;
}
