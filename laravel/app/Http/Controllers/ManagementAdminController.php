<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Function_;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagementAdminController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.managementadmin', [
                'page_title' => 'Management Admin',
                'page_description' => 'Kelola akses admin sistem',
                'action' => 'pegawai', 
                'admins' => Employee::where('role', 'admin1')->get(),
                'fungsi' => Function_::all(), 
            ]);
        } else {
            return redirect('/page-error-403'); 
        }
    }

    public function revoke($nip)
    {
        if (Auth::user()->NIP == $nip) {
            return redirect('/management-admin')->with('fail', 'Anda tidak dapat mencabut akses admin Anda sendiri!');
        }

        $employee = Employee::where('NIP', $nip)->first();

        if ($employee) {
            $employee->role = 'employee';
            $employee->save();
            return redirect('/management-admin')->with('success', 'Akses Admin untuk ' . $employee->Nama . ' berhasil dicabut.');
        } else {
            return redirect('/management-admin')->with('fail', 'Pegawai tidak ditemukan.');
        }
    }

    public function listAdmin($fungsi)
    {
        $arr = array();
        $query = Employee::where('role', 'admin1');

        if ($fungsi != 0) {
            $query->where('KodeFungsi', $fungsi);
        }

        $admins = $query->get();

        foreach ($admins as $emp) {
            $namaFungsi = $emp->KodeFungsi ? $emp->function_->Fungsi : '-';
            $namaJabatan = $emp->KodeJabatan ? $emp->position->NamaJabatan : '-';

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
                    <div class="dropdown-menu">
                        <form action="/management-admin/' . $emp->NIP . '/revoke" method="post" id="form-revoke-' . $emp->NIP . '">
                            ' . method_field("put") . '
                            ' . csrf_field() . '
                            <button type="button" class="dropdown-item" onclick="confirmRevoke(\'' . $emp->NIP . '\')">
                                <i class="fa fa-user-times text-danger mr-2"></i>Cabut Akses
                            </button>
                        </form>
                    </div>
                </div>';

            $a = array(
                'NIP' => $emp->NIP,
                'Nama' => $emp->Nama,
                'Fungsi' => $namaFungsi,
                'Jabatan' => $namaJabatan,
                'Role' => '<span class="badge light badge-info">Admin</span>',
                'act' => $act,
            );
            
            array_push($arr, $a);
        }
        echo json_encode($arr);
    }

    // ==========================================
    // FUNGSI BARU UNTUK TAMBAH ADMIN
    // ==========================================

    public function create()
    {
        if (Auth::user()->role == 'admin1') {
            return view('admin.managementadmintambah', [
                'page_title' => 'Tambah Admin Baru',
                'page_description' => 'Angkat pegawai menjadi admin sistem',
                'action' => 'pegawai',
            ]);
        } else {
            return redirect('/page-error-403');
        }
    }

    public function searchNip($nip)
    {
        $employee = Employee::where('NIP', $nip)->first();

        if ($employee) {
            return response()->json([
                'status' => 'success',
                'data' => [
                    'NIP' => (string) $employee->NIP, 
                    'Nama' => $employee->Nama,
                    'Fungsi' => $employee->KodeFungsi ? $employee->function_->Fungsi : '-',
                    'Jabatan' => $employee->KodeJabatan ? $employee->position->NamaJabatan : '-',
                    'Role' => $employee->role
                ]
            ]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Pegawai dengan NIP tersebut tidak ditemukan.']);
        }
    }
    
    public function store(Request $request)
    {
        $request->validate(['NIP' => 'required']);
        
        $employee = Employee::where('NIP', $request->NIP)->first();
        
        if ($employee) {
            if ($employee->role == 'admin1') {
                return redirect('/management-admin/create')->with('fail', 'Pegawai ini sudah memiliki akses Admin!');
            }

            $employee->role = 'admin1';
            $employee->save();

            return redirect('/management-admin')->with('success', $employee->Nama . ' berhasil menjadi Admin!');
        }

        return redirect('/management-admin/create')->with('fail', 'Terjadi kesalahan. Pegawai tidak ditemukan.');
    }
}