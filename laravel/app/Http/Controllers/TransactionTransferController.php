<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransactionTransfer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionTransferController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.transfer', [
                'page_title' => 'History Pemindahan',
                'page_description' => 'Some description for the page',
                'action' => 'inventory',
                'transfer' => TransactionTransfer::all()->reverse(),
            ]);
        } else {
            return view('user.transfer', [
                'page_title' => 'History Pemindahan',
                'page_description' => 'Some description for the page',
                'action' => 'inventory',
                'transfer' => TransactionTransfer::all()->reverse(),
            ]);
        }
    }

    // public function index_1()
    // {
    //     return view('user.transfer', [
    //         'page_title' => 'History Pemindahan',
    //         'page_description' => 'Some description for the page',
    //         'action' => 'inventory',
    //         'transfer' => TransactionTransfer::all()->reverse(),
    //     ]);
    // }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransactionTransfer  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.transferdetail', [
                'page_title' => 'History Pemindahan Detail',
                'page_description' => 'Some description for the page',
                'action' => 'transfer_detail',
                'trans' => TransactionTransfer::find($id),
            ]);
        } else {
            $trans = TransactionTransfer::find($id);
            if (Auth::user()->NIP == $trans->PemilikSebelumnya || Auth::user()->NIP == $trans->PemilikBaru) {
                return view('user.transferdetail', [
                    'page_title' => 'History Pemindahan Detail',
                    'page_description' => 'Some description for the page',
                    'action' => 'transfer_detail',
                    'trans' => TransactionTransfer::find($id),
                ]);
            } else {
                return redirect('/page-error-403');
            }
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\TransactionTransfer  $inventory
     * @return \Illuminate\Http\Response
     */
    // public function show_1($id)
    // {
    //     $trans = TransactionTransfer::find($id);
    //     if (Auth::user()->NIP == $trans->PemilikSebelumnya || Auth::user()->NIP == $trans->PemilikBaru) {
    //         return view('user.transferdetail', [
    //             'page_title' => 'History Pemindahan Detail',
    //             'page_description' => 'Some description for the page',
    //             'action' => 'transfer_detail',
    //             'trans' => TransactionTransfer::find($id),
    //         ]);
    //     } else {
    //         return redirect('/page-error-403');
    //     }
    // }

    public function filepond(Request $request, $id)
    {
        $save = '';
        if ($request->hasFile('SuratTtd')) {
            if ($request->OldSuratTtd) {
                Storage::delete($request->oldSuratTtd);
            }
            $trans = TransactionTransfer::find($id);
            $file = $request->file('SuratTtd');
            $trans->SuratBastTtd = $file->storeAs('surat-bast/', $trans->NomorSurat . '-' . $trans->KodeBarang . '-' . date('Y') . '-BAST-Ttd.pdf', 'public');
            $save = $trans->save();
            return $save;
        }
        return '';
    }

    public function suratTtd($id)
    {
        return redirect('/history/' . $id)->with('success', 'Surat berhasil ditambahkan!');
    }
}
