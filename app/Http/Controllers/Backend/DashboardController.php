<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;

use App\Http\Controllers;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(){
        return view('backend/dashboard');
    }

    public function logout(Request $request)
{
    // Laravel logout
    \Auth::logout();

    // Session destroy
    $request->session()->invalidate();
    $request->session()->flush();
    $request->session()->regenerateToken();

    // Redirect to login page
    return redirect('/')->with('msg', 'Logged out successfully');
}

}
