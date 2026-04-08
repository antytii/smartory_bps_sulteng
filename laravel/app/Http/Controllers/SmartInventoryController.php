<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\Procurement;
use App\Models\TransactionNeed;
use App\Models\TransactionComplaint;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionMaintenance;
use App\Models\UsedInvent;

class SmartInventoryController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        if (Auth::user()->role == 'admin1' || Auth::user()->role == 'admin2') {
            return view('admin.home', [
                'page_title' => 'Dashboard',
                'page_description' => 'Some description for the page',
                'logo' => 'images/logo.png',
                'logoText' => 'images/logo-text.png',
                'countPermintaan' => TransactionNeed::where('Status', 1)->count(),
                'permintaan' => TransactionNeed::where('Status', 1)->get(),
                'Permintaan1' => TransactionNeed::where('Status', 2)->get(),
                'Permintaan2' => TransactionNeed::where('NIP', Auth::user()->NIP)->where('Status', '=', 1)->get(),
                'Permintaan3' => TransactionNeed::where('NIP', Auth::user()->NIP)->where('Status', '=', 2)->get(),
                'countKeluhan' => TransactionComplaint::where('Status', '!=', 3)->count(),
                'Keluhan' => TransactionComplaint::where('NIP', Auth::user()->NIP)->where('Status', '!=', 3)->get(),
                'complaint' => TransactionComplaint::where('Status', '!=', 3)->get(),
                // 'needs' => TransactionNeed::where('Status', 1)->get(),
                'countPemeliharaan1' => TransactionMaintenance::whereNull('TanggalSelesai')->count(),
                'countPemeliharaan2' => TransactionMaintenance::where('TanggalSelesai', '>', date('Y-m-d'))->count(),
                'Pemeliharaan' => TransactionMaintenance::all(),
                'Pemeliharaan1' => TransactionMaintenance::where('IdKeluhan', null)->get(),
                'Procurement' => Procurement::all(),
                'countInventory' => Inventory::count(),
                'countPegawai' => Employee::count(),
                'countRuangan' => Room::count(),
                'terpakai' => UsedInvent::all(),
                'action' => 'dashboard_1',
            ]);
        } else {
            return view('user.home', [
                'page_title' => 'Dashboard',
                'page_description' => 'Some description for the page',
                'logo' => 'images/logo.png',
                'logoText' => 'images/logo-text.png',
                'countPermintaan' => TransactionNeed::where('NIP', Auth::user()->NIP)->where('Status', '=', 1)->count(),
                'Permintaan' => TransactionNeed::where('NIP', Auth::user()->NIP)->where('Status', '=', 1)->get(),
                'Permintaan1' => TransactionNeed::where('NIP', Auth::user()->NIP)->where('Status', '=', 2)->get(),
                'countKeluhan' => TransactionComplaint::where('NIP', Auth::user()->NIP)->where('Status', '!=', 3)->count(),
                'Keluhan' => TransactionComplaint::where('NIP', Auth::user()->NIP)->where('Status', '!=', 3)->get(),
                'countInvent' => Inventory::where('PemilikSekarang', Auth::user()->NIP)->count(),
                'terpakai' => UsedInvent::all(),
                'countInventory' => Inventory::count(),
                'countPegawai' => Employee::count(),
                'action' => 'dashboard_1',
            ]);
        }
    }

    // public function dashboard_2()
    // {
    //     return view('admin.home', [
    //         'page_title' => 'Dashboard',
    //         'page_description' => 'Some description for the page',
    //         'logo' => 'images/logo.png',
    //         'logoText' => 'images/logo-text.png',
    //         'countPermintaan' => TransactionNeed::where('Status', 1)->count(),
    //         'permintaan' => TransactionNeed::where('Status', 1)->get(),
    //         'Permintaan1' => TransactionNeed::where('Status', 2)->get(),
    //         'countKeluhan' => TransactionComplaint::where('Status', '!=', 3)->count(),
    //         'complaint' => TransactionComplaint::where('Status', '!=', 3)->get(),
    //         // 'needs' => TransactionNeed::where('Status', 1)->get(),
    //         'countPemeliharaan1' => TransactionMaintenance::whereNull('TanggalSelesai')->count(),
    //         'countPemeliharaan2' => TransactionMaintenance::where('TanggalSelesai', '>', date('Y-m-d'))->count(),
    //         'Pemeliharaan' => TransactionMaintenance::all(),
    //         'Pemeliharaan1' => TransactionMaintenance::where('IdKeluhan', null)->get(),
    //         'Procurement' => Procurement::all(),
    //         'countInventory' => Inventory::count(),
    //         'countPegawai' => Employee::count(),
    //         'countRuangan' => Room::count(),
    //         'action' => 'dashboard_1',
    //     ]);
    // }

    // Page Error 400
    public function page_error_400()
    {
        $page_title = 'Page Error 400';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.error400', compact('page_title', 'page_description', 'action'));
    }

    // Page Error 403
    public function page_error_403()
    {
        $page_title = 'Page Error 403';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.error403', compact('page_title', 'page_description', 'action'));
    }

    // Page Error 404
    public function page_error_404()
    {
        $page_title = 'Page Error 404';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.error404', compact('page_title', 'page_description', 'action'));
    }

    // Page Error 500
    public function page_error_500()
    {
        $page_title = 'Page Error 500';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.error500', compact('page_title', 'page_description', 'action'));
    }

    // Page Error 503
    public function page_error_503()
    {
        $page_title = 'Page Error 503';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.error503', compact('page_title', 'page_description', 'action'));
    }

    // Page Forgot Password
    public function page_forgot_password()
    {
        $page_title = 'Page Forgot Password';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.forgot_password', compact('page_title', 'page_description', 'action'));
    }

    // Page Lock Screen
    public function page_lock_screen()
    {
        $page_title = 'Page Lock Screen';
        $page_description = 'Some description for the page';

        $action = __FUNCTION__;

        return view('page.lockscreen', compact('page_title', 'page_description', 'action'));
    }

    //     // Page Register
    //     public function page_register()
    //     {
    //         $page_title = 'Page Register';
    //         $page_description = 'Some description for the page';

    //         $action = __FUNCTION__;

    //         return view('page.register', compact('page_title', 'page_description', 'action'));
    //     }
}
