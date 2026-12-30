@extends('layouts.auth')

@section('content')
<div class="box_auth">
    <a href="/" class="brand_auth_uri">
        <img src="{{ get_option('logo_situs', asset('assets/image/logo-2.png')) }}" alt="{{ get_option('nama_situs', 'Toko Online') }}" class="brand_auth">
    </a>

    <form action="{{ route('forgot.password.send') }}" method="post" class="form_auth">
        @csrf
        <p class="auth_p">Masukkan nomor WhatsApp yang terkait dengan akun kamu.</p>
        <div class="form_group">
            <label for="phone">
                <i class="fa-brands fa-whatsapp"></i>
            </label>
            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Nomor WhatsApp Aktif.." required autocomplete="off" autofocus />
        </div>

        <button type="submit" class="form_submit">
            Kirim Link
        </button>
    </form>
</div>
@endsection