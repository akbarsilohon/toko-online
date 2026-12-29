<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function formUserDaftar(){
        return view('auth.register', [
            'title'     =>  'Daftar Akun Baru',
            'class'     =>  'register'
        ]);
    }

    
    public function storeNewUser(Request $request) {
        $rawPhone = $request->input('phone');
        if (empty($rawPhone)) {
            return redirect()->back()
                ->withErrors(['phone' => 'Nomor Whatsapp harus di isi'])
                ->withInput();
        }

        $formattedPhone = format_local_phone($rawPhone);
        $request->merge(['phone' => $formattedPhone]);
        $request->validate([
            'name'      => 'required|string|max:225',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'required|string|regex:/^[0-9]+$/|min:10|max:15|unique:users,phone',
            'password'  => 'required|confirmed|min:8',
        ], [
            'name.required'       => 'Nama harus di isi',
            'name.max'            => 'Panjang maksimal 225 karakter',
            'email.required'      => 'Email harus di isi',
            'email.unique'        => 'Gunakan email lain untuk buat akun',
            'email.email'         => 'Gunakan format email yang benar',
            'phone.required'      => 'Nomor Whatsapp harus di isi',
            'phone.regex'         => 'Format nomor WhatsApp harus berupa angka.',
            'phone.min'           => 'Nomor WhatsApp minimal 10 digit.',
            'phone.max'           => 'Nomor WhatsApp maksimal 15 digit.',
            'phone.unique'        => 'Nomor WhatsApp ini sudah terdaftar, silakan gunakan nomor lain.',
            'password.required'   => 'Password tidak boleh kosong',
            'password.confirmed'  => 'Password tidak cocok',
            'password.min'        => 'Password minimal 8 karakter'
        ]);

        $role = 'user';
        if (strtolower(trim($request->email)) === 'akbarsilohon@gmail.com') {
            $role = 'admin';
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $formattedPhone,
            'password' => $request->password,
            'status'   => 'active',
            'role'     => $role
        ]);

        auth()->login($user);

        $request->session()->regenerate();

        return redirect('/')->with('success', 'Registrasi berhasil, selamat datang!');
    }

    public function formUserLogni(){
        return view('auth.login', [
            'title'     =>  'User Login',
            'class'     =>  'login'
        ]);
    }

    public function formLoginProses(Request $request) {
        $request->validate([
            'phone'     => 'required|string|regex:/^[0-9]+$/|min:10|max:15',
            'password'  => 'required|string'
        ], [
            'phone.required'    => 'Nomor harus di isi',
            'phone.regex'       => 'Format nomor harus berupa angka.',
            'phone.min'         => 'Nomor minimal 10 digit.',
            'phone.max'         => 'Nomor maksimal 15 digit.',
            'password.required' => 'Password harus di isi'
        ]);

        $formattedPhone = format_local_phone($request->input('phone'));
        $credentials = [
            'phone'    => $formattedPhone,
            'password' => $request->input('password')
        ];

        if (! auth()->attempt($credentials)) {
            return redirect()->back()
                ->withErrors([
                    'phone' => 'Nomor WhatsApp atau password yang kamu masukkan salah.'
                ])
                ->withInput($request->only('phone'));
        }

        $request->session()->regenerate();
        return redirect()->intended('/');
    }
}
