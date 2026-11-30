<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Shanum Elektrik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body {
            height: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background-color: #F7F1E5;
        }
        .login-wrapper {
            position: relative;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #F7F1E5;
        }
        .login-wave {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 165%;
            height: 34vh;
            background-color: #162447;
            border-radius: 50% 50% 0 0 / 100% 100% 0 0;
            z-index: 0;
            pointer-events: none;
        }
        .login-card {
            background-color: #1b2d57;
            padding: 2.25rem 2rem;
            border-radius: 1rem;
        }
        /* Input placeholder warna krem pudar */
        .login-input::placeholder { color: rgba(247,241,229,.45); }
        /* Fokus border krem penuh */
        .login-input:focus { outline: none; border-color: #F7F1E5 !important; }
    </style>
</head>
<body class="h-full">

<div class="login-wrapper">

    {{-- ── Dekorasi pojok kanan atas: 3 bintang 4 sudut (hanya md ke atas) ── --}}
    <div class="absolute top-6 right-8 hidden md:flex items-start gap-5" style="z-index:1;">
        {{-- Bintang 1 (kecil) --}}
        <svg width="20" height="20" viewBox="0 0 40 40" fill="#EDE5D4" stroke="#DDD3BE" stroke-width="1" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 0 L23 17 L40 20 L23 23 L20 40 L17 23 L0 20 L17 17 Z"/>
        </svg>
        {{-- Bintang 2 (sedang) --}}
        <svg width="28" height="28" viewBox="0 0 40 40" fill="#EDE5D4" stroke="#DDD3BE" stroke-width="1" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 0 L23 17 L40 20 L23 23 L20 40 L17 23 L0 20 L17 17 Z"/>
        </svg>
        {{-- Bintang 3 (kecil) --}}
        <svg width="16" height="16" viewBox="0 0 40 40" fill="#EDE5D4" stroke="#DDD3BE" stroke-width="1" xmlns="http://www.w3.org/2000/svg">
            <path d="M20 0 L23 17 L40 20 L23 23 L20 40 L17 23 L0 20 L17 17 Z"/>
        </svg>
    </div>

    {{-- ── Ikon petir kiri (hanya md ke atas) ── --}}
    <div class="absolute hidden md:flex items-center justify-center" style="left:6%; bottom:28vh; z-index:2;">
        <svg width="38" height="38" fill="none" stroke="#EDE5D4" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
    </div>

    {{-- ── Ikon petir kanan (hanya md ke atas) ── --}}
    <div class="absolute hidden md:flex items-center justify-center" style="right:6%; bottom:28vh; z-index:2;">
        <svg width="38" height="38" fill="none" stroke="#EDE5D4" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
    </div>

    {{-- ── Gelombang navy di bawah ── --}}
    <div class="login-wave"></div>

    {{-- ── Kartu login ── --}}
    <div class="relative w-full px-4" style="max-width:28rem; z-index:10;">
        <div class="login-card shadow-2xl">

            {{-- Logo + nama --}}
            <div class="flex flex-col items-center mb-6">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center mb-2" style="background-color:#F7F1E5;">
                    <svg class="w-6 h-6" fill="none" stroke="#162447" stroke-width="2.2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <span class="text-xs font-semibold tracking-widest uppercase" style="color:#EDE5D4; letter-spacing:.12em;">Shanum Elektrik</span>
            </div>

            {{-- Judul --}}
            <h1 class="text-3xl font-bold text-center mb-7" style="color:#F7F1E5;">Masuk</h1>

            {{-- Flash sukses (mis. setelah logout) --}}
            @if(session('success'))
                <div class="mb-5 flex items-center gap-3 px-4 py-3 rounded-xl text-sm"
                     style="background-color:rgba(16,185,129,.15); border:1px solid rgba(16,185,129,.35); color:#6ee7b7;">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" style="margin:0;">
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <div class="relative">
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="Email"
                            class="login-input block w-full pl-5 pr-12 py-3 rounded-full text-sm"
                            style="background-color:rgba(247,241,229,.10);
                                   border:1.5px solid {{ $errors->has('email') ? '#fca5a5' : 'rgba(247,241,229,.30)' }};
                                   color:#F7F1E5;"
                        >
                        {{-- Ikon amplop --}}
                        <span class="absolute inset-y-0 right-4 flex items-center pointer-events-none" style="color:rgba(247,241,229,.5);">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                    </div>
                    @error('email')
                        <p class="mt-2 text-xs pl-2" style="color:#fecaca;">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kata sandi --}}
                <div class="mb-5">
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Kata sandi"
                            class="login-input block w-full pl-5 pr-12 py-3 rounded-full text-sm"
                            style="background-color:rgba(247,241,229,.10);
                                   border:1.5px solid rgba(247,241,229,.30);
                                   color:#F7F1E5;"
                        >
                        {{-- Tombol mata (JS biasa, tanpa Alpine) --}}
                        <button
                            type="button"
                            onclick="togglePassword()"
                            id="btn-toggle-pwd"
                            aria-label="Lihat kata sandi"
                            class="absolute inset-y-0 right-4 flex items-center cursor-pointer focus:outline-none"
                            style="color:rgba(247,241,229,.5);"
                        >
                            {{-- Ikon mata terbuka --}}
                            <svg id="icon-eye-open" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            {{-- Ikon mata tertutup --}}
                            <svg id="icon-eye-off" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" style="display:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember me + Lupa kata sandi --}}
                <div class="flex items-center justify-between mb-7">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            class="h-4 w-4 rounded"
                            style="accent-color:#F7F1E5;"
                        >
                        <span class="text-sm" style="color:rgba(247,241,229,.7);">Ingat saya</span>
                    </label>

                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm"
                           style="color:rgba(247,241,229,.6);"
                           onmouseover="this.style.color='#F7F1E5';"
                           onmouseout="this.style.color='rgba(247,241,229,.6)';">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                {{-- Tombol masuk --}}
                <button
                    type="submit"
                    class="w-full py-3 rounded-full text-sm font-bold tracking-wide cursor-pointer transition-colors"
                    style="background-color:#F7F1E5; color:#162447;"
                    onmouseover="this.style.backgroundColor='#EDE5D4';"
                    onmouseout="this.style.backgroundColor='#F7F1E5';"
                >
                    Masuk
                </button>

            </form>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    var input   = document.getElementById('password');
    var iconOn  = document.getElementById('icon-eye-open');
    var iconOff = document.getElementById('icon-eye-off');
    var btn     = document.getElementById('btn-toggle-pwd');
    if (input.type === 'password') {
        input.type       = 'text';
        iconOn.style.display  = 'none';
        iconOff.style.display = 'block';
        btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
    } else {
        input.type       = 'password';
        iconOn.style.display  = 'block';
        iconOff.style.display = 'none';
        btn.setAttribute('aria-label', 'Lihat kata sandi');
    }
}
</script>

</body>
</html>