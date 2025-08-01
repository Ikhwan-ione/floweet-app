@extends('layouts.guest')

@section('styles')
<style>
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
        min-height: 450px;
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
        100% { --angle: 0deg; }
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
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l-3-3m0 0l-3 3m3-3V12" />
                </svg>
                <span>MASUK</span>
                <img src="{{ asset('images/logo.png') }}" alt="" class="icon w-6 h-6 object-cover">
            </div>

            <!-- Tampilan Saat Membesar -->
            <div class="login-form-content">
                <div class="text-center mb-6"><h2 class="text-2xl font-bold text-red-500">Masuk ke Floweet</h2></div>
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Email" class="custom-input">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <div>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Kata Sandi" class="custom-input">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                    </div>
                    <div>
                        <button type="submit" class="custom-button">
                            {{ __('Masuk') }}
                        </button>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        @if (Route::has('password.request'))
                            <a class="underline text-red-500 hover:text-red-700" href="{{ route('password.request') }}">
                                {{ __('Lupa Sandi ?') }}
                            </a>
                        @endif
                            <a class="underline text-red-500 hover:text-red-700" href="{{ route('register') }}">
                                {{ __('Daftar') }}
                            </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ============================================= --}}
{{-- ===== SCRIPT DIPERBARUI UNTUK MOBILE & DESKTOP ===== --}}
{{-- ============================================= --}}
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

        // --- LOGIKA UNTUK SEMUA PERANGKAT ---

        // 1. Logika untuk membuka kartu:
        //    - Di mobile: tap akan membuka.
        //    - Di desktop: hover akan membuka.
        loginCard.addEventListener('click', expandCard);
        loginCard.addEventListener('mouseenter', expandCard);

        // 2. Logika untuk menutup kartu:
        //    - Mouse meninggalkan area kartu (desktop).
        loginCard.addEventListener('mouseleave', shrinkCard);
        
        //    - Tap di luar area kartu (penting untuk mobile).
        document.addEventListener('click', function(event) {
            const isClickInsideCard = loginCard.contains(event.target);
            if (!isClickInsideCard) {
                shrinkCard();
            }
        });

        //    - Mencegah kartu menutup saat fokus berpindah antar input.
        const form = loginCard.querySelector('form');
        form.addEventListener('focusout', (event) => {
            if (!loginCard.contains(event.relatedTarget)) {
                shrinkCard();
            }
        });
    });
</script>
@endsection