<?php

namespace App\Models;

use App\Models\Office;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Procurement extends Model
{
    use HasFactory;
    protected $table = 'pengadaan';
    
    // PERBAIKAN: Beri tahu Laravel kalau ID ini Auto-Increment dan Angka
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    
    public $timestamps = false;
    protected $fillable = ['IdSupplier'];
    protected $casts = ['TanggalPengadaan' => 'date:Y-m-d'];

    /**
     * Get the supplier that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'IdSupplier', 'ID');
    }

    /**
     * Get the category that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'KodeKategori', 'KodeKategori');
    }

    /**
     * Get the subCategory that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class, 'KodeSubKategori', 'KodeSubKategori');
    }

    /**
     * Get all of the inventories for the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class, 'ID', 'IdPengadaan');
    }

    /**
     * Get the inventory that owns the Procurement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'KodeBarang', 'KodeBarang');
    }

    /**
     * Get all of the uatPcs for the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function uatPcs(): HasMany
    {
        return $this->hasMany(UatPc::class, 'ID', 'idPengadaan');
    }

    /**
     * Get all of the uatPrinters for the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function uatPrinters(): HasMany
    {
        return $this->hasMany(UatPrinter::class, 'ID', 'idPengadaan');
    }

    /**
     * Get the specDevice that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specDevice(): BelongsTo
    {
        return $this->belongsTo(SpecDevice::class, 'IdSpekDevice', 'ID');
    }

    /**
     * Get the specfurniture that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specfurniture(): BelongsTo
    {
        return $this->belongsTo(SpecFurniture::class, 'IdSpekFurniture', 'ID');
    }

    /**
     * Get the specVehicle that owns the Procurement.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function specVehicle(): BelongsTo
    {
        return $this->belongsTo(SpecVehicle::class, 'IdSpekKendaraan', 'ID');
    }

    /**
     * Get the function_ that owns the Procurement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function function_(): BelongsTo
    {
        return $this->belongsTo(Function_::class, 'KodeFungsi', 'KodeFungsi');
    }

    /**
     * Get the office that owns the Procurement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class, 'KodeWilayah', 'KodeWilayah');
    }

    /**
     * Get all of the specifications for the Procurement
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function specifications(): HasMany
    {
        return $this->hasMany(Specification::class, 'ID', 'IdPengadaan');
    }
}