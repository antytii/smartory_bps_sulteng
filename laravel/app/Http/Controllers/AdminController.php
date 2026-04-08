<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.login', [
            'page_title' => 'Login',
            'page_description' => 'Some description for the page',
            'action' => 'page_login',
        ]);
    }

    public function login(Request $request)
    {
        $creds = $request->only('Username', 'password');
        if (Auth::guard('admin')->attempt($creds)) {
            return redirect()->route('admin.home');
        } else {
            return back()->with('fail', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        Auth::guard('admin')->logout();

        return redirect('/admin/login');
    }
}
