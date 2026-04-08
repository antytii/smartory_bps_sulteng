<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Function_;
use App\Models\Procurement;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\TransactionNeed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionNeedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kebutuhan', [
                'page_title' => 'Transaksi Kebutuhan',
                'page_description' => 'Some description for the page',
                'needs' => TransactionNeed::all(),
                'action' => 'kebutuhan',
            ]);
        } else {
            return view('user.kebutuhan', [
                'page_title' => 'Permintaan',
                'page_description' => 'Some description for the page',
                'needs' => TransactionNeed::where('NIP', Auth::user()->NIP)->get(),
                'action' => 'kebutuhan',
            ]);
        }
    }

    public function create_1()
    {
        return view('admin.kebutuhantambah', [
            //"product" => Procurement::findOrFail($id),
            'page_title' => 'Tambah Kebutuhan',
            'page_description' => 'Some description for the page',
            'count_category' => Category::count(),
            'needs' => TransactionNeed::all(),
            'categories' => Category::all(),
            'employee' => Function_::all(),
            'subcategories' => SubCategory::all(),
            'action' => 'kebutuhan_tambah',

        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kebutuhantambah', [
                //"product" => Procurement::findOrFail($id),
                'page_title' => 'Tambah Kebutuhan',
                'page_description' => 'Some description for the page',
                'count_category' => Category::count(),
                'needs' => TransactionNeed::all(),
                'categories' => Category::all(),
                'employee' => Function_::all(),
                'subcategories' => SubCategory::all(),
                'action' => 'kebutuhan_tambah',
            ]);
        } else {
            return view('user.kebutuhantambah', [
                //"product" => Procurement::findOrFail($id),
                'page_title' => 'Tambah Kebutuhan',
                'page_description' => 'Some description for the page',
                'count_category' => Category::count(),
                'needs' => TransactionNeed::all(),
                'categories' => Category::all(),
                'employee' => Function_::all(),
                'subcategories' => SubCategory::all(),
                'action' => 'kebutuhan_tambah',
            ]);
        }
    }

    public function store(Request $request)
    {
        // return $request;
        $needs1 = new TransactionNeed;
        $needs1->KodeFungsi = $request->KodeFungsi;
        $needs1->KodeKategori = $request->KodeKategori1;
        $needs1->KodeSubKategori = $request->KodeSubKategori;
        $needs1->NIP = Auth::user()->NIP;
        $needs1->Alasan = $request->Alasan;
        $needs1->CatatanBarang = $request->CatatanBarang;
        $needs1->Status = 1;
        $save = $needs1->save();

        if ($request->file('Dokumen')) {
            $file = $request->file('Dokumen');
            $needs1->Dokumen = $file->storeAs('need-dokumen/', $needs1->ID . '-permintaan.pdf', 'public');
            $needs1->save();
        }

        if ($save) {
            return redirect('/kebutuhan/' . $needs1->ID)->with('success', 'permintaan barang berhasil ditambahkan');
        } else {
            return redirect('/kebutuhan/' . $needs1->ID)->with('fail', 'permintaan barang gagal ditambahkan');
        }
    }

    // public function store_1(Request $request)
    // {
    //     // return $request;
    //     $needs1 = new TransactionNeed;
    //     $needs1->KodeFungsi = $request->KodeFungsi;
    //     $needs1->KodeKategori = $request->KodeKategori1;
    //     $needs1->KodeSubKategori = $request->KodeSubKategori;
    //     $needs1->NIP = Auth::user()->NIP;
    //     $needs1->Alasan = $request->Alasan;
    //     $needs1->CatatanBarang = $request->CatatanBarang;
    //     $needs1->Status = 1;

    //     if ($request->file('Dokumen')) {
    //         $file = $request->file('Dokumen');
    //         $needs1->Dokumen = $file->storeAs('need-dokumen/', $needs1->ID . '-permintaan.pdf');
    //         // $needs1->save();
    //     }
    //     $save = $needs1->save();
    //     // return $spec;

    //     if ($save) {
    //         return redirect('/admin/kebutuhan-detail/' . $needs1->ID)->with('success', 'permintaan barang berhasil ditambahkan');
    //     } else {
    //         return redirect('/admin/kebutuhan-detail/' . $needs1->ID)->with('fail', 'permintaan barang gagal ditambahkan');
    //     }
    // }

    public function update(Request $request, $id)
    {
        if ($request->menu == 'selesai') {
            $nd = TransactionNeed::find($id);
            $nd->Status = 3;
            $save = $nd->save();
        } elseif ($request->menu == 'diterima') {
            $nd = TransactionNeed::find($id);
            $nd->Status = 2;
            $save = $nd->save();
        } elseif ($request->menu == 'ditolak') {
            $nd = TransactionNeed::find($id);
            $nd->Status = 4;
            $save = $nd->save();
        } elseif ($request->menu == 'edit') {
            $nd = TransactionNeed::find($id);
            $nd->KodeKategori = $request->KodeKategori1;
            $nd->KodeSubKategori = $request->KodeSubKategori;
            $nd->KodeFungsi = $request->KodeFungsi;
            $nd->Alasan = $request->Alasan;
            $nd->CatatanBarang = $request->CatatanBarang;
            if ($request->file('Dokumen1')) {
                if ($nd->Dokumen) {
                    Storage::delete($nd->Dokumen);
                }
                $file = $request->file('Dokumen1');
                $nd->Dokumen = $file->storeAs('need-dokumen/', $nd->ID . '-permintaan.pdf', 'public');
            }
            $save = $nd->save();
        }

        if ($save) {
            return redirect('/kebutuhan/' . $nd->ID)->with('success', 'Permintaan berhasil diperbarui!');
        } else {
            return redirect('/kebutuhan/' . $nd->ID)->with('fail', 'Permintaan tidak berhasil diperbarui!');
        }
    }

    // public function update_1(Request $request, $id)
    // {
    //     if ($request->menu == 'selesai') {
    //         $nd = TransactionNeed::find($id);
    //         $nd->Status = 3;
    //         $save = $nd->save();
    //     } elseif ($request->menu == 'diterima') {
    //         $nd = TransactionNeed::find($id);
    //         $nd->Status = 2;
    //         $save = $nd->save();
    //     } elseif ($request->menu == 'ditolak') {
    //         $nd = TransactionNeed::find($id);
    //         $nd->Status = 4;
    //         $save = $nd->save();
    //     } elseif ($request->menu == 'edit') {
    //         $nd = TransactionNeed::find($id);
    //         $nd->KodeKategori = $request->KodeKategori1;
    //         $nd->KodeSubKategori = $request->KodeSubKategori;
    //         $nd->KodeFungsi = $request->KodeFungsi;
    //         $nd->Alasan = $request->Alasan;
    //         $nd->CatatanBarang = $request->CatatanBarang;
    //         if ($request->file('Dokumen1')) {
    //             if ($nd->Dokumen) {
    //                 Storage::delete($nd->Dokumen);
    //             }
    //             // $file = $request->file('Proposal');
    //             // $request->file('Dokumen')->storeAs('need-dokumen/', $nd->ID . '-permintaan.pdf');
    //             $nd->Dokumen = $request->file('Dokumen1')->storeAs('need-dokumen/', $nd->ID . '-permintaan.pdf');
    //             // $nd->save();
    //         }
    //         $save = $nd->save();
    //     }

    //     if ($save) {
    //         return redirect('/admin/kebutuhan-detail/' . $nd->ID)->with('success', 'Permintaan berhasil diperbarui!');
    //     } else {
    //         return redirect('/admin/kebutuhan-detail/' . $nd->ID)->with('fail', 'Permintaan tidak berhasil diperbarui!');
    //     }
    // }

    public function show_1($ID)
    {
        return view('admin.kebutuhandetail', [
            'page_title' => 'Detail Permintaan',
            'page_description' => 'Some description for the page',
            'action' => 'kebutuhan_detail',
            // "maintanances" => TransactionMaintenance::all(),
            // "inventories" => Inventory::all(),
            'needs' => TransactionNeed::findOrFail($ID),
        ]);
    }

    public function show($ID)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kebutuhandetail', [
                'page_title' => 'Detail Permintaan',
                'page_description' => 'Some description for the page',
                'action' => 'kebutuhan_detail',
                'needs' => TransactionNeed::findOrFail($ID),
            ]);
        } else {
            return view('user.kebutuhandetail', [
                'page_title' => 'Detail Permintaan',
                'page_description' => 'Some description for the page',
                'action' => 'kebutuhan_detail',
                'needs' => TransactionNeed::findOrFail($ID),
            ]);
        }
    }

    public function edit($needs1)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kebutuhanedit', [
                'needs1' => TransactionNeed::find($needs1),
                'categories' => Category::all(),
                'employee' => Function_::all(),
                'subcategories' => SubCategory::all(),
                'page_title' => 'Edit Kebutuhan',
                'page_description' => 'Some description for the page',
                'action' => 'kebutuhan_edit',
            ]);
        } else {
            return view('user.kebutuhanedit', [
                'needs1' => TransactionNeed::find($needs1),
                'categories' => Category::all(),
                'employee' => Function_::all(),
                'subcategories' => SubCategory::all(),
                'page_title' => 'Edit Kebutuhan',
                'page_description' => 'Some description for the page',
                'action' => 'kebutuhan_edit',
            ]);
        }
    }

    // public function edit_1($needs1)
    // {
    //     return view('admin.kebutuhanedit', [
    //         // "product" => Procurement::findOrFail($id),
    //         //"self_need" => TransactionNeed::find($id),
    //         'needs1' => TransactionNeed::find($needs1),
    //         'categories' => Category::all(),
    //         'employee' => Function_::all(),
    //         'subcategories' => SubCategory::all(),
    //         'page_title' => 'Edit Kebutuhan',
    //         'page_description' => 'Some description for the page',
    //         'action' => 'kebutuhan_edit',
    //     ]);
    // }

    // public function detail($KodeKategori)
    // {
    //     return view('user.kebutuhandetail', [
    //         'page_title' => 'Permintaan',
    //         'page_description' => 'Some description for the page',
    //         'needs' => TransactionNeed::findOrFail($KodeKategori),
    //         'action' => 'kebutuhan_detail',
    //     ]);
    // }

    public function destroy($id)
    {

        $model = TransactionNeed::find($id);
        if ($model->Dokumen) {
            Storage::delete($model->Dokumen);
        }
        $model->delete();

        return redirect('/kebutuhan')->with('success', 'Permintaan berhasil dihapus');
    }

    // public function destroy_1($id)
    // {

    //     $model = TransactionNeed::find($id);
    //     $model->delete();
    //     if ($model->Dokumen) {
    //         Storage::delete($model->Dokumen);
    //     }
    //     return redirect('/admin/kebutuhan')->with('success', 'Permintaan berhasil dihapus');
    // }
}
