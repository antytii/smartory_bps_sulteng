<?php

namespace App\Http\Controllers;

use ErrorException;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Procurement;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\TransactionNeed;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kategori', [
                'page_title' => 'Kategori',
                'page_description' => 'Some description for the page',
                'categories' => Category::all(),
                'count_cat' => Category::all()->count(),
                'subcategories' => SubCategory::all(),
                // 'invent' => Inventory::select(Inventory::raw('count(*) as total'), 'KodeKategori')->groupByRaw('KodeKategori')->get(),
                'action' => 'kategori',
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
        $category = new Category;

        $category->Kategori = $request->Kategori;
        $category->save();

        $num = 1;
        foreach ($request->SubKategori as $SubKategori) {
            $subcat = new SubCategory;
            if (strlen($num) == 1) {
                $subcat->KodeSubKategori = $category->KodeKategori . '00' . $num;
            } else if (strlen($num) == 2) {
                $subcat->KodeSubKategori = $category->KodeKategori . '0' . $num;
            } else {
                $subcat->KodeSubKategori = $category->KodeKategori . $num;
            }
            $subcat->SubKategori = $SubKategori;
            $save = $subcat->save();
            $num++;
        }

        if ($save) {
            return redirect('/kategori')->with('success', 'Kategori sudah ditambahkan!');
        } else {
            return redirect('/kategori')->with('fail', 'Kategori tidak berhasil ditambahkan!');
        }
    }

    public function edit($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.kategoriedit', [
                'page_title' => 'Edit Inventory',
                'page_description' => 'Some description for the page',
                'action' => 'kategori_edit',
                'category' => Category::find($id),
                'subcategory' => SubCategory::all(),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        $category->Kategori = $request->Kategori;
        $category->save();
        $save = true;

        // $select_sk = [];
        $num = 1;
        $subcategory = SubCategory::all();
        foreach ($subcategory as $sc) {
            $KodeSub = strval($sc->KodeSubKategori);
            if (strlen($KodeSub) == 4) {
                if ($KodeSub[0] == $category->KodeKategori) {
                    $num++;
                }
            } elseif (strlen($KodeSub) == 5) {
                if (substr($KodeSub, 0, 2) == $category->KodeKategori) {
                    $num++;
                }
            }
        }

        // $save_sk = [];
        foreach ($request->SubKategori as $index => $SubKategori) {
            if ($request->KodeSubKategori[$index] == null) {
                $subcat = new SubCategory;
                if (strlen($num) == 1) {
                    $subcat->KodeSubKategori = $category->KodeKategori . '00' . $num;
                } else if (strlen($num) == 2) {
                    $subcat->KodeSubKategori = $category->KodeKategori . '0' . $num;
                } else {
                    $subcat->KodeSubKategori = $category->KodeKategori . $num;
                }
                $subcat->SubKategori = $SubKategori;
                $num++;
                $subcat->save();
            } else {
                $subcat1 = SubCategory::find($request->KodeSubKategori[$index]);
                $subcat1->SubKategori = $SubKategori;
                $subcat1->save();
                // $save_sk[] = $request->KodeSubKategori[$index];
            }
        }

        // foreach ($select_sk as $ss) {
        //     if (!in_array($ss, $save_sk)) {
        //         SubCategory::find($ss)->delete();
        //     }
        // }
        // $subcat1 = SubCategory::findOrFail('9001');
        // // $subcat1->update(['SubKategori', $SubKategori]);
        // $subcat1->SubKategori = 'help';
        // $subcat1->save();

        if ($save) {
            return redirect('/kategori')->with('success', 'Kategori sudah ditambahkan!');
        } else {
            return redirect('/kategori')->with('fail', 'Kategori tidak berhasil ditambahkan!');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $inventory
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $model = Category::find($id);
        $subcategories = SubCategory::all();
        foreach ($subcategories as $sc) {
            $str_sc = strval($sc->KodeSubKategori);
            if (strlen($str_sc) == 4) {
                if (substr($str_sc, 0, 1) == $id) {
                    $sc->delete();
                }
            } elseif (strlen($str_sc) == 5) {
                if (substr($str_sc, 0, 2) == $id) {
                    $sc->delete();
                }
            }
        }
        $save = $model->delete();

        if ($save) {
            return redirect('/kategori')->with('success', 'Pemeliharaan sudah dihapus');
        } else {
            return redirect('/kategori')->with('fail', 'Pemeliharaan tidak berhasil dihapus');
        }
    }
}
