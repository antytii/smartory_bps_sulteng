<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use App\Models\TransactionComplaint;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionMaintenance;
use Illuminate\Support\Facades\Storage;

class TransactionMaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pemeliharaan', [
                'page_title' => 'Pemeliharaan',
                'page_description' => 'Some description for the page',
                'maintanances' => TransactionMaintenance::all()->reverse(),
                'action' => 'pemeliharaan',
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
        if (Auth::user()->role == 'admin1') {
            return view('admin.pemeliharaantambah', [
                'page_title' => 'Tambah Pemeliharaan',
                'page_description' => 'Some description for the page',
                'action' => 'pemeliharaan_tambah',
                'maintanances' => TransactionMaintenance::all(),
                'inventories' => Inventory::all(),
            ]);
        } else {
            return redirect('/page-error-404');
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
        $maint = new TransactionMaintenance;
        $maint->KodeBarang = $request->KodeBarang;
        $maint->IdKeluhan = $request->IdKeluhan;
        $maint->TanggalMulai = $request->TanggalMulai;
        $maint->TanggalSelesai = $request->TanggalSelesai;
        $maint->Harga = $request->Harga;
        $maint->CatatanPemeliharaan = $request->CatatanPemeliharaan;
        $maint->TempatPemeliharaan = $request->TempatPemeliharaan;

        if ($request->file('Nota')) {
            $file = $request->file('Nota');
            $maint->Nota = $file->storeAs('main-nota/', $maint->ID . '_pemeliharaan_nota.pdf', 'public');
        }
        $save = $maint->save();

        if ($request->IdKeluhan) {
            $complaint = TransactionComplaint::find($request->IdKeluhan);
            $complaint->Status = 2;
            $complaint->save();
        }

        if ($save) {
            return redirect('/pemeliharaan')->with('success', 'Pemeliharaan berhasil ditambahkan!');
        } else {
            return redirect('/pemeliharaan')->with('fail', 'Pemeliharaan tidak berhasil ditambahkan!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\TransactionMaintenance  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pemeliharaanedit', [
                'page_title' => 'Edit Pemeliharaan',
                'page_description' => 'Some description for the page',
                'action' => 'pemeliharaan_edit',
                'maintanances' => TransactionMaintenance::all(),
                'inventories' => Inventory::all(),
                'self_main' => TransactionMaintenance::find($id),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TransactionMaintenance  $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $maint = TransactionMaintenance::find($id);
        $maint->TanggalMulai = $request->TanggalMulai;
        $maint->TanggalSelesai = $request->TanggalSelesai;
        $maint->Harga = $request->Harga;
        $maint->CatatanPemeliharaan = $request->CatatanPemeliharaan;
        $maint->TempatPemeliharaan = $request->TempatPemeliharaan;

        if ($request->file('Nota')) {
            if ($maint->Nota) {
                Storage::delete($maint->Nota);
            }
            $file = $request->file('Nota');
            $maint->Nota = $file->storeAs('main-nota/', $maint->ID . '_pemeliharaan_nota.pdf', 'public');
        }
        $save = $maint->save();

        if ($maint->IdKeluhan) {
            $complaint = TransactionComplaint::find($maint->IdKeluhan);
            $complaint->Status = 3;
            $complaint->save();
        }

        if ($save) {
            return redirect('/pemeliharaan/' . $maint->ID)->with('success', 'Pemeliharaan sudah diperbarui!');
        } else {
            return redirect('/pemeliharaan/' . $maint->ID)->with('fail', 'Pemeliharaan gagal diperbarui!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\TransactionMaintenance  $inventory
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = TransactionMaintenance::find($id);
        if ($model->IdKeluhan) {
            $complain = TransactionComplaint::find($model->IdKeluhan);
            if ($complain->Status == 2) {
                $complain->Status = 1;
                $complain->save();
            }
        }
        $save = $model->delete();

        if ($save) {
            return redirect('/pemeliharaan')->with('success', 'Pemeliharaan sudah dihapus');
        } else {
            return redirect('/pemeliharaan')->with('fail', 'Pemeliharaan tidak berhasil dihapus');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransactionMaintenance  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show($main)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pemeliharaandetail', [
                'page_title' => 'Detail Pemeliharaan',
                'page_description' => 'Some description for the page',
                'action' => 'pemeliharaan_detail',
                'maintanances' => TransactionMaintenance::all(),
                'inventories' => Inventory::all(),
                'main' => TransactionMaintenance::find($main),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    public function list($bulan, $tahun)
    {
        $arr = array();
        $main = TransactionMaintenance::all()->reverse();
        if ($bulan == 0 && $tahun == 0) {
            foreach ($main as $ma) {
                if ($ma->TanggalSelesai) {
                    if (strtotime($ma->TanggalSelesai) <= time()) {
                        $status = '<span class="badge light badge-primary">Finished</span>';
                    } else {
                        $status = '<span class="badge light badge-success">On maintanance</span>';
                    }
                } else {
                    $status = '<span class="badge light badge-success">On maintanance</span>';
                }

                if ($ma->TanggalSelesai) {
                    $TanggalSelesai = $ma->TanggalSelesai->format('d-m-Y');
                } else {
                    $TanggalSelesai = '<span class="badge light badge-warning">Belum Selesai</span>';
                }

                $act = '<div class="dropdown">
                                            <button type="button" class="btn btn-success light sharp"
                                                data-toggle="dropdown">
                                                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <circle fill="#000000" cx="5" cy="12" r="2" />
                                                        <circle fill="#000000" cx="12" cy="12" r="2" />
                                                        <circle fill="#000000" cx="19" cy="12" r="2" />
                                                    </g>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '">Lihat
                                                    Detail</a>
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '/edit">Edit</a>
                                                <form action="/pemeliharaan/' . $ma->ID . '" method="post">
                                                    ' . method_field("delete") . '
                                                    ' . csrf_field() . '
                                                    <button class="dropdown-item"
                                                        onclick="return confirm("are you sure?")">Hapus</button>
                                                </form>
                                            </div>
                                        </div>';

                $a = array(
                    'KodeBarang' => '<a href="/inventory-detail/' . $ma->KodeBarang . '">' . $ma->KodeBarang . '</a>',
                    'NamaBarang' => $ma->inventory->NamaBarang,
                    'Lokasi' => $ma->inventory->room->Ruangan,
                    'TanggalMulai' => $ma->TanggalMulai->format('d-m-Y'),
                    'TanggalSelesai' => $TanggalSelesai,
                    'Status' => $status,
                    'act' => $act,
                );
                array_push($arr, $a);
            }
        } elseif ($bulan != 0 && $tahun == 0) {
            foreach ($main as $ma) {
                if ($ma->TanggalMulai->format('m') == $bulan) {
                    if ($ma->TanggalSelesai) {
                        if (strtotime($ma->TanggalSelesai) <= time()) {
                            $status = '<span class="badge light badge-primary">Finished</span>';
                        } else {
                            $status = '<span class="badge light badge-success">On maintanance</span>';
                        }
                    } else {
                        $status = '<span class="badge light badge-success">On maintanance</span>';
                    }

                    if ($ma->TanggalSelesai) {
                        $TanggalSelesai = $ma->TanggalSelesai->format('d-m-Y');
                    } else {
                        $TanggalSelesai = '<span class="badge light badge-warning">Belum Selesai</span>';
                    }

                    $act =
                        '<div class="dropdown">
                                            <button type="button" class="btn btn-success light sharp"
                                                data-toggle="dropdown">
                                                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <circle fill="#000000" cx="5" cy="12" r="2" />
                                                        <circle fill="#000000" cx="12" cy="12" r="2" />
                                                        <circle fill="#000000" cx="19" cy="12" r="2" />
                                                    </g>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '">Lihat
                                                    Detail</a>
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '/edit">Edit</a>
                                                <form action="/pemeliharaan/' . $ma->ID . '" method="post">
                                                    ' . method_field("delete") . '
                                                    ' . csrf_field() . '
                                                    <button class="dropdown-item"
                                                        onclick="return confirm("are you sure?")">Hapus</button>
                                                </form>
                                            </div>
                                        </div>';

                    $a = array(
                        'KodeBarang' => '<a href="/inventory-detail/' . $ma->KodeBarang . '">' . $ma->KodeBarang . '</a>',
                        'NamaBarang' => $ma->inventory->NamaBarang,
                        'Lokasi' => $ma->inventory->room->Ruangan,
                        'TanggalMulai' => $ma->TanggalMulai->format('d-m-Y'),
                        'TanggalSelesai' => $TanggalSelesai,
                        'Status' => $status,
                        'act' => $act,
                    );
                    array_push($arr, $a);
                }
            }
        } elseif ($bulan == 0 && $tahun != 0) {
            foreach ($main as $ma) {
                if ($ma->TanggalMulai->format('Y') == $tahun) {
                    if ($ma->TanggalSelesai) {
                        if (strtotime($ma->TanggalSelesai) <= time()) {
                            $status = '<span class="badge light badge-primary">Finished</span>';
                        } else {
                            $status = '<span class="badge light badge-success">On maintanance</span>';
                        }
                    } else {
                        $status = '<span class="badge light badge-success">On maintanance</span>';
                    }

                    if ($ma->TanggalSelesai) {
                        $TanggalSelesai = $ma->TanggalSelesai->format('d-m-Y');
                    } else {
                        $TanggalSelesai = '<span class="badge light badge-warning">Belum Selesai</span>';
                    }

                    $act =
                        '<div class="dropdown">
                                            <button type="button" class="btn btn-success light sharp"
                                                data-toggle="dropdown">
                                                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <circle fill="#000000" cx="5" cy="12" r="2" />
                                                        <circle fill="#000000" cx="12" cy="12" r="2" />
                                                        <circle fill="#000000" cx="19" cy="12" r="2" />
                                                    </g>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '">Lihat
                                                    Detail</a>
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '/edit">Edit</a>
                                                <form action="/pemeliharaan/' . $ma->ID . '" method="post">
                                                    ' . method_field("delete") . '
                                                    ' . csrf_field() . '
                                                    <button class="dropdown-item"
                                                        onclick="return confirm("are you sure?")">Hapus</button>
                                                </form>
                                            </div>
                                        </div>';

                    $a = array(
                        'KodeBarang' => '<a href="/inventory-detail/' . $ma->KodeBarang . '">' . $ma->KodeBarang . '</a>',
                        'NamaBarang' => $ma->inventory->NamaBarang,
                        'Lokasi' => $ma->inventory->room->Ruangan,
                        'TanggalMulai' => $ma->TanggalMulai->format('d-m-Y'),
                        'TanggalSelesai' => $TanggalSelesai,
                        'Status' => $status,
                        'act' => $act,
                    );
                    array_push($arr, $a);
                }
            }
        } elseif ($bulan != 0 && $tahun != 0) {
            foreach ($main as $ma) {
                if ($ma->TanggalMulai->format('m') == $bulan) {
                    if ($ma->TanggalMulai->format('Y') == $tahun) {
                        if ($ma->TanggalSelesai) {
                            if (strtotime($ma->TanggalSelesai) <= time()) {
                                $status = '<span class="badge light badge-primary">Finished</span>';
                            } else {
                                $status = '<span class="badge light badge-success">On maintanance</span>';
                            }
                        } else {
                            $status = '<span class="badge light badge-success">On maintanance</span>';
                        }

                        if ($ma->TanggalSelesai) {
                            $TanggalSelesai = $ma->TanggalSelesai->format('d-m-Y');
                        } else {
                            $TanggalSelesai = '<span class="badge light badge-warning">Belum Selesai</span>';
                        }

                        $act =
                            '<div class="dropdown">
                                            <button type="button" class="btn btn-success light sharp"
                                                data-toggle="dropdown">
                                                <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <circle fill="#000000" cx="5" cy="12" r="2" />
                                                        <circle fill="#000000" cx="12" cy="12" r="2" />
                                                        <circle fill="#000000" cx="19" cy="12" r="2" />
                                                    </g>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu">
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '">Lihat
                                                    Detail</a>
                                                <a class="dropdown-item"
                                                    href="/pemeliharaan/' . $ma->ID . '/edit">Edit</a>
                                                <form action="/pemeliharaan/' . $ma->ID . '" method="post">
                                                    ' . method_field("delete") . '
                                                    ' . csrf_field() . '
                                                    <button class="dropdown-item"
                                                        onclick="return confirm("are you sure?")">Hapus</button>
                                                </form>
                                            </div>
                                        </div>';

                        $a = array(
                            'KodeBarang' => '<a href="/inventory-detail/' . $ma->KodeBarang . '">' . $ma->KodeBarang . '</a>',
                            'NamaBarang' => $ma->inventory->NamaBarang,
                            'Lokasi' => $ma->inventory->room->Ruangan,
                            'TanggalMulai' => $ma->TanggalMulai->format('d-m-Y'),
                            'TanggalSelesai' => $TanggalSelesai,
                            'Status' => $status,
                            'act' => $act,
                        );
                        array_push($arr, $a);
                    }
                }
            }
        }
        echo json_encode($arr);
    }
}
