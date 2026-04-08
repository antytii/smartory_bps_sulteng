<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use App\Models\Room;
use App\Models\Office;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Function_;
use App\Models\Inventory;
use App\Models\SpecDevice;
use App\Models\Procurement;
use App\Models\SpecVehicle;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\SpecFurniture;
use App\Models\Specification;
use App\Models\TransactionComplaint;
use App\Models\TransactionMaintenance;
use App\Models\TransactionStock;
use App\Models\TransactionTransfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.inventory', [
                'page_title' => 'Inventory',
                'page_description' => 'Some description for the page',
                'inventories' => Inventory::all(),
                'action' => 'inventory',
            ]);
        } else {
            return view('user.inventory', [
                'page_title' => 'Inventory',
                'page_description' => 'Some description for the page',
                'inventories' => Inventory::where('PemilikSekarang', Auth::user()->NIP)->get(),
                'action' => 'inventory',
            ]);
        }
    }

    public function detail($KodeBarang)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.inventorydetail', [
                'page_title' => 'Inventory',
                'page_description' => 'Some description for the page',
                'inventory' => Inventory::findOrFail($KodeBarang),
                'specs' => Specification::all(),
                'owners' => TransactionTransfer::where('KodeBarang', $KodeBarang)->get()->reverse(),
                'mains' => TransactionMaintenance::where('KodeBarang', $KodeBarang)->get()->reverse(),
                'stocks' => TransactionStock::where('KodeBarang', $KodeBarang)->get()->reverse(),
                'action' => 'inventory_detail',
            ]);
        } else {
            return view('user.inventorydetail', [
                'page_title' => 'Inventory',
                'page_description' => 'Some description for the page',
                'inventory' => Inventory::findOrFail($KodeBarang),
                'specs' => Specification::all(),
                'owners' => TransactionTransfer::where('KodeBarang', $KodeBarang)->get()->reverse(),
                'mains' => TransactionMaintenance::where('KodeBarang', $KodeBarang)->get()->reverse(),
                'action' => 'inventory_detail',
            ]);
        }
    }

    public function tambah($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.inventorytambah', [
                'product' => Procurement::findOrFail($id),
                'page_title' => 'Tambah Inventory',
                'page_description' => 'Some description for the page',
                'action' => 'inventory_tambah',
                'categories' => Category::all(),
                'count_category' => Category::count(),
                'rooms' => Room::all(),
                'subcategories' => SubCategory::all(),
                'employees' => Employee::where('aktif', 1)->get(),
                // 'specdevices' => SpecDevice::all(),
                // 'specfurnitures' => SpecFurniture::all(),
                // 'specvehicles' => SpecVehicle::all(),
                'specs' => Specification::where('IdPengadaan', $id)->get(),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request;
        $invent = new Inventory;
        $procurement = Procurement::find($request->IdPengadaan);
        // $invent->IdSpekDevice = $procurement->IdSpekDevice;
        $invent->NamaBarang = $request->NamaBarang;
        $invent->Merk = $request->Merk;
        $invent->KodeRuangan = $request->KodeRuangan;
        $invent->KodeKategori = $request->KodeKategori;
        $invent->KodeSubKategori = $request->KodeSubKategori;
        $invent->Catatan = $request->Catatan;

        if ($request->Bergerak == '') {
            $invent->Bergerak = 0;
        } else {
            $invent->Bergerak = $request->Bergerak;
        }

        if ($request->StatusAktif == null) {
            $invent->StatusAktif = 0;
        } else {
            $invent->StatusAktif = $request->StatusAktif;
        }

        $invent->PemilikSekarang = $request->PemilikSekarang;
        $invent->Warna = $request->Warna;
        // $invent->StatusAktif = $request->StatusAktif;
        $invent->TanggalRusak = $request->TanggalRusak;
        $invent->Kualitas = $request->Kualitas;
        $invent->IdPengadaan = $request->IdPengadaan;
        $invent->SerialNumber = $request->SerialNumber;
        
        // --- TAMBAHAN NO BMN ---
        $invent->NoBMN = $request->NoBMN;

        $uat_tdksesuai = [];

        if ($request->KodeKategori == '1' || $request->KodeKategori == '3') {
            if (
                $request->panduan == 1 &&
                $request->garansi == 1 &&
                $request->kabel == 1
            ) {
                //sesuai
                $uat = 1;
            } else {
                //tidak sesuai
                $uat = 0;
                if ($request->panduan == 0) {
                    array_push($uat_tdksesuai, 'Buku panduan');
                }
                if ($request->garansi == 0) {
                    array_push($uat_tdksesuai, 'Buku garansi');
                }
                if ($request->kabel == 0) {
                    array_push($uat_tdksesuai, 'Kabel adapter');
                }
            }
        }

        if ($request->KodeKategori == '1' || $request->KodeKategori == '3') {
            $invent->uat = $uat;
            foreach ($uat_tdksesuai as $uts) {
                if ($invent->uat_tdksesuai == '') {
                    $invent->uat_tdksesuai = "$uts tidak ada";
                } else {
                    $invent->uat_tdksesuai = "$invent->uat_tdksesuai, $uts tidak ada";
                }
            }
        }
        $save = $invent->save();

        if ($request->file('Foto')) {
            $invent->Foto = $request->file('Foto')->storeAs('invent-images', $invent->KodeBarang . '-invent.jpg');
            $save = $invent->save();
        }

        if ($request->PemilikSekarang) {
            $transfer = new TransactionTransfer;
            $nomor = TransactionTransfer::where('Tahun', date('Y'))->count();
            $nomor = $nomor + 1;
            $html = view('admin.suratbast', [
                'action' => 'surat',
                'request' => $request,
                'nomor' => $nomor,
                'offices' => Office::all(),
                'chiefjkcckd
                kcjdlsj
                dsld
                kd' => Employee::where('KodeWilayah', $procurement->KodeWilayah)->get(),
                'owner' => Employee::find($request->PemilikSekarang),
                'proc' => $procurement,
                'invent' => $invent,
                'subcategories' => SubCategory::all(),
            ]);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);

            // (Optional) Setup the paper size and orientation
            $dompdf->setPaper('letter', 'potrait');

            // Render the HTML as PDF
            $dompdf->render();
            $output = $dompdf->output();
            Storage::put('public/surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf', $output);
            $transfer->SuratBast = 'surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf';
            $transfer->KodeBarang = $invent->KodeBarang;
            $transfer->PemilikBaru = $invent->PemilikSekarang;
            $transfer->Tahun = date('Y');
            $transfer->save();
        }

        $procurement->JumlahIn = $procurement->JumlahIn + 1;
        $procurement->save();

        if ($save) {
            return redirect('/inventory-detail/' . $invent->KodeBarang)->with('success', 'Inventory sudah ditambahkan!');
        } else {
            return redirect('/inventory')->with('fail', 'Inventory gagal ditambahkan!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show(Inventory $inventory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.inventoryedit', [
                // "product" => Procurement::findOrFail($id),
                'invent' => Inventory::find($id),
                'page_title' => 'Edit Inventory',
                'page_description' => 'Some description for the page',
                'action' => 'inventory_edit',
                'categories' => Category::all(),
                'count_category' => Category::count(),
                'rooms' => Room::all(),
                'subcategories' => SubCategory::all(),
                'employees' => Employee::all(),
                'specdevices' => SpecDevice::all(),
                'specfurnitures' => SpecFurniture::all(),
                'specvehicles' => SpecVehicle::all(),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $invent = Inventory::find($id);
        $invent->NamaBarang = $request->NamaBarang;
        $invent->Merk = $request->Merk;
        $invent->KodeRuangan = $request->KodeRuangan;
        $invent->KodeKategori = $request->KodeKategori;
        $invent->KodeSubKategori = $request->KodeSubKategori;
        $invent->Catatan = $request->Catatan;

        if ($request->Bergerak == '') {
            $invent->Bergerak = 0;
        } else {
            $invent->Bergerak = $request->Bergerak;
        }

        if ($request->StatusAktif == null) {
            $invent->StatusAktif = 0;
        } else {
            $invent->StatusAktif = $request->StatusAktif;
        }

        if ($request->file('Foto')) {
            if ($request->oldFoto) {
                Storage::delete($request->oldFoto);
            }
            $invent->Foto = $request->file('Foto')->storeAs('invent-images', $invent->KodeBarang . '-invent.jpg', 'public');
        } else {
            $invent->Foto = $request->oldFoto;
        }

        if ($invent->PemilikSekarang != $request->PemilikSekarang) {
            if ($invent->PemilikSekarang == '') {
                $transfer = new TransactionTransfer;
                $nomor = TransactionTransfer::where('Tahun', date('Y'))->count();
                $nomor = $nomor + 1;
                $html = view('admin.suratbast', [
                    'action' => 'surat',
                    'request' => $request,
                    'nomor' => $nomor,
                    'offices' => Office::all(),
                    'chief' => Employee::where('KodeWilayah', $invent->procurement->KodeWilayah)->get(),
                    'owner' => Employee::find($request->PemilikSekarang),
                    'proc' => Procurement::find($invent->IdPengadaan),
                    'invent' => $invent,
                    'subcategories' => SubCategory::all(),
                ]);

                $dompdf = new Dompdf();
                $dompdf->loadHtml($html);

                // (Optional) Setup the paper size and orientation
                $dompdf->setPaper('letter', 'potrait');

                // Render the HTML as PDF
                $dompdf->render();
                $output = $dompdf->output();
                Storage::put('public/surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf', $output);
                $transfer->SuratBast = 'surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf';
                $transfer->KodeBarang = $invent->KodeBarang;
                $transfer->PemilikSebelumnya = $invent->PemilikSekarang;
                $transfer->PemilikBaru = $request->PemilikSekarang;
                $transfer->NomorSurat = $nomor;
                $transfer->Tahun = date('Y');
                $transfer->save();
            } else {
                if ($request->PemilikSekarang != '') {
                    //balik
                    $transfer = new TransactionTransfer;
                    $nomor = TransactionTransfer::where('Tahun', date('Y'))->count();
                    $nomor = $nomor + 1;
                    $html = view('admin.suratbast-balik', [
                        'action' => 'surat',
                        'request' => $request,
                        'nomor' => $nomor,
                        'offices' => Office::all(),
                        'chief' => Employee::where('KodeWilayah', $invent->procurement->KodeWilayah)->get(),
                        'owner' => Employee::find($invent->PemilikSekarang),
                        'proc' => Procurement::find($invent->IdPengadaan),
                        'invent' => $invent,
                        'subcategories' => SubCategory::all(),
                    ]);

                    $dompdf = new Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('letter', 'potrait');
                    $dompdf->render();
                    $output = $dompdf->output();
                    Storage::put('public/surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf', $output);
                    $transfer->SuratBast = 'surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf';
                    $transfer->KodeBarang = $invent->KodeBarang;
                    $transfer->PemilikSebelumnya = $invent->PemilikSekarang;
                    $transfer->PemilikBaru = null;
                    $transfer->NomorSurat = $nomor;
                    $transfer->Tahun = date('Y');
                    $transfer->save();

                    //serah
                    $transfer = new TransactionTransfer;
                    $nomor = TransactionTransfer::where('Tahun', date('Y'))->count();
                    $nomor = $nomor + 1;
                    $html = view('admin.suratbast', [
                        'action' => 'surat',
                        'request' => $request,
                        'nomor' => $nomor,
                        'offices' => Office::all(),
                        'chief' => Employee::where('KodeWilayah', $invent->procurement->KodeWilayah)->get(),
                        'owner' => Employee::find($request->PemilikSekarang),
                        'proc' => Procurement::find($invent->IdPengadaan),
                        'invent' => $invent,
                        'subcategories' => SubCategory::all(),
                    ]);

                    $dompdf = new Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('letter', 'potrait');
                    $dompdf->render();
                    $output = $dompdf->output();
                    Storage::put('public/surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf', $output);
                    $transfer->SuratBast = 'surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf';
                    $transfer->KodeBarang = $invent->KodeBarang;
                    $transfer->PemilikSebelumnya = null;
                    $transfer->PemilikBaru = $request->PemilikSekarang;
                    $transfer->NomorSurat = $nomor;
                    $transfer->Tahun = date('Y');
                    $transfer->save();
                } else {
                    //balik
                    $transfer = new TransactionTransfer;
                    $nomor = TransactionTransfer::where('Tahun', date('Y'))->count();
                    $nomor = $nomor + 1;
                    $html = view('admin.suratbast-balik', [
                        'action' => 'surat',
                        'request' => $request,
                        'nomor' => $nomor,
                        'offices' => Office::all(),
                        'chief' => Employee::where('KodeWilayah', $invent->procurement->KodeWilayah)->get(),
                        'owner' => Employee::find($invent->PemilikSekarang),
                        'proc' => Procurement::find($invent->IdPengadaan),
                        'invent' => $invent,
                        'subcategories' => SubCategory::all(),
                    ]);

                    $dompdf = new Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->setPaper('letter', 'potrait');
                    $dompdf->render();
                    $output = $dompdf->output();
                    Storage::put('public/surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf', $output);
                    $transfer->SuratBast = 'surat-bast/' . $nomor . '-' . $invent->KodeBarang . '-' . date('Y') . '-BAST.pdf';
                    $transfer->KodeBarang = $invent->KodeBarang;
                    $transfer->PemilikSebelumnya = $invent->PemilikSekarang;
                    $transfer->PemilikBaru = $request->PemilikSekarang;
                    $transfer->NomorSurat = $nomor;
                    $transfer->Tahun = date('Y');
                    $transfer->save();
                }
            }
        }

        $invent->PemilikSekarang = $request->PemilikSekarang;
        $invent->Warna = $request->Warna;
        // $invent->StatusAktif = $request->StatusAktif;
        $dateBroken = strtotime($request->TanggalRusak);
        $invent->TanggalRusak = date('Y-m-d', $dateBroken);
        $invent->Kualitas = $request->Kualitas;
        $invent->IdPengadaan = $request->IdPengadaan;
        $invent->SerialNumber = $request->SerialNumber;
        
        // --- TAMBAHAN NO BMN ---
        $invent->NoBMN = $request->NoBMN;

        $save = $invent->save();

        if ($save) {
            return redirect('/inventory-detail/' . $invent->KodeBarang)->with('success', 'Inventory sudah diperbarui!');
        } else {
            return redirect('/inventory-detail/' . $invent->KodeBarang)->with('fail', 'Inventory gagal diperbarui!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $trans = TransactionTransfer::where('KodeBarang', $id)->get();
        foreach ($trans as $tr) {
            if ($tr->SuratBast != null) {
                Storage::delete($tr->SuratBast);
            }
            if ($tr->SuratBastTtd != null) {
                Storage::delete($tr->SuratBastTtd);
            }
            $tr->delete();
        }

        $main = TransactionMaintenance::where('KodeBarang', $id)->get();
        foreach ($main as $ma) {
            $ma->delete();
        }

        $complain = TransactionComplaint::where('KodeBarang', $id)->get();
        foreach ($complain as $co) {
            $co->delete();
        }

        $model = Inventory::find($id);
        $proc = Procurement::find($model->IdPengadaan);
        $proc->JumlahIn = $proc->JumlahIn - 1;
        $proc->save();

        if ($model->Foto) {
            Storage::delete($model->Foto);
        }
        $save = $model->delete();

        if ($save) {
            return redirect('/inventory')->with('success', 'Inventory sudah dihapus');
        } else {
            return redirect('/inventory')->with('fail', 'Inventory gagal dihapus');
        }
    }

    public function device_fill()
    {
        $spec = $_GET['spec'];
        if ($spec == 'new') {
            $data = [
                'Merk' => '',
                'Processor' => '',
                'RAM' => '',
                'Hardisk' => '',
                'GraphicsIntegrated' => '',
                'UkuranLayar' => '',
            ];
        } else {
            $data = SpecDevice::findOrFail($spec);
        }

        echo json_encode($data);
    }

    public function furnitur_fill()
    {
        $spec = $_GET['spec'];

        if ($spec == 'new') {
            $data = [
                'Merk' => '',
                'BahanBaku' => '',
            ];
        } else {
            $data = SpecFurniture::findOrFail($spec);
        }

        echo json_encode($data);
    }

    public function vehicle_fill()
    {
        $spec = $_GET['spec'];

        if ($spec == 'new') {
            $data = [
                'Merk' => '',
                'Jenis' => '',
                'BahanBakar' => '',
            ];
        } else {
            $data = SpecVehicle::findOrFail($spec);
        }

        echo json_encode($data);
    }

    public function uat($KodeBarang)
    {
        return view('form.uat', [
            // "product" => Procurement::findOrFail($id),
            'invent' => Inventory::find($KodeBarang),
            'page_title' => 'Edit Inventory',
            'page_description' => 'Some description for the page',
            'action' => 'inventory_tambah',
        ]);
    }

    public function qrcode($KodeBarang)
    {
        if (Auth::guard('admin')) {
            return redirect('/inventory-detail/{KodeBarang}');
        } elseif (Auth::guard('web')) {
            return redirect('/inventory-detail/{KodeBarang}');
        }
    }

    public function getemployee($id, $idPeng)
    {
        $ruang = Room::find($id);
        $employee = Employee::all();
        $proc = Procurement::find($idPeng);
        $data = [];
        if ($ruang->KodeFungsi) {
            foreach ($employee as $emp) {
                if ($ruang->KodeFungsi == $emp->KodeFungsi) {
                    if ($proc->KodeWilayah == $emp->KodeWilayah) {
                        $nip = strval($emp->NIP);
                        $data[] = ['NIP' => $nip, 'Nama' => $emp->Nama];
                    }
                }
            }
        } else {
            foreach ($employee as $emp) {
                if ($proc->KodeWilayah == $emp->KodeWilayah) {
                    $nip = strval($emp->NIP);
                    $data[] = ['NIP' => $nip, 'Nama' => $emp->Nama];
                }
            }
        }
        echo json_encode($data);
    }

    public function getPenerima($KodeFungsi)
    {
        $employee = Employee::where('KodeFungsi', $KodeFungsi)->get();
        $data = [];
        foreach ($employee as $emp) {
            $nip = strval($emp->NIP);
            $data[] = ['NIP' => $nip, 'Nama' => $emp->Nama];
        }

        echo json_encode($data);
    }

    public function saveSticker(Request $request)
    {
        $image =  $request->image;
        $image = explode(";", $image)[1];
        $image = explode(",", $image)[1];
        $image = base64_decode($image);
        file_put_contents("uploads/filename.jpeg", $image);

        echo "Done";
    }

    public function manageStock($KodeBarang)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.stockedit', [
                'page_title' => 'Manage Stock',
                'page_description' => 'Some description for the page',
                'action' => 'manage_stock',
                'employees' => Employee::all(),
                'fungsi' => Function_::all(),
                'invent' => Inventory::find($KodeBarang),
            ]);
        }
    }

    public function updateStock(Request $request)
    {
        $stock = new TransactionStock;
        $stock->KodeBarang = $request->KodeBarang;
        $stock->KodeFungsi = $request->FungsiSt;
        $stock->Penerima = $request->Penerima;
        if ($request->alokasi == 'fungsi') {
            // output
            $stock->Tipe = "O";
        } else {
            // Lost / hilang / rusak
            $stock->Tipe = "L";
        }
        $stock->Jumlah = $request->JumlahSt;

        $invent = Inventory::find($request->KodeBarang);
        $invent->Stock -= $request->JumlahSt;
        $invent->save();

        $stock->StockAkhir = $invent->Stock;
        $save = $stock->save();

        if ($save) {
            return redirect('/inventory-detail/' . $invent->KodeBarang)->with('success', 'Stock sudah diperbarui!');
        } else {
            return redirect('/inventory-detail/' . $invent->KodeBarang)->with('fail', 'Stock gagal diperbarui!');
        }
    }

    // ---> FUNGSI KARTU KENDALI BARU DITAMBAHKAN DI SINI <---
    public function kartuKendali($KodeBarang)
    {
        $inventory = Inventory::findOrFail($KodeBarang);
        
        // Membuat penampung kosong untuk timeline riwayat
        $history = collect();

        // 1. Ambil data Pengadaan (Awal mula barang masuk)
        if ($inventory->procurement) {
            $history->push((object)[
                'tanggal' => $inventory->procurement->TanggalPengadaan,
                'uraian' => 'Pencatatan Pengadaan / Pembelian Barang',
                'masuk' => 1,
                'keluar' => 0,
                'keterangan' => 'ID Pengadaan: ' . $inventory->IdPengadaan
            ]);
        }

        // 2. Ambil data Keluhan
        $keluhan = TransactionComplaint::where('KodeBarang', $KodeBarang)->get();
        foreach ($keluhan as $k) {
            $history->push((object)[
                'tanggal' => $k->CreatedAt,
                'uraian' => 'Pelaporan Keluhan: ' . ($k->Keluhan ?? 'Kerusakan dilaporkan'),
                'masuk' => 0,
                'keluar' => 0,
                'keterangan' => 'Pelapor: ' . ($k->employee->Nama ?? $k->NIP)
            ]);
        }

        // 3. Ambil data Pemeliharaan
        $pemeliharaan = TransactionMaintenance::where('KodeBarang', $KodeBarang)->get();
        foreach ($pemeliharaan as $p) {
            $history->push((object)[
                'tanggal' => $p->TanggalMulai,
                'uraian' => 'Pemeliharaan: ' . ($p->CatatanPemeliharaan ?? 'Servis rutin / Perbaikan'),
                'masuk' => 0,
                'keluar' => 0,
                'keterangan' => $p->TanggalSelesai ? 'Selesai: ' . \Carbon\Carbon::parse($p->TanggalSelesai)->format('d-m-Y') : 'Sedang diproses'
            ]);
        }

        // Urutkan semua riwayat berdasarkan tanggal (dari terlama ke terbaru)
        $history = $history->sortBy('tanggal')->values();

        // Lempar data ke halaman cetak (sesuaikan role admin/user)
        if (Auth::user()->role == 'admin1') {
            return view('admin.kartukendali', [
                'inventory' => $inventory,
                'history' => $history
            ]);
        } else {
            return view('user.kartukendali', [
                'inventory' => $inventory,
                'history' => $history
            ]);
        }
    }
}