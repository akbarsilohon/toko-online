<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller {
    public function indexDashboard(){
        return view('dashboard.index', [
            'title'             =>  'Selamat Datang',
        ]);
    }

    public function userLogout( Request $request ){
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('login')->with(
            'success',
            'Kamu berhasil logout dari akun.'
        );
    }
}
