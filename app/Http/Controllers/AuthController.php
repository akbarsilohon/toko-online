<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller {
    public function formUserDaftar(){
        return view('auth.register', [
            'title'     =>  'Daftar Akun Baru',
            'class'     =>  'register'
        ]);
    }
}
