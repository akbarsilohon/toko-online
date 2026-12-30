@extends('layouts.auth')

@section('content')
<div class="box_auth">
    <a href="/" class="brand_auth_uri">
        <img src="{{ get_option('logo_situs', asset('assets/image/logo-2.png')) }}" alt="{{ get_option('nama_situs', 'Toko Online') }}" class="brand_auth">
    </a>

    <form action="{{ route('password.update') }}" method="post" class="form_auth">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="phone" value="{{ $phone }}">

        <div class="form_group useToggle">
            <label for="password">
                <i class="fa-solid fa-lock"></i>
            </label>
            <input type="password" name="password" id="password" placeholder="Masukkan kata sandi baru..." required />
            <span class="toggleCounter">
                <i class="fa-regular fa-eye"></i>
            </span>
        </div>

        <div class="form_group useToggle">
            <label for="password_confirmation">
                <i class="fa-solid fa-lock"></i>
            </label>
            <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Konfirmasi Kata sandi baru..." required />
            <span class="toggleCounter">
                <i class="fa-regular fa-eye"></i>
            </span>
        </div>

        <button type="submit" class="form_submit">
            Reset Sandi
        </button>
    </form>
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