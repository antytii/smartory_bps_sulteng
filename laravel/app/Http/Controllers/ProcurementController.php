<?php

namespace App\Http\Controllers;

use Dompdf\Dompdf;
use App\Models\Room;
use App\Models\Office;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Supplier;
use App\Models\Function_;
use App\Models\Inventory;
use App\Models\SpecDevice;
use App\Models\Procurement;
use App\Models\SpecVehicle;
use App\Models\SubCategory;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SpecFurniture;
use App\Models\Specification;
use App\Models\TransactionStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProcurementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pengadaan', [
                'page_title' => 'Pengadaan',
                'page_description' => 'Some description for the page',
                'products' => Procurement::all(),
                'action' => 'pengadaan',
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    public function tambah()
    {
        if (Auth::user()->role == 'admin1' || Auth::user()->role == 'admin2') {
            return view('admin.pengadaantambah', [
                'page_title' => 'Tambah Pengadaan',
                'page_description' => 'Some description for the page',
                'action' => 'pengadaan_tambah',
                'suppliers' => Supplier::all(),
                'categories' => Category::all(),
                'count_category' => Category::count(),
                'rooms' => Room::all(),
                'subcategories' => SubCategory::all(),
                // 'employees' => Employee::all(),
                'specdevices' => SpecDevice::all(),
                'specfurnitures' => SpecFurniture::all(),
                'specvehicles' => SpecVehicle::all(),
                'product' => Procurement::all(),
                'functions' => Function_::all(),
                'offices' => Office::all(),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    public function surat(Request $request)
    {
        // return view('admin.surat', [
        //     'page_title' => 'Tambah Pengadaan',
        //     'page_description' => 'Some description for the page',
        //     'action' => 'pengadaan_tambah',
        //     'request' => $request,
        // ]);

        $html = view('suratpdf', [
            'action' => 'surat',
        ]);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('letter', 'potrait');

        // Render the HTML as PDF
        $dompdf->render();
        // $dompdf->stream(
        //     "dompdf_out.pdf",
        //     array("Attachment" => false)
        // );

        $output = $dompdf->output();

        // file_put_contents('/storage/dokumen/surat.pdf', $output);
        Storage::put('suratpdf/surat.pdf', $output);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $procurement = new Procurement;
        $procurement->Supplier = $request->Supplier;
        $procurement->ContSupplier = $request->ContSupplier;
        $dateproc = strtotime($request->TanggalPengadaan);
        $procurement->TanggalPengadaan = date('Y-m-d', $dateproc);
        $procurement->Jumlah = $request->Jumlah;
        $procurement->Satuan = $request->Satuan;
        $procurement->Nama = $request->Nama;
        $procurement->KodeKategori = $request->KodeKategori1;
        $procurement->KodeSubKategori = $request->KodeSubKategori;
        $procurement->latarBelakang = $request->latarBelakang;
        $procurement->maksud = $request->maksud;
        $procurement->tujuan = $request->tujuan;
        $procurement->JumlahIn = 0;
        $procurement->HargaSatuan = $request->HargaSatuan;
        $procurement->Harga = $request->Harga;
        $procurement->KodeWilayah = $request->KodeWilayah;
        $procurement->KodeFungsi = $request->KodeFungsi;
        $procurement->Catatan = $request->Catatan;
        $procurement->save();

        if ($request->KodeKategori1 == 6) {
            $stock = new TransactionStock;
            $stock->IdPengadaan = $procurement->ID;
            $stock->Tipe = 'I';
            $stock->Jumlah = $request->Jumlah;
            if ($request->NamaBarang1 == "new") {
                $invent = new Inventory;
                $invent->NamaBarang = $request->NewBarang;
                $invent->KodeRuangan = 12;
                $invent->KodeKategori = $request->KodeKategori1;
                $invent->KodeSubKategori = $request->KodeSubKategori;
                $invent->Bergerak = 1;
                $invent->StatusAktif = 1;
                $invent->Kualitas = 'Sangat baik';
                $invent->Stock = $request->Jumlah;
                $invent->Satuan = $request->Satuan;
                $invent->IdPengadaan = $procurement->ID;
                $invent->save();

                $procurement->KodeBarang = $invent->KodeBarang;
                // $procurement->JumlahIn = $request->Jumlah;
                $procurement->save();

                $stock->KodeBarang = $invent->KodeBarang;
                $stock->StockAkhir = $invent->Stock;
            } else {
                $invent = Inventory::find($request->NamaBarang1);
                $invent->Stock += $request->Jumlah;
                $invent->IdPengadaan = $procurement->ID;
                $invent->save();

                $procurement->KodeBarang = $request->NamaBarang1;
                $procurement->save();

                $stock->KodeBarang = $invent->KodeBarang;
                $stock->StockAkhir = $invent->Stock;
            }
            $stock->save();
        }

        if ($request->KodeKategori1 == 1 || $request->KodeKategori1 == 2 || $request->KodeKategori1 == 3) {
            $html = view('admin.suratpengadaan1', [
                'action' => 'surat',
                'request' => $request,
                'offices' => Office::all(),
                'functions' => Function_::all(),
                'subcategories' => SubCategory::all(),
                // 'employees' => Employee::all(),
                'employees' => Employee::where('aktif', 1)->get(),
                'tanggal' => strtotime($request->TanggalPengadaan),
            ]);
        } else {
            $html = view('admin.suratpengadaan2', [
                'action' => 'surat',
                'request' => $request,
                'offices' => Office::all(),
                'functions' => Function_::all(),
                'subcategories' => SubCategory::all(),
                // 'employees' => Employee::all(),
                'employees' => Employee::where('aktif', 1)->get(),
                'tanggal' => strtotime($request->TanggalPengadaan),
            ]);
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('letter', 'potrait');

        // Render the HTML as PDF
        $dompdf->render();
        $output = $dompdf->output();
        Storage::put('public/suratpdf/' . $procurement->ID . '-pengadaan.pdf', $output);
        $procurement->Surat = 'suratpdf/' . $procurement->ID . '-pengadaan.pdf';

        $save = $procurement->save();

        foreach ($request->NamaSpek as $index => $NamaSpek) {
            if ($NamaSpek != '') {
            // if ($index != 0) {
            if ($NamaSpek != null && $request->Spek[$index] != null) {
                $specific = new Specification();
                $specific->IdPengadaan = $procurement->ID;
                $specific->Nama = $NamaSpek;
                $specific->Spek = $request->Spek[$index];
                $specific->save();
            }
            }
            // }
        }

        // for ($i = 0; $i < count($request->NamaSpek); $i++) {
        //     $specific = new Specification();
        //     $specific->IdPengadaan = $procurement->ID;
        //     $specific->Nama = $request->NamaSpek[$i];
        //     $specific->Spek = $request->Spek[$i];
        //     $specific->save();
        // }

        if ($request->menu == 'edittambah') {
            $procOld = Procurement::find($request->IdPengadaanOld);
            $procOld->Jumlah = $procOld->Jumlah - $request->Jumlah;
            $hargalama = str_replace('.', '', $procOld->Harga);
            $hargabaru = str_replace('.', '', $request->Harga);
            $procOld->Harga = (int) $hargalama - (int) $hargabaru;
            $procOld->save();
        }

        if ($save) {
            return redirect('/pengadaan/' . $procurement->ID)->with('success', 'Pengadaan sudah ditambahkan!');
        } else {
            return redirect('/pengadaan/' . $procurement->ID)->with('fail', 'Pengadaan tidak berhasil ditambahkan!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy($procurement)
    {
        $specs = Specification::where('IdPengadaan', $procurement)->get();
        foreach ($specs as $sp) {
            $sp->delete();
        }
        $model = Procurement::find($procurement);
        if ($model->Surat != null) {
            Storage::delete($model->Surat);
        }
        if ($model->SuratTtd != null) {
            Storage::delete($model->SuratTtd);
        }
        $save = $model->delete();

        if ($save) {
            return redirect('/pengadaan')->with('success', 'Pengadaan produk sudah dihapus!');
        } else {
            return redirect('/pengadaan')->with('fail', 'Pengadaan tidak berhasil dihapus!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit($procurement)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pengadaanedit', [
                'page_title' => 'Edit Pengadaan',
                'page_description' => 'Some description for the page',
                'action' => 'pengadaan_edit',
                'procurement' => Procurement::find($procurement),
                'suppliers' => Supplier::all(),
                'categories' => Category::all(),
                'subcategories' => SubCategory::all(),
                'specs' => Specification::where('IdPengadaan', $procurement)->get(),
                'functions' => Function_::all(),
                'offices' => Office::all(),
                'inventories' => Inventory::where('KodeKategori', 6)->get(),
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
        $procurement = Procurement::find($id);
        $procurement->Supplier = $request->Supplier;
        $procurement->ContSupplier = $request->ContSupplier;
        $dateproc = strtotime($request->TanggalPengadaan);
        $procurement->TanggalPengadaan = date('Y-m-d', $dateproc);
        $procurement->Satuan = $request->Satuan;
        $procurement->Nama = $request->Nama;
        $procurement->KodeKategori = $request->KodeKategori1;
        $procurement->KodeSubKategori = $request->KodeSubKategori;
        $procurement->latarBelakang = $request->latarBelakang;
        $procurement->maksud = $request->maksud;
        $procurement->tujuan = $request->tujuan;
        $procurement->HargaSatuan = $request->HargaSatuan;
        $procurement->Harga = $request->Harga;
        $procurement->KodeWilayah = $request->KodeWilayah;
        $procurement->KodeFungsi = $request->KodeFungsi;
        $procurement->Catatan = $request->Catatan;

        if ($request->KodeKategori1 == 6) {
            $stock = TransactionStock::where('IdPengadaan', $procurement->ID)->first();
            $stock->Jumlah = $request->Jumlah;
            if ($request->NamaBarang1 == "new") {
                // Membuat inventory baru
                $invent = new Inventory;
                $invent->NamaBarang = $request->NewBarang;
                $invent->KodeRuangan = 12;
                $invent->KodeKategori = $request->KodeKategori1;
                $invent->KodeSubKategori = $request->KodeSubKategori;
                $invent->Bergerak = 1;
                $invent->StatusAktif = 1;
                $invent->Kualitas = 'Sangat baik';
                $invent->Stock = $request->Jumlah;
                $invent->Satuan = $request->Satuan;
                $invent->IdPengadaan = $procurement->ID;
                $invent->save();

                // Menghapus stock inventory lama
                $inventOld = Inventory::find($procurement->KodeBarang);
                $inventOld->Stock -= $procurement->Jumlah;
                if ($inventOld->Stock == 0) {
                    $inventOld->Kualitas = null;
                }
                $inventOld->save();

                // Mengupdate kode barang yang baru
                $procurement->KodeBarang = $invent->KodeBarang;

                $stock->KodeBarang = $invent->KodeBarang;
                $stock->StockAkhir = $invent->Stock;
            } else {
                $invent = Inventory::find($request->NamaBarang1);
                if ($invent->KodeBarang == $procurement->KodeBarang) {
                    // Jika kode barang tidak berubah
                    $invent->Stock -= $procurement->Jumlah;
                    $invent->Stock += $request->Jumlah;

                    $stock->KodeBarang = $invent->KodeBarang;
                    $stock->StockAkhir = $invent->Stock;
                } else {
                    // jika kode barang diganti dengan inventory yang sudah terdaftar
                    // Menghapus stock inventory lama
                    $inventOld = Inventory::find($procurement->KodeBarang);
                    $inventOld->Stock -= $procurement->Jumlah;
                    if ($inventOld->Stock == 0) {
                        $inventOld->Kualitas = null;
                    }
                    $inventOld->save();

                    //memberikan stock ke inventory yang baru
                    $invent->Stock += $request->Jumlah;
                    $invent->IdPengadaan = $procurement->ID;

                    $stock->KodeBarang = $invent->KodeBarang;
                    $stock->StockAkhir = $invent->Stock;
                }
                // Mengupdate pengadaan kode barang dengan yang baru/lama
                $procurement->KodeBarang = $invent->KodeBarang;
                $invent->save();
            }
            $stock->save();
        }

        $procurement->Jumlah = $request->Jumlah;
        $save = $procurement->save();

        if ($request->KodeKategori1 == 1 || $request->KodeKategori1 == 2 || $request->KodeKategori1 == 3) {
            $html = view('admin.suratpengadaan1', [
                'action' => 'surat',
                'request' => $request,
                'offices' => Office::all(),
                'functions' => Function_::all(),
                'subcategories' => SubCategory::all(),
                // 'employees' => Employee::all(),
                'employees' => Employee::where('aktif', 1)->get(),
                'tanggal' => strtotime($request->TanggalPengadaan),
            ]);
        } else {
            $html = view('admin.suratpengadaan2', [
                'action' => 'surat',
                'request' => $request,
                'offices' => Office::all(),
                'functions' => Function_::all(),
                'subcategories' => SubCategory::all(),
                // 'employees' => Employee::all(),
                'employees' => Employee::where('aktif', 1)->get(),
                'tanggal' => strtotime($request->TanggalPengadaan),
            ]);
        }

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);

        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('letter', 'potrait');

        // Render the HTML as PDF
        $dompdf->render();
        $output = $dompdf->output();
        if ($procurement->Surat) {
            Storage::delete($procurement->Surat);
        }
        Storage::put('public/suratpdf/' . $procurement->ID . '-pengadaan.pdf', $output);
        $procurement->Surat = 'suratpdf/' . $procurement->ID . '-pengadaan.pdf';
        $save = $procurement->save();

        $procspec = Specification::where('IdPengadaan', $procurement->ID)->get();
        if ($procspec) {
            foreach ($procspec as $ps) {
                $ps->delete();
            }
        }

        foreach ($request->NamaSpek as $index => $NamaSpek) {
            if ($NamaSpek != '') {
            $specific = new Specification();
            $specific->IdPengadaan = $procurement->ID;
            $specific->Nama = $NamaSpek;
            $specific->Spek = $request->Spek[$index];
            $specific->save();
        }
        }

        if ($save) {
            return redirect('/pengadaan/' . $procurement->ID)->with('success', 'Pengadaan sudah diupdate!');
        } else {
            return redirect('/pengadaan/' . $procurement->ID)->with('fail', 'Pengadaan tidak berhasil diupdate!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    // public function edittambah($procurement)
    // {
    //     return view('admin.pengadaanedittambah', [
    //         'page_title' => 'Tambah Pengadaan',
    //         'page_description' => 'Some description for the page',
    //         'action' => 'pengadaan_edit',
    //         'procurement' => Procurement::find($procurement),
    //         'suppliers' => Supplier::all(),
    //         'categories' => Category::all(),
    //         'subcategories' => SubCategory::all(),
    //         'count_category' => Category::count(),
    //     ]);
    // }

    // public function edittambahstore(Request $request)
    // {
    //     $procurement = new Procurement;
    //     if ($request->KodeSubKategori == '1001' || $request->KodeSubKategori == '1004') {
    //         $spec = new SpecDevice;
    //         $spec->Merk = $request->Merk1;
    //         $spec->Processor = $request->Processor1;
    //         $spec->RAM = $request->RAM;
    //         $spec->Hardisk = $request->Hardisk1;
    //         $spec->GraphicsIntegrated = $request->GraphicsIntegrated;
    //         $spec->UkuranLayar = $request->UkuranLayar1;
    //         $spec->SSD = $request->SSD;
    //         $spec->OS = $request->OS1;
    //         $spec->LAN = $request->LAN1;
    //         $spec->save();
    //         $procurement->IdSpekDevice = $spec->ID;
    //     } elseif ($request->KodeSubKategori == '1002') {
    //         $spec = new SpecDevice;
    //         $spec->Merk = $request->Merk;
    //         $spec->OS = $request->OS;
    //         $spec->UkuranLayar = $request->UkuranLayar;
    //         $spec->LAN = $request->LAN;
    //         $spec->Resolution = $request->Resolution;
    //         $spec->Connectivity = $request->Connectivity;
    //         $spec->Watt = $request->Watt;
    //         $spec->save();
    //         $procurement->IdSpekDevice = $spec->ID;
    //     } elseif ($request->KodeSubKategori == '1003') {
    //         $spec = new SpecDevice;
    //         $spec->Merk = $request->Merk2;
    //         $spec->Resolution = $request->Resolution2;
    //         $spec->PrintSpeed = $request->PrintSpeed;
    //         $spec->PageOut = $request->PageOut;
    //         $spec->PrintColor = $request->PrintColor;
    //         $spec->Connectivity = $request->Connectivity2;
    //         $spec->Processor = $request->Processor;
    //         $spec->Hardisk = $request->Hardisk;
    //         $spec->Duplex = $request->Duplex;
    //         $spec->Durability = $request->Durability;
    //         $spec->save();
    //         $procurement->IdSpekDevice = $spec->ID;
    //     } elseif ($request->KodeKategori1 == 2) {
    //         $spec = new SpecFurniture;
    //         $spec->NamaProduk = $request->Nama;
    //         $spec->BahanBaku = $request->BahanBaku;
    //         $spec->Merk = $request->Merk3;
    //         $spec->save();
    //         $procurement->IdSpekFurniture = $spec->ID;
    //     } elseif ($request->KodeKategori1 == 3) {
    //         $spec = new SpecVehicle;
    //         $spec->NamaProduk = $request->Nama;
    //         $spec->Jenis = $request->Jenis;
    //         $spec->BahanBakar = $request->BahanBakar;
    //         $spec->Merk = $request->Merk4;
    //         $spec->save();
    //         $procurement->IdSpekKendaraan = $spec->ID;
    //     }
    //     $procurement->Supplier = $request->Supplier;
    //     $procurement->ContSupplier = $request->ContSupplier;
    //     $dateProc = strtotime($request->TanggalPengadaan);
    //     $procurement->TanggalPengadaan = date('Y-m-d', $dateProc);
    //     $procurement->Jumlah = $request->Jumlah;
    //     $procurement->Nama = $request->Nama;
    //     $procurement->KodeKategori = $request->KodeKategori1;
    //     $procurement->KodeSubKategori = $request->KodeSubKategori;
    //     $procurement->JumlahIn = 0;
    //     $procurement->HargaSatuan = $request->HargaSatuan;
    //     $procurement->Harga = $request->Harga;
    //     $save = $procurement->save();

    //     $procOld = Procurement::find($request->IdPengadaanOld);
    //     $procOld->Jumlah = $procOld->Jumlah - 1;
    //     $hargalama = Str::of($procOld->Harga)->replace('.', '');
    //     $hargasatuan = Str::of($procOld->HargaSatuan)->replace('.', '');
    //     $procOld->Harga = (int) $hargalama - (int) $hargasatuan;
    //     $procOld->save();

    //     if ($save) {
    //         return redirect('/admin/pengadaan')->with('success', 'Pengadaan sudah ditambahkan!');
    //     } else {
    //         return redirect('/admin/pengadaan')->with('fail', 'Pengadaan gagal ditambahkan!');
    //     }
    // }

    public function getsubkategori($id)
    {
        // $KodeKategori = $_GET['kodekategori'];
        $KodeKategori = $id;
        $count_kategori = Category::count();
        $SubKategori = SubCategory::all();
        $data = [];
        foreach ($SubKategori as $SubKat) {
            $array_SK = strval($SubKat['KodeSubKategori']);
            if (strlen($array_SK) == 4) {
                if ($array_SK[0] == $KodeKategori) {
                    $data[] = ['KodeSubKategori' => $SubKat['KodeSubKategori'], 'SubKategori' => $SubKat['SubKategori']];
                }
            } elseif (strlen($array_SK) == 5) {
                if (substr($array_SK, 0, 2) == $KodeKategori) {
                    $data[] = ['KodeSubKategori' => $SubKat['KodeSubKategori'], 'SubKategori' => $SubKat['SubKategori']];
                }
            }
        }
        echo json_encode($data);
    }

    public function getbarang($id)
    {
        $invent = Inventory::all();
        $data = [];
        foreach ($invent as $inv) {
            if ($inv->KodeSubKategori == $id) {
                $data[] = ['KodeBarang' => $inv->KodeBarang, 'NamaBarang' => $inv->NamaBarang];
            }
        }
        echo json_encode($data);
    }

    public function getspec($id)
    {
        $invent = Inventory::find($id);
        $specs = Specification::where('IdPengadaan', $invent->IdPengadaan)->get();
        $data = [];
        foreach ($specs as $sp) {
            $data[] = ['NamaSpek' => $sp->Nama, 'Spek' => $sp->Spek];
        }
        echo json_encode($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Procurement  $procurement
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pengadaandetail', [
                'page_title' => 'Detail Pemeliharaan',
                'page_description' => 'Some description for the page',
                'action' => 'pengadaan_detail',
                'proc' => Procurement::find($id),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    public function filepond(Request $request, $id)
    {
        // if ($request->file('SuratTtd')) {
        //     $file = $request->file('SuratTtd');
        //     Storage::put('suratpdf/' . $proc->ID . '-pengadaan-ttd.pdf', $file);
        //     $save = $proc->save();
        // }
        $save = '';
        if ($request->hasFile('SuratTtd')) {
            if ($request->OldSuratTtd) {
                Storage::delete($request->oldSuratTtd);
            }
            $proc = Procurement::find($id);
            $file = $request->file('SuratTtd');
            // $filename = $file->getClientOriginalName();
            // Storage::put('suratpdf/' . $id . '-ttd', $filename);
            // $proc->SuratTtd = Storage::put('suratpdf/' . $id . '-ttd', $file);
            $proc->SuratTtd = $file->storeAs('suratpdf/', $id . '-pengadaan-ttd.pdf', 'public');
            $save = $proc->save();
            return $save;
        }
        return '';
        // if ($save) {
        //     return redirect('/admin/pengadaan/' . $proc->ID)->with('success', 'Surat berhasil ditambahkan!');
        // } else {
        //     return redirect('/admin/pengadaan/' . $proc->ID)->with('fail', 'Surat gagal ditambahkan!');
        // }
    }

    public function suratTtd($id)
    {
        return redirect('/pengadaan/' . $id)->with('success', 'Surat berhasil ditambahkan!');
    }
}
