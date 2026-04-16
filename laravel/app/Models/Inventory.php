<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;
    protected $table = 'master_barang';
    
    // PERBAIKAN: Beri tahu Laravel kalau KodeBarang ini Auto-Increment dan Angka
    protected $primaryKey = 'KodeBarang';
    public $incrementing = true;
    protected $keyType = 'int';
    
    public $timestamps = false;

    // Menambahkan NoBMN agar bisa diisi secara massal
    protected $fillable = ['IdSpekDevice', 'IdSpekFurniture', 'IdSpekKendaraan', 'NoBMN'];
    
    protected $nullable = ['IdSpekDevice', 'IdSpekFurniture', 'IdSpekKendaraan'];
    protected $casts = ['TanggalRusak' => 'date:Y-m-d'];

    /**
     * Get the room that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'KodeRuangan', 'KodeRuangan');
    }

    /**
     * Get the category that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'KodeKategori', 'KodeKategori');
    }

    /**
     * Get the subcategory that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'KodeSubKategori', 'KodeSubKategori');
    }

    /**
     * Get the employee that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'PemilikSekarang', 'NIP');
    }

    /**
     * Get the procurement that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class, 'IdPengadaan', 'ID');
    }

    /**
     * Get all of the procurements for the Inventory
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'KodeBarang', 'KodeBarang');
    }

    /**
     * Get the specDevice that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specDevice(): BelongsTo
    {
        return $this->belongsTo(SpecDevice::class, 'IdSpekDevice', 'ID');
    }

    /**
     * Get the specFurniture that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specFurniture(): BelongsTo
    {
        return $this->belongsTo(SpecFurniture::class, 'IdSpekFurniture', 'ID');
    }

    /**
     * Get the specVehivle that owns the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specVehivle(): BelongsTo
    {
        return $this->belongsTo(SpecVehicle::class, 'IdSpekKendaraan', 'ID');
    }

    /**
     * Get all of the transactionComplaints for the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionComplaints(): HasMany
    {
        return $this->hasMany(TransactionComplaint::class, 'KodeBarang', 'KodeBarang');
    }

    /**
     * Get all of the transactionTransfers for the inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionTransfers(): HasMany
    {
        return $this->hasMany(TransactionTransfer::class, 'KodeBarang', 'KodeBarang');
    }

    /**
     * Get all of the transactionMaintanances for the Inventory.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactionMaintanances(): HasMany
    {
        return $this->hasMany(TransactionMaintenance::class, 'KodeBarang', 'KodeBarang');
    }
}