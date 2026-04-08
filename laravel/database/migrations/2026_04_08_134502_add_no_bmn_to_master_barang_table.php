<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNoBmnToMasterBarangTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_barang', function (Blueprint $table) {
            // Menambahkan kolom NoBMN tipe string, boleh kosong (nullable)
            // Diletakkan setelah kolom SerialNumber
            $table->string('NoBMN')->nullable()->after('SerialNumber');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('master_barang', function (Blueprint $table) {
            // Menghapus kembali kolom NoBMN jika migration di-rollback
            $table->dropColumn('NoBMN');
        });
    }
}