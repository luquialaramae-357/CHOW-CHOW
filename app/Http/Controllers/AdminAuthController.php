<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAuthController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = DB::table('admin')->where('username', $request->username)->first();

        // Check if password is plain text "admin123" in DB
        if ($admin && $admin->password === strtoupper(md5($request->password))) {
            $request->session()->put('adm_id', $admin->adm_id);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid username or password');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('adm_id');
        return redirect()->route('admin.login');
    }
}

