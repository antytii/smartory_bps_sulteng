<?php

namespace App\Http\Controllers;

use App\Models\Office;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Function_;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pegawai', [
                'page_title' => 'Pegawai',
                'page_description' => 'Some description for the page',
                'action' => 'pegawai',
                'employee' => Employee::all(),
            ]);
        } else {
            return view('user.pegawai', [
                'page_title' => 'Pegawai',
                'page_description' => 'Some description for the page',
                'action' => 'pegawai',
                'employee' => Employee::all(),
            ]);
        }
    }

    public function create()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pegawaitambah', [
                'page_title' => 'Tambah Pegawai',
                'page_description' => 'Some description for the page',
                'action' => 'pegawai_tambah',
                'employee' => Employee::all(),
                'fungsi' => Function_::all(),
                'jabatan' => Position::all(),
            ]);
        } else {
            return redirect('/page-error-404');
        }
    }

    public function store(Request $request)
    {
        $employ = new Employee;
        $employ->NIP = $request->NIP;
        $employ->Nama = $request->Nama;
        $employ->KodeWilayah = $request->KodeWilayah;
        $employ->KodeFungsi = $request->KodeFungsi;
        $employ->KodeJabatan = $request->KodeJabatan;
        $employ->JabatanFungsional = $request->JabatanFungsional; 
        $employ->Pangkat = $request->Pangkat;
        $employ->Golongan = $request->Golongan;
        $employ->NomorHP = $request->NomorHP;
        $employ->email = $request->email;
        $employ->Username = $request->Username;
        $employ->password = Hash::make($request->password);

        if ($request->file('Foto')) {
            // PERBAIKAN: Menambahkan 'public' agar bisa diakses browser
            $employ->Foto = $request->file('Foto')->storeAs('profil-picture', $request->NIP . '.jpg', 'public');
        }

        if ($request->aktif) {
            $employ->aktif = 1;
        } else {
            $employ->aktif = 0;
        }
        $employ->role = 'employee';
        $save = $employ->save();

        if ($save) {
            return redirect('/pegawai/' . $request->NIP)->with('success', 'Data pegawai berhasil diperbarui!');
        } else {
            return redirect('/pegawai/' . $request->NIP)->with('fail', 'Data pegawai gagal diperbarui!');
        }
    }

    public function edit($id)
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.pegawaiedit', [
                'page_title' => 'Edit Pegawai',
                'page_description' => 'Some description for the page',
                'action' => 'pegawai_edit',
                'employee' => Employee::find($id),
                'fungsi' => Function_::all(),
                'jabatan' => Position::all(),
                'offices' => Office::all(),
            ]);
        } else {
            return view('user.pegawaiedit', [
                'page_title' => 'Edit Pegawai',
                'page_description' => 'Some description for the page',
                'action' => 'pegawai_edit',
                'employee' => Employee::find($id),
                'fungsi' => Function_::all(),
                'jabatan' => Position::all(),
                'offices' => Office::all(),
            ]);
        }
    }

    public function update(Request $request, $nip)
    {
        $employ = Employee::find($nip);

        if ($request->menu == 'edit') {
            $employ->NIP = $request->NIP1;
            $employ->Nama = $request->Nama;

            if ($request->aktif) {
                $employ->aktif = 1;
                $employ->KodeWilayah = $request->KodeWilayah;
                $employ->KodeFungsi = $request->KodeFungsi1;
                $employ->KodeJabatan = $request->KodeJabatan;
                $employ->JabatanFungsional = $request->JabatanFungsional; 
                $employ->Pangkat = $request->Pangkat;
                $employ->Golongan = $request->Golongan;
            } else {
                $employ->aktif = 0;
            }

            $employ->NomorHP = $request->NomorHP;
            $employ->email = $request->email;
            $employ->Username = $request->Username1;
            if ($request->passwordPE) {
                $employ->password = Hash::make($request->passwordPE);
            }

            if ($request->file('Foto')) {
                if ($employ->Foto) {
                    Storage::disk('public')->delete($employ->Foto);
                }
                $employ->Foto = $request->file('Foto')->storeAs('profil-picture', $employ->NIP . '.jpg', 'public');
            }
        }

        if ($request->menu == 'disabled') {
            $employ->aktif = 0;
        }

        $save = $employ->save();

        if ($save) {
            return redirect('/pegawai/' . $employ->NIP)->with('success', 'Data pegawai berhasil diperbarui!');
        } else {
            return redirect('/pegawai/' . $employ->NIP)->with('fail', 'Data pegawai gagal diperbarui!');
        }
    }

    public function checkusername(Request $request) { /* ... isi fungsi sama ... */ }
    public function checknim(Request $request) { /* ... isi fungsi sama ... */ }
    public function checkchief(Request $request) { /* ... isi fungsi sama ... */ }
    public function confirmPegawai($nipNew) { /* ... isi fungsi sama ... */ }
    public function confirmKepala($fungsiNew) { /* ... isi fungsi sama ... */ }
    public function confirmUsername($usernameNew) { /* ... isi fungsi sama ... */ }

    public function show($nip)
    {
        $data = [
            'page_title' => 'Pegawai Detail',
            'page_description' => 'Some description for the page',
            'action' => 'pegawai_detail',
            'employ' => Employee::find($nip),
            'invent' => Inventory::where('PemilikSekarang', $nip)->get(),
        ];

        return (Auth::user()->role == 'admin1') ? view('admin.pegawaidetail', $data) : view('user.pegawaidetail', $data);
    }
}