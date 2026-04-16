<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Models\TransactionComplaint;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionMaintenance;

class TransactionComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.keluhan', [
                'page_title' => 'Transaksi Keluhan',
                'page_description' => 'Some description for the page',
                'complaints' => TransactionComplaint::all(),
                'action' => 'keluhan',
            ]);
        } else {
            return view('user.keluhan', [
                'page_title' => 'Transaksi Keluhan',
                'page_description' => 'Some description for the page',
                'complaints' => TransactionComplaint::where('NIP', Auth::user()->NIP)->get(),
                'action' => 'keluhan',
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.keluhantambah', [
                'page_title' => 'Tambah Keluhan',
                'page_description' => 'Some description for the page',
                'complaints' => TransactionComplaint::all(),
                'action' => 'keluhan_tambah',
                'inventories' => Inventory::all(),
            ]);
        } else {
            return view('user.keluhantambah', [
                'page_title' => 'Tambah Keluhan',
                'page_description' => 'Some description for the page',
                'complaints' => TransactionComplaint::all(),
                'action' => 'keluhan_tambah',
                'inventories' => Inventory::all(),
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $complaint = new TransactionComplaint;
        $complaint->KodeBarang = $request->KodeBarang;
        $complaint->NIP = Auth::user()->NIP;
        $complaint->Keluhan = $request->Keluhan;
        $complaint->Status = 1;
        $save = $complaint->save();

        if ($save) {
            return redirect('/keluhan')->with('success', 'Keluhan barang berhasil ditambahkan');
        } else {
            return redirect('/keluhan')->with('fail', 'Keluhan barang gagal ditambahkan');
        }
    }

    public function Status($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.keluhanstatus', [
                'page_title' => 'Tambah Pemeliharaan',
                'page_description' => 'Some description for the page',
                'complaint' => TransactionComplaint::find($id),
                'action' => 'keluhan_status',
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if ($request->menu == 'selesai') {
            $comp = TransactionComplaint::find($id);
            $comp->Status = 3;
            $save = $comp->save();
        } elseif ($request->menu == 'edit') {
            $comp = TransactionComplaint::find($id);
            $comp->KodeBarang = $request->KodeBarang;
            $comp->Keluhan = $request->Keluhan;
            $save = $comp->save();
        }

        if ($save) {
            return redirect('/keluhan')->with('success', 'Keluhan berhasil diperbarui!');
        } else {
            return redirect('/keluhan')->with('fail', 'Keluhan tidak berhasil diperbarui!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit_1($id)
    {
        return view('admin.keluhanedit', [
            'self_comp' => TransactionComplaint::find($id),
            'complaints' => TransactionComplaint::all(),
            'inventories' => Inventory::all(),
            'page_title' => 'Edit Keluhan',
            'page_description' => 'Some description for the page',
            'action' => 'keluhan_edit',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.keluhanedit', [
                'self_comp' => TransactionComplaint::find($id),
                'complaints' => TransactionComplaint::all(),
                'inventories' => Inventory::all(),
                'page_title' => 'Edit Keluhan',
                'page_description' => 'Some description for the page',
                'action' => 'keluhan_edit',
            ]);
        } else {
            return view('user.keluhanedit', [
                'self_comp' => TransactionComplaint::find($id),
                'complaints' => TransactionComplaint::all(),
                'inventories' => Inventory::all(),
                'page_title' => 'Edit Keluhan',
                'page_description' => 'Some description for the page',
                'action' => 'keluhan_edit',
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = TransactionComplaint::find($id);
        $main = TransactionMaintenance::where('IdKeluhan', $model)->get();
        $main->IdKeluhan = null;
        $save = $model->delete();
        if ($save) {
            return redirect('/keluhan')->with('success', 'Keluhan berhasil dihapus');
        } else {
            return redirect('/keluhan')->with('fail', 'Keluhan tidak berhasil dihapus');
        }
    }

    public function list($bulan, $tahun)
    {
        $arr = array();
        // Ambil semua keluhan, urutkan dari yang terbaru
        $comp = TransactionComplaint::all()->reverse();

        foreach ($comp as $co) {
            // Logika Filter: Jika 0 (Semua) maka true, jika angka maka cocokkan dengan data
            $matchBulan = ($bulan == 0) || ($co->CreatedAt->format('m') == $bulan);
            $matchTahun = ($tahun == 0) || ($co->CreatedAt->format('Y') == $tahun);

            // Jika cocok dengan filter yang dipilih admin
            if ($matchBulan && $matchTahun) {
                $status = '';
                $add_act = '';

                // Atur Status dan Tombol Aksi Admin
                if ($co->Status == 1) {
                    $status = '<span class="badge light badge-info">Waiting</span>';
                    
                    $add_act .= '<a class="dropdown-item" href="/keluhan-pemeliharaan/' . $co->ID . '"><i class="las la-dot-circle mr-3 scale5 text-success"></i>Masukkan ke pemeliharaan</a>
                        <form action="/keluhan/' . $co->ID . '" method="post">
                            ' . method_field("put") . '
                            ' . csrf_field() . '
                            <input type="text" class="form-control" id="menu" name="menu" value="selesai" hidden>
                            <button class="dropdown-item"><i class="las la-dot-circle mr-3 scale5 text-primary"></i>Selesai</button>
                        </form>
                        <a class="dropdown-item" href="/keluhan/' . $co->ID . '/edit">Edit</a>';
                } elseif ($co->Status == 2) {
                    $status = '<span class="badge light badge-success">Maintanance</span>';
                } elseif ($co->Status == 3) {
                    $status = '<span class="badge light badge-primary">Finished</span>';
                }

                // Tombol Hapus Diletakkan di Luar Syarat Status Agar Selalu Muncul (Admin)
                $add_act .= '<form action="/keluhan/' . $co->ID . '" method="post" id="del_confirm">
                        ' . method_field("delete") . '
                        ' . csrf_field() . '
                        <button class="dropdown-item" onclick="return confirm(\'Apakah Anda yakin ingin menghapus keluhan ini?\')">Hapus</button>
                    </form>';

                // Struktur Dropdown Aksi
                $act = '<div class="dropdown">
                    <button type="button" class="btn btn-success light sharp" data-toggle="dropdown">
                        <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24" />
                                <circle fill="#000000" cx="5" cy="12" r="2" />
                                <circle fill="#000000" cx="12" cy="12" r="2" />
                                <circle fill="#000000" cx="19" cy="12" r="2" />
                            </g>
                        </svg>
                    </button>
                    <div class="dropdown-menu">' . $add_act . '</div></div>';

                // Null-Safe agar tidak error jika relasi kosong
                $namaPegawai = $co->employee ? '<a href="/pegawai/' . $co->NIP . '">' . $co->employee->Nama . '</a>' : '-';
                $namaBarang = $co->inventory ? '<a href="/inventory-detail/' . $co->KodeBarang . '">' . $co->inventory->NamaBarang . '</a>' : '-';
                $kodeBarang = '<a href="/inventory-detail/' . $co->KodeBarang . '">' . $co->KodeBarang . '</a>';

                $a = array(
                    'ID' => $co->ID,
                    'Tanggal' => $co->CreatedAt->format('d-m-Y'),
                    'KodeBarang' => $kodeBarang, 
                    'Nama' => $namaPegawai,
                    'Barang' => $namaBarang,
                    'Detail' => $co->Keluhan,
                    'Status' => $status,
                    'act' => $act,
                );
                
                array_push($arr, $a);
            }
        }
        
        echo json_encode($arr);
    }

    // FUNGSI KHUSUS UNTUK FILTER KELUHAN SISI USER (PEGAWAI)
    public function listUser($bulan, $tahun)
    {
        $arr = array();
        // Hanya panggil keluhan milik pegawai yang sedang login!
        $comp = TransactionComplaint::where('NIP', Auth::user()->NIP)->get()->reverse();

        foreach ($comp as $co) {
            $matchBulan = ($bulan == 0) || ($co->CreatedAt->format('m') == $bulan);
            $matchTahun = ($tahun == 0) || ($co->CreatedAt->format('Y') == $tahun);

            if ($matchBulan && $matchTahun) {
                $status = '';
                $add_act = '';

                // Atur Status 
                if ($co->Status == 1) {
                    $status = '<span class="badge light badge-info">Waiting</span>';
                    
                    // Tombol khusus status Waiting untuk User
                    $add_act .= '<a class="dropdown-item" href="/keluhan/' . $co->ID . '/edit">Edit</a>
                        <form action="/keluhan/' . $co->ID . '" method="post" id="del_confirm">
                            ' . method_field("delete") . '
                            ' . csrf_field() . '
                            <button class="dropdown-item" onclick="return confirm(\'Yakin ingin menghapus keluhan ini?\')">Hapus</button>
                        </form>';
                } elseif ($co->Status == 2) {
                    $status = '<span class="badge light badge-success">Maintanance</span>';
                } elseif ($co->Status == 3) {
                    $status = '<span class="badge light badge-primary">Finished</span>';
                }

                // Struktur Dropdown Aksi (Hanya muncul kalau statusnya 1 / Waiting)
                $act = '';
                if ($co->Status == 1) {
                    $act = '<div class="dropdown">
                        <button type="button" class="btn btn-success light sharp" data-toggle="dropdown">
                            <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <circle fill="#000000" cx="5" cy="12" r="2" />
                                    <circle fill="#000000" cx="12" cy="12" r="2" />
                                    <circle fill="#000000" cx="19" cy="12" r="2" />
                                </g>
                            </svg>
                        </button>
                        <div class="dropdown-menu">' . $add_act . '</div></div>';
                }

                // Null-Safe untuk relasi
                $kodeBarang = '<a href="/inventory-detail/' . $co->KodeBarang . '">' . $co->KodeBarang . '</a>';
                $namaBarang = $co->inventory ? '<a href="/inventory-detail/' . $co->KodeBarang . '">' . $co->inventory->NamaBarang . '</a>' : '-';
                $lokasi = ($co->inventory && $co->inventory->room) ? $co->inventory->room->Ruangan : '-';

                // Array ini pas 7 kolom (Sesuai dengan tabel Blade User)
                $a = array(
                    'KodeBarang' => $kodeBarang, 
                    'Barang' => $namaBarang,
                    'Lokasi' => $lokasi,
                    'Tanggal' => $co->CreatedAt->format('d-m-Y'),
                    'Detail' => $co->Keluhan,
                    'Status' => $status,
                    'act' => $act,
                );
                
                array_push($arr, $a);
            }
        }
        echo json_encode($arr);
    }
}