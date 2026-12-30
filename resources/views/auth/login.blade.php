@extends('layouts.auth')

@section('content')
<div class="box_auth">
    <a href="/" class="brand_auth_uri">
        <img src="{{ get_option('logo_situs', asset('assets/image/logo-2.png')) }}" alt="{{ get_option('nama_situs', 'Toko Online') }}" class="brand_auth">
    </a>

    <form action="{{ route('login.proses') }}" method="post" class="form_auth">
        @csrf
        <div class="form_group">
            <label for="phone">
                <i class="fa-brands fa-whatsapp"></i>
            </label>
            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Nomor WhatsApp Aktif.." required autocomplete="off" autofocus />
        </div>

        <div class="form_group useToggle">
            <label for="password">
                <i class="fa-solid fa-lock"></i>
            </label>
            <input type="password" name="password" id="password" placeholder="Password..." required />
            <span class="toggleCounter">
                <i class="fa-regular fa-eye"></i>
            </span>
        </div>

        <p class="auth_p">Lupa sandi? <a href="{{ route('forgot.password') }}">Reset</a></p>

        <button type="submit" class="form_submit">
            Masuk
        </button>
    </form>

    <p class="auth_p">Belum punya akun? <a href="{{ route('register.form') }}">Daftar</a> disini.</p>
</div>
@endsection

@push('custom-js')
    <script>
        document.querySelectorAll('.useToggle').forEach(group => {
            const input = group.querySelector('input');
            const toggle = group.querySelector('.toggleCounter');

            toggle.addEventListener('click', () => {
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                toggle.innerHTML = isPassword
                    ? '<i class="fa-regular fa-eye-slash"></i>'
                    : '<i class="fa-regular fa-eye"></i>';
            });
        });
    </script>
@endpush