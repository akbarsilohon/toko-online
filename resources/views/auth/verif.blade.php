
@extends('layouts.auth')

@section('content')
@php
    $user = auth()->user();

    $otpExpired = !$user->phone_otp
        || !$user->phone_otp_expires_at
        || $user->phone_otp_expires_at->isPast();
@endphp

<div class="box_auth">
    <a href="/" class="brand_auth_uri">
        <img
            src="{{ get_option('logo_situs', asset('assets/image/logo-2.png')) }}"
            alt="{{ get_option('nama_situs', 'Toko Online') }}"
            class="brand_auth"
        >
    </a>

    <form action="{{ route('verified.proses') }}" method="post" class="form_auth">
        @csrf

        <div class="input_grid6">
            <input type="text" name="kode_1" id="kode_1" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="one-time-code" required />
            <input type="text" name="kode_2" id="kode_2" inputmode="numeric" maxlength="1" pattern="[0-9]" required />
            <input type="text" name="kode_3" id="kode_3" inputmode="numeric" maxlength="1" pattern="[0-9]" required />
            <input type="text" name="kode_4" id="kode_4" inputmode="numeric" maxlength="1" pattern="[0-9]" required />
            <input type="text" name="kode_5" id="kode_5" inputmode="numeric" maxlength="1" pattern="[0-9]" required />
            <input type="text" name="kode_6" id="kode_6" inputmode="numeric" maxlength="1" pattern="[0-9]" required />
        </div>

        <button type="submit" class="form_submit">
            Verifikasi
        </button>
    </form>

    @if ($otpExpired)
        <div class="resend-wrapper">
            <p>Tidak menerima kode?</p>

            <form action="{{ route('verified.resend') }}" method="POST">
                @csrf
                <button type="submit" class="btn-resend">
                    Kirim Ulang OTP
                </button>
            </form>
        </div>
    @endif
</div>
@endsection

@push('custom-js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.input_grid6 input');

        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value.replace(/\D/g, '');

                if (value.length > 1) {
                    e.target.value = value.slice(-1);
                } else {
                    e.target.value = value;
                }

                if (value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();

                const pasteData = e.clipboardData.getData('text').trim();
                const numbers = pasteData.replace(/\D/g, '').split('').slice(0, inputs.length);

                numbers.forEach((num, i) => {
                    if (inputs[i]) {
                        inputs[i].value = num;
                    }
                });

                const nextIndex = Math.min(numbers.length, inputs.length - 1);
                inputs[nextIndex].focus();
            });
        });
    });
</script>
@endpush