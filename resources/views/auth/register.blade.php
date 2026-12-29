@extends('layouts.auth')

@section('content')
    <div class="box_auth">
        <a href="/" class="brand_auth_uri">
            <img src="{{ get_option('logo_situs', asset('assets/image/logo-2.png')) }}" alt="{{ get_option('nama_situs', 'Toko Online') }}" class="brand_auth">
        </a>

        <form action="{{ route('register.store') }}" method="post" class="form_auth">
            @csrf
            <div class="form_group">
                <label for="name">
                    <i class="fa-regular fa-user"></i>
                </label>
                <input type="text" name="name" id="name" placeholder="Nama Lengkap..." value="{{ old('name') }}" required autofocus autocomplete="off" />
            </div>

            <div class="form_group">
                <label for="email">
                    <i class="fa-regular fa-envelope"></i>
                </label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email aktif..." required autocomplete="off" />
            </div>

            <div class="form_group">
                <label for="phone">
                    <i class="fa-brands fa-whatsapp"></i>
                </label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Nomor WhatsApp Aktif.." required autocomplete="off" />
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

            <div class="form_group useToggle">
                <label for="password_confirmation">
                    <i class="fa-solid fa-lock"></i>
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi Password..." required />
                <span class="toggleCounter">
                    <i class="fa-regular fa-eye"></i>
                </span>
            </div>

            <button type="submit" class="form_submit">
                Buat Akun
            </button>
        </form>

        <p class="auth_p">Sudah Punya akun? <a href="#">Login</a> disini.</p>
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