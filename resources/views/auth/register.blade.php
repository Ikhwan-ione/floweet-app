@extends('layouts.guest')

@section('styles')
<style>
    /* Semua style sama persis dengan login.blade.php */
    @property --angle {
        syntax: '<angle>';
        initial-value: 0deg;
        inherits: false;
    }
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background-color: #fef2f2;
    }
    .login-card {
        position: relative;
        width: 300px;
        height: 80px;
        padding: 5px;
        background: #2d2d39;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        cursor: pointer;
    }
    .login-card.is-active {
        width: 380px;
        min-height: 550px; /* Sedikit lebih tinggi untuk form register */
        cursor: default;
    }
    .login-card::after {
        content: '';
        position: absolute;
        inset: 6px;
        background: #ffffff;
        border-radius: 15px;
        z-index: 2;
    }
    .login-card::before {
        content: '';
        position: absolute;
        inset: -15px;
        background: conic-gradient(from var(--angle), #FF4D4D, #fef2f2, #FF4D4D, #fef2f2);
        animation: spin 10s linear infinite;
        filter: blur(5px);
    }
    @keyframes spin {
        100% { --angle: 360deg; }
    }
    .login-content {
        position: relative;
        z-index: 10;
    }
    .login-title-box {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 70px;
        background-color: #ffffff;
        border: 1px solid #ef4444;
        border-radius: 15px;
        color: #ef4444;
        font-size: 1.2rem;
        font-weight: bold;
        letter-spacing: 0.1em;
        transition: opacity 0.6s ease-in-out;
    }
    .login-card.is-active .login-title-box {
        opacity: 0;
        height: 0;
        overflow: hidden;
        padding: 0;
        border: none;
    }
    .login-title-box .icon {
        width: 24px;
        height: 24px;
        margin: 0 10px;
    }
    .login-form-content {
        padding: 20px;
        opacity: 0;
        transform: translateY(20px);
        visibility: hidden;
        transition: opacity 0.4s ease-in-out 0.2s, transform 0.4s ease-in-out 0.2s, visibility 0s 0.5s;
    }
    .login-card.is-active .login-form-content {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
        transition-delay: 0.2s, 0.2s, 0s;
    }
    .custom-input {
        width: 100%;
        background: #ffffff;
        border: 2px solid #ef4444;
        border-radius: 50px;
        padding: 12px 20px;
        color: black;
        font-size: 1rem;
        outline: none;
    }
    .custom-input:focus {
        border-color: #dc2626;
    }
    .custom-button {
        width: 100%;
        padding: 12px;
        border: 2px solid #ef4444;
        border-radius: 50px;
        color: white;
        font-weight: bold;
        background: linear-gradient(90deg, #ef4444, #dc2626);
        cursor: pointer;
        transition: filter 0.3s;
    }
    .custom-button:hover {
        filter: brightness(1.2);
    }
</style>
@endsection

@section('content')
<div class="login-container">
    <div id="login-card" class="login-card">
        <div class="login-content">
            <!-- Tampilan Saat Mengecil -->
            <div class="login-title-box">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
                <span>DAFTAR</span>
                <img src="{{ asset('images/logo.png') }}" alt="" class="icon w-6 h-6 object-cover">
            </div>

            <!-- Tampilan Saat Membesar -->
            <div class="login-form-content">
                <div class="text-center mb-6"><h2 class="text-2xl font-bold text-red-500">Buat Akun Floweet</h2></div>
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf
                    <!-- Name -->
                    <div>
                        <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Lengkap" class="custom-input">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <!-- Email Address -->
                    <div>
                        <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Email" class="custom-input">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <!-- Password -->
                    <div>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Kata Sandi" class="custom-input">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <!-- Confirm Password -->
                    <div>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Konfirmasi Kata Sandi" class="custom-input">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <div>
                        <button type="submit" class="custom-button">{{ __('Daftar') }}</button>
                    </div>
                    <div class="text-center text-sm">
                        <a class="underline text-red-500 hover:text-red-700" href="{{ route('login') }}">
                            {{ __('Sudah punya akun?') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Scriptnya sama persis dengan halaman login --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginCard = document.getElementById('login-card');

        function expandCard() {
            if (!loginCard.classList.contains('is-active')) {
                loginCard.classList.add('is-active');
            }
        }

        function shrinkCard() {
            const isInputFocused = loginCard.querySelector('input:focus');
            if (!isInputFocused) {
                loginCard.classList.remove('is-active');
            }
        }

        loginCard.addEventListener('click', expandCard);
        loginCard.addEventListener('mouseenter', expandCard);
        loginCard.addEventListener('mouseleave', shrinkCard);
        
        document.addEventListener('click', function(event) {
            const isClickInsideCard = loginCard.contains(event.target);
            if (!isClickInsideCard) {
                shrinkCard();
            }
        });

        const form = loginCard.querySelector('form');
        form.addEventListener('focusout', (event) => {
            if (!loginCard.contains(event.relatedTarget)) {
                shrinkCard();
            }
        });
    });
</script>
@endsection