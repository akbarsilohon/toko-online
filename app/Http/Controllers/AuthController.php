<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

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

    // Reset password ==================================
    public function userForgotPassword(){
        return view('auth.forgot', [
            'title'     =>  'Lupa kata sandi',
            'class'     =>  'forgot'
        ]);
    }

    
    public function sendLinkResetPassword(Request $request) {
        $normalizedPhone = format_local_phone($request->input('phone'));
        $request->merge([
            'phone' => $normalizedPhone
        ]);

        $request->validate([
            'phone' => 'required|string|regex:/^[0-9]+$/|min:10|max:15|exists:users,phone',
        ], [
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'    => 'Format nomor WhatsApp tidak valid.',
            'phone.min'      => 'Nomor WhatsApp minimal 10 digit.',
            'phone.max'      => 'Nomor WhatsApp maksimal 15 digit.',
            'phone.exists'   => 'Nomor WhatsApp tidak terdaftar di sistem kami.',
        ]);

        $user = User::where('phone', $normalizedPhone)->firstOrFail();
        $token = Password::broker()->createToken($user);
        $resetUrl = route('password.reset', [
            'token' => $token,
            'phone' => $user->phone
        ]);

        $sitename = get_option('nama_situs', 'Toko Online');
        $response = Http::withHeaders([
            'Authorization' => env('FONTE_KEY')
        ])->timeout(30)->post('https://api.fonnte.com/send', [
            'target'  => $normalizedPhone,
            'message' => "Halo *{$user->name}*, ada permintaan reset password untuk akun {$sitename} kamu.\n\nSilakan klik link di bawah ini untuk mereset password:\n{$resetUrl}\n\nLink ini berlaku selama 60 menit."
        ]);

        if ($response->successful() && $response->json('status')) {
            return back()->with(
                'success',
                'Link reset password berhasil dikirim ke WhatsApp kamu!'
            );
        }

        return back()->withErrors([
            'phone' => 'Gagal mengirim pesan WhatsApp, silakan coba lagi.'
        ])->withInput($request->only('phone'));
    }

    public function resetLink(Request $request, $token, $phone){
        return view('auth.reset', [
            'title'      => 'Generate New Password',
            'class'      => 'new-pass',
            'token'      => $token,
            'phone'      => $phone
        ]);
    }

    public function updatePassword( Request $request ){
        $request->validate([
            'token'    => 'required',
            'phone'    => 'required|exists:users,phone',
            'password' => 'required|min:6|confirmed',
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal harus 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $tokenData = DB::table('password_reset_tokens')
            ->where('email', $request->phone)
            ->first();

        if (!$tokenData || !Hash::check($request->token, $tokenData->token)) {
            return back()->withErrors(['phone' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return back()->withErrors(['phone' => 'Nomor WhatsApp tidak ditemukan.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->phone)->delete();
        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login dengan password baru kamu.');
    }
}
