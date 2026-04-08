<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $table = 'master_pegawai';
    protected $primaryKey = 'NIP';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'Username',
        'email',
        'password',
        'role',
        'JabatanFungsional', // <-- INI TAMBAHANNYA
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the function_ that owns the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function function_(): BelongsTo
    {
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }

    /**
     * Get the position that owns the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'KodeJabatan', 'KodeJabatan');
    }

    /**
     * Get all of the inventories for the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'NIP', 'PemilikSekarang');
    }

    /**
     * Get all of the transactionTransfers for the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionTransfers(): HasMany
    {
        return $this->hasMany(TransactionTransfer::class, 'NIP', 'PemilikSebelumnya');
    }

    /**
     * Get all of the transactionComplaints for the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionComplaints(): HasMany
    {
        return $this->hasMany(TransactionComplaint::class, 'NIP', 'NIP');
    }

    public function transactionNeeds(): HasMany
    {
        return $this->hasMany(TransactionNeed::class, 'NIP', 'NIP');
    }

    /**
     * Get all of the admins for the Employee.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class, 'NIP', 'NIP');
    }

    /**
     * Get the office that owns the Employee
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'KodeWilayah', 'KodeWilayah');
    }
}