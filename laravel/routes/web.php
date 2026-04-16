<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\SmartInventoryController;
use App\Http\Controllers\TransactionNeedController;
use App\Http\Controllers\TransactionTransferController;
use App\Http\Controllers\TransactionComplaintController;
use App\Http\Controllers\TransactionMaintenanceController;
use App\Models\Procurement;
use App\Models\TransactionTransfer;
use App\Http\Controllers\ManagementAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', function () { return redirect()->route('user.login'); });

Route::prefix('')->name('user.')->group(function () {
    Route::middleware(['guest', 'PreventBackHistory'])->group(function () {
        Route::get('/login', [LoginController::class, 'index'])->name('login');
        Route::post('/login', [LoginController::class, 'login']);
    });

    Route::middleware(['auth', 'PreventBackHistory'])->group(function () {
        Route::get('/home', [SmartInventoryController::class, 'dashboard'])->name('home');
        Route::post('/logout', [LoginController::class, 'logout']);
        Route::resource('/inventory', InventoryController::class);
        Route::get('/inventory-detail/{KodeBarang}', [InventoryController::class, 'detail']);
        
        // ---> INI ROUTE BARU UNTUK KARTU KENDALI <---
        Route::get('/inventory/{KodeBarang}/kartu-kendali', [InventoryController::class, 'kartuKendali']);
        
        Route::get('/inventory-tambah/{id}', [InventoryController::class, 'tambah']);
        Route::get('/inventory-stock/{KodeBarang}', [InventoryController::class, 'manageStock']);
        Route::post('/inventory-stock-update', [InventoryController::class, 'updateStock']);
        Route::resource('/pengadaan', ProcurementController::class);
        Route::get('/pengadaan-tambah', [ProcurementController::class, 'tambah']);
        Route::post('/pengadaan-filepond/{id}', [ProcurementController::class, 'filepond']);
        Route::put('/pengadaan-surat/{id}', [ProcurementController::class, 'suratTtd']);
        Route::resource('/keluhan', TransactionComplaintController::class);
        Route::get('/keluhan-pemeliharaan/{id}', [TransactionComplaintController::class, 'Status']);
        Route::resource('/pemeliharaan', TransactionMaintenanceController::class);
        Route::resource('/kebutuhan', TransactionNeedController::class);
        // Route::get('/kebutuhan', [TransactionNeedController::class, 'index']);
        // Route::get('/kebutuhan-detail/{ID}', [TransactionNeedController::class, 'show']);
        Route::resource('/history', TransactionTransferController::class);
        Route::post('/history-filepond/{id}', [TransactionTransferController::class, 'filepond']);
        Route::put('/history-surat/{id}', [TransactionTransferController::class, 'suratTtd']);
        // Route::get('/pegawai', [EmployeeController::class, 'index_1']);
        // Route::get('/pegawai/{nip}', [EmployeeController::class, 'show_1']);
        // Route::get('/pegawai/{nip}/edit', [EmployeeController::class, 'edit_1']);
        // Route::put('/pegawai-update/{nip}', [EmployeeController::class, 'update_1']);
        Route::resource('/kategori', CategoryController::class);
        Route::resource('/pegawai', EmployeeController::class);
        
        Route::get('/management-admin', [ManagementAdminController::class, 'index']);
        Route::put('/management-admin/{nip}/revoke', [ManagementAdminController::class, 'revoke']);
        Route::get('/management-admin/list/{fungsi}', [ManagementAdminController::class, 'listAdmin']);

        Route::get('/management-admin/create', [ManagementAdminController::class, 'create']);
        Route::get('/management-admin/search/{nip}', [ManagementAdminController::class, 'searchNip']);
        Route::post('/management-admin/store', [ManagementAdminController::class, 'store']);
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest:admin', 'PreventBackHistory'])->group(function () {
        Route::get('/login', [AdminController::class, 'index'])->name('login');
        Route::post('/login', [AdminController::class, 'login']);
    });

    Route::middleware(['auth:admin', 'PreventBackHistory'])->group(function () {
        // Route::get('/home', [SmartInventoryController::class, 'dashboard_2'])->name('home');
        // Route::post('/logout', [AdminController::class, 'logout']);
        // Route::resource('/inventory', InventoryController::class);
        // Route::get('/inventory', [InventoryController::class, 'index_1']);
        // Route::get('/inventory-detail/{KodeBarang}', [InventoryController::class, 'detail_1']);
        // Route::get('/inventory-tambah/{id}', [InventoryController::class, 'tambah']);
        // Route::get('/inventory-tambah/autofill/device', [InventoryController::class, 'device_fill']);
        // Route::get('/inventory-tambah/autofill/furnitur', [InventoryController::class, 'furnitur_fill']);
        // Route::get('/inventory-tambah/autofill/vehicle', [InventoryController::class, 'vehicle_fill']);
        // Route::get('/inventory-stock/{KodeBarang}', [InventoryController::class, 'manageStock']);
        // Route::post('/inventory-stock-update', [InventoryController::class, 'updateStock']);
        // Route::resource('/pengadaan', ProcurementController::class);
        // Route::get('/pengadaan-detail', [ProcurementController::class, 'show1']);
        // Route::get('/pengadaan', [ProcurementController::class, 'index']);
        // Route::get('/pengadaan-tambah', [ProcurementController::class, 'tambah']);
        // Route::get('/pengadaan-tambah/konfirmasi', [ProcurementController::class, 'surat']);
        // Route::get('/pengadaan/get/subkategori/{id}', [ProcurementController::class, 'getsubkategori']);
        // Route::get('/pengadaan/edit-tambah/{id}', [ProcurementController::class, 'edittambah']);
        // Route::get('/pengadaan/edittambah/store', [ProcurementController::class, 'edittambahstore']);
        // Route::post('/pengadaan-filepond/{id}', [ProcurementController::class, 'filepond']);
        // Route::put('/pengadaan-surat/{id}', [ProcurementController::class, 'suratTtd']);
        // Route::resource('/keluhan', TransactionComplaintController::class);
        // Route::get('/keluhan', [TransactionComplaintController::class, 'index_1']);
        // Route::get('/keluhan-tambah', [TransactionComplaintController::class, 'create_1']);
        // Route::post('/keluhan-store', [TransactionComplaintController::class, 'store_1']);
        // Route::put('/keluhan-update/{id}', [TransactionComplaintController::class, 'update_1']);
        // Route::get('/keluhan-edit/{id}', [TransactionComplaintController::class, 'edit_1']);
        // Route::delete('/keluhan-delete/{id}', [TransactionComplaintController::class, 'destroy_1']);
        // Route::get('/keluhan-pemeliharaan/{id}', [TransactionComplaintController::class, 'Status']);
        // Route::get('/keluhan/updateStatus', [TransactionComplaintController::class, 'UpdateStatus']);
        // Route::get('/kebutuhan', [TransactionNeedController::class, 'index_1']);
        // Route::delete('/kebutuhan-delete/{id}', [TransactionNeedController::class, 'destroy_1']);
        // Route::get('/kebutuhan-edit/{id}', [TransactionNeedController::class, 'edit_1']);
        // Route::put('/kebutuhan-update/{id}', [TransactionNeedController::class, 'update_1']);
        // Route::get('/kebutuhan-tambah', [TransactionNeedController::class, 'create_1']);
        // Route::get('/kebutuhan-detail/{ID}', [TransactionNeedController::class, 'show_1']);
        // Route::post('/kebutuhan-store', [TransactionNeedController::class, 'store_1']);
        // Route::resource('/pemeliharaan', TransactionMaintenanceController::class);
        // Route::get('/pemeliharaan', [TransactionMaintenanceController::class, 'index']);
        // Route::resource('/history', TransactionTransferController::class);
        // Route::post('/history-filepond/{id}', [TransactionTransferController::class, 'filepond']);
        // Route::put('/history-surat/{id}', [TransactionTransferController::class, 'suratTtd']);
        Route::resource('/pegawai', EmployeeController::class);
        Route::resource('/kategori', CategoryController::class);
    });
});

