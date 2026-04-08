<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('user.login', [
            'page_title' => 'Login',
            'page_description' => 'Some description for the page',
            'action' => 'page_login',
        ]);
    }

    public function login(Request $request)
    {
        $creds = $request->only('Username', 'password');
        if (Auth::attempt($creds)) {
            // $request->session()->regenerate();
            // return redirect()->intended(config('employee.prefix'));
            return redirect()->route('user.home');
        } else {
            return back()->with('fail', 'Username atau password salah!');
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
