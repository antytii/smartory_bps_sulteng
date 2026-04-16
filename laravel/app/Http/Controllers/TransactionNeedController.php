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
            
            $fileName = $needs1->ID . '-permintaan.' . $file->getClientOriginalExtension();
            
            // PERBAIKAN: Gunakan storeAs pada disk 'public' agar folder 'need-dokumen' dibuat otomatis
            $path = $file->storeAs('need-dokumen', $fileName, 'public');
            
            $needs1->Dokumen = $path;
            $needs1->save();
        }

        if ($save) {
            return redirect('/kebutuhan/' . $needs1->ID)->with('success', 'permintaan barang berhasil ditambahkan');
        } else {
            return redirect('/kebutuhan/' . $needs1->ID)->with('fail', 'permintaan barang gagal ditambahkan');
        }
    }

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
                    Storage::disk('public')->delete($nd->Dokumen);
                }
                $file = $request->file('Dokumen1');
                
                $fileName = $nd->ID . '-permintaan.' . $file->getClientOriginalExtension();
                
                // PERBAIKAN: Gunakan storeAs agar folder otomatis dibuat saat update dokumen
                $path = $file->storeAs('need-dokumen', $fileName, 'public');
                $nd->Dokumen = $path;
            }
            $save = $nd->save();
        }

        if ($save) {
            return redirect('/kebutuhan/' . $nd->ID)->with('success', 'Permintaan berhasil diperbarui!');
        } else {
            return redirect('/kebutuhan/' . $nd->ID)->with('fail', 'Permintaan tidak berhasil diperbarui!');
        }
    }

    public function show_1($ID)
    {
        return view('admin.kebutuhandetail', [
            'page_title' => 'Detail Permintaan',
            'page_description' => 'Some description for the page',
            'action' => 'kebutuhan_detail',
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

    public function destroy($id)
    {
        $model = TransactionNeed::find($id);
        
        // PERBAIKAN BUG ID 0: Cek apakah model/data ditemukan sebelum mengeksekusi penghapusan
        if ($model) {
            if ($model->Dokumen) {
                Storage::disk('public')->delete($model->Dokumen);
            }
            $model->delete();
            return redirect('/kebutuhan')->with('success', 'Permintaan berhasil dihapus');
        } else {
            // Jika data ID 0 tidak terbaca oleh database, kita asumsikan error dan redirect dengan pesan
            return redirect('/kebutuhan')->with('fail', 'Gagal menghapus! Data permintaan tidak ditemukan.');
        }
    }
}