Route::get('/pengadaan/get/subkategori/{id}', [ProcurementController::class, 'getsubkategori']);
Route::get('/pengadaan/get/namabarang/{id}', [ProcurementController::class, 'getbarang']);
Route::get('/pengadaan/get/spec/{id}', [ProcurementController::class, 'getspec']);
Route::get('/inventory/get/employee/{id}/{id1}', [InventoryController::class, 'getemployee']);
Route::get('/inventory/get/penerima/{id}', [InventoryController::class, 'getPenerima']);
// Route::get('/inventory-detail/{KodeBarang}', [InventoryController::class, 'qrcode']);
Route::resource('/surat', SuratController::class);
Route::get('surat-pdf', [SuratController::class, 'pdf']);
Route::get('pemeliharaan/list/{id}/{id1}', [TransactionMaintenanceController::class, 'list']);
Route::get('keluhan/list/{id}/{id1}', [TransactionComplaintController::class, 'list']);

// ---> INI ROUTE BARU UNTUK FILTER KELUHAN SISI USER <---
Route::get('keluhan/list-user/{bulan}/{tahun}', [TransactionComplaintController::class, 'listUser']);

Route::post('/checkusername', [EmployeeController::class, 'checkusername']);
Route::post('/checknim', [EmployeeController::class, 'checknim']);
Route::post('/checkchief', [EmployeeController::class, 'checkchief']);
Route::get('/confirmPegawai/{id}', [EmployeeController::class, 'confirmPegawai']);
Route::get('/confirmKepala/{id}', [EmployeeController::class, 'confirmKepala']);
Route::get('/confirmUsername/{id}', [EmployeeController::class, 'confirmUsername']);
Route::post('/save-sticker', [InventoryController::class, 'saveSticker']);

Route::get('/page-error-400', 'App\Http\Controllers\SmartInventoryController@page_error_400');
Route::get('/page-error-403', 'App\Http\Controllers\SmartInventoryController@page_error_403');
Route::get('/page-error-404', 'App\Http\Controllers\SmartInventoryController@page_error_404');
Route::get('/page-error-500', 'App\Http\Controllers\SmartInventoryController@page_error_500');
Route::get('/page-error-503', 'App\Http\Controllers\SmartInventoryController@page_error_503');
Route::get('/page-forgot-password', 'App\Http\Controllers\SmartInventoryController@page_forgot_password');
Route::get('/page-lock-screen', 'App\Http\Controllers\SmartInventoryController@page_lock_screen');

Route::get('/page-register', 'App\Http\Controllers\SmartInventoryController@page_register');