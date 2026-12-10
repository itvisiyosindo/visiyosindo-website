<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Visi Academy - Masuk ke Akun</title>

    <!-- Fonts - Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:500,600,700,800|inter:400,500,600&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/logo/visi-academy.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/logo/visi-academy.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/logo/visi-academy.png') }}">

    <!-- Prevent FOUC -->
    <script>
        (function() {
            const darkMode = localStorage.getItem('darkMode') === 'true' ||
                (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (darkMode) document.documentElement.classList.add('dark');
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Scoped Playful Minimalist Login Styles (prefix pm-, no Tailwind rebuild needed) --}}
    <style>
        body.pm-body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f6f8fc;
            color: #0f172a;
            overflow-x: hidden;
            transition: background 0.3s ease, color 0.3s ease;
        }
        html.dark body.pm-body {
            background: #0b1120;
            color: #f8fafc;
        }

        .pm-shell {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 5.5rem 1.25rem 2.5rem;
            isolation: isolate;
        }

        /* Subtle playful dot grid */
        .pm-shell::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -2;
            pointer-events: none;
            background-image: radial-gradient(rgba(148, 163, 184, 0.38) 1.2px, transparent 1.2px);
            background-size: 26px 26px;
        }
        html.dark .pm-shell::before {
            background-image: radial-gradient(rgba(148, 163, 184, 0.16) 1.2px, transparent 1.2px);
        }

        /* Soft floating pastel shapes */
        .pm-blob {
            position: fixed;
            border-radius: 999px;
            filter: blur(56px);
            pointer-events: none;
            z-index: -1;
            opacity: 0.55;
            animation: pmFloat 10s ease-in-out infinite;
        }
        html.dark .pm-blob { opacity: 0.22; }
        .pm-blob-1 { width: 22rem; height: 22rem; top: -6rem; left: -5rem; background: #93c5fd; }
        .pm-blob-2 { width: 19rem; height: 19rem; bottom: -5rem; right: -4rem; background: #fde68a; animation-delay: -3.5s; }
        .pm-blob-3 { width: 15rem; height: 15rem; top: 42%; right: 12%; background: #a7f3d0; animation-delay: -6.5s; }

        @keyframes pmFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(12px, -16px) scale(1.05); }
        }

        /* Floating top bar */
        .pm-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 72rem;
            margin: 0 auto;
            padding: 1.15rem 1.25rem;
        }
        .pm-back-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 0.95rem;
            border-radius: 999px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #475569;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid #e2e8f0;
            backdrop-filter: blur(10px);
            text-decoration: none;
            transition: transform 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        .pm-back-pill:hover { transform: translateX(-2px); border-color: #93c5fd; color: #2563eb; }
        html.dark .pm-back-pill {
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.75);
            border-color: rgba(255, 255, 255, 0.12);
        }
        html.dark .pm-back-pill:hover { border-color: #60a5fa; color: #93c5fd; }
        .pm-back-pill svg { width: 0.95rem; height: 0.95rem; }

        .pm-theme-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.85rem;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            color: #334155;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .pm-theme-btn:hover { transform: scale(1.03); border-color: #cbd5e1; }
        html.dark .pm-theme-btn {
            background: rgba(15, 23, 42, 0.75);
            border-color: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
        }
        .pm-theme-btn svg { width: 1rem; height: 1rem; }

        /* Main playful-minimalist card */
        .pm-card-wrap {
            width: 100%;
            max-width: 26.5rem;
        }
        .pm-card {
            position: relative;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 1.85rem;
            padding: 2.25rem 2rem 2rem;
            box-shadow:
                0 24px 55px -24px rgba(15, 23, 42, 0.14),
                0 4px 12px -4px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }
        html.dark .pm-card {
            background: rgba(15, 23, 42, 0.86);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 28px 65px -24px rgba(0, 0, 0, 0.65);
        }
        /* Playful 3-tone ribbon at very top of card */
        .pm-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6 0%, #22d3ee 50%, #fbbf24 100%);
        }

        .pm-brand {
            text-align: center;
            margin-bottom: 1.75rem;
        }
        .pm-logo-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1rem;
            border-radius: 1.1rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 20px -12px rgba(37, 99, 235, 0.25);
            margin-bottom: 1.15rem;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .pm-logo-pill:hover { transform: rotate(-2deg) scale(1.04); }
        .pm-greeting {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            margin-bottom: 0.7rem;
        }
        html.dark .pm-greeting {
            background: rgba(59, 130, 246, 0.16);
            border-color: rgba(96, 165, 250, 0.28);
            color: #93c5fd;
        }
        .pm-title {
            margin: 0 0 0.4rem;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: #0f172a;
        }
        html.dark .pm-title { color: #ffffff; }
        .pm-subtitle {
            margin: 0;
            font-size: 0.84rem;
            line-height: 1.55;
            color: #64748b;
        }
        html.dark .pm-subtitle { color: #94a3b8; }

        /* Alert */
        .pm-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            padding: 0.85rem 1rem;
            border-radius: 1rem;
            margin-bottom: 1.25rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 0.82rem;
            line-height: 1.45;
        }
        html.dark .pm-alert {
            background: rgba(127, 29, 29, 0.28);
            border-color: rgba(248, 113, 113, 0.35);
            color: #fca5a5;
        }
        .pm-alert-info {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }
        html.dark .pm-alert-info {
            background: rgba(30, 58, 138, 0.3);
            border-color: rgba(96, 165, 250, 0.35);
            color: #93c5fd;
        }

        /* Form */
        .pm-form { display: flex; flex-direction: column; gap: 1.1rem; }
        .pm-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.42rem;
        }
        html.dark .pm-label { color: #cbd5e1; }
        .pm-input-wrap { position: relative; }
        .pm-input-icon {
            position: absolute;
            left: 0.95rem;
            top: 50%;
            transform: translateY(-50%);
            width: 1.1rem;
            height: 1.1rem;
            color: #94a3b8;
            pointer-events: none;
            transition: color 0.2s ease;
        }
        .pm-input-wrap:focus-within .pm-input-icon { color: #2563eb; }
        .pm-input {
            width: 100%;
            box-sizing: border-box;
            padding: 0.82rem 1rem 0.82rem 2.7rem;
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.88rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .pm-input.has-right { padding-right: 2.8rem; }
        .pm-input::placeholder { color: #94a3b8; }
        .pm-input:focus {
            background: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.14);
        }
        .pm-input.is-error { border-color: #ef4444; }
        html.dark .pm-input {
            background: rgba(30, 41, 59, 0.65);
            border-color: #334155;
            color: #f8fafc;
        }
        html.dark .pm-input:focus {
            background: #1e293b;
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.18);
        }
        .pm-eye-btn {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0.25rem;
            color: #94a3b8;
            cursor: pointer;
            display: inline-flex;
            transition: color 0.2s ease;
        }
        .pm-eye-btn:hover { color: #334155; }
        html.dark .pm-eye-btn:hover { color: #e2e8f0; }
        .pm-eye-btn svg { width: 1.15rem; height: 1.15rem; }
        .pm-field-err { margin: 0.35rem 0 0; font-size: 0.75rem; color: #ef4444; font-weight: 500; }

        .pm-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 0.1rem;
        }
        .pm-check-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }
        html.dark .pm-check-label { color: #94a3b8; }
        .pm-check {
            width: 1rem;
            height: 1rem;
            accent-color: #2563eb;
            border-radius: 0.3rem;
            cursor: pointer;
        }
        .pm-forgot {
            font-size: 0.78rem;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }
        .pm-forgot:hover { text-decoration: underline; }
        html.dark .pm-forgot { color: #60a5fa; }

        /* Playful tactile submit button */
        .pm-submit {
            width: 100%;
            margin-top: 0.35rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.9rem 1.25rem;
            border-radius: 1rem;
            border: none;
            cursor: pointer;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 55%, #06b6d4 100%);
            box-shadow: 0 12px 26px -10px rgba(37, 99, 235, 0.58);
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.2s ease, opacity 0.2s ease;
        }
        .pm-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px -10px rgba(37, 99, 235, 0.7);
        }
        .pm-submit:active:not(:disabled) { transform: scale(0.98); }
        .pm-submit:disabled { opacity: 0.7; cursor: not-allowed; }
        .pm-submit svg { width: 1.1rem; height: 1.1rem; transition: transform 0.2s ease; }
        .pm-submit:hover:not(:disabled) .pm-arrow { transform: translateX(3px); }

        .pm-note {
            margin-top: 1.35rem;
            padding-top: 1.15rem;
            border-top: 1px dashed #e2e8f0;
            text-align: center;
            font-size: 0.76rem;
            color: #64748b;
        }
        html.dark .pm-note { border-top-color: rgba(255, 255, 255, 0.1); color: #94a3b8; }

        /* Minimalist playful feature chips under card */
        .pm-chips {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1.25rem;
        }
        .pm-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.73rem;
            font-weight: 600;
            color: #475569;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid #e2e8f0;
            backdrop-filter: blur(8px);
        }
        html.dark .pm-chip {
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.65);
            border-color: rgba(255, 255, 255, 0.1);
        }
        .pm-chip-dot { width: 0.45rem; height: 0.45rem; border-radius: 999px; }

        .pm-footer {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.74rem;
            color: #94a3b8;
        }
    </style>
</head>

<body class="pm-body">
    <!-- Toast Notifications -->
    <x-toast />

    <div x-data="loginForm()" class="pm-shell">
        <!-- Soft floating pastel blobs -->
        <div class="pm-blob pm-blob-1"></div>
        <div class="pm-blob pm-blob-2"></div>
        <div class="pm-blob pm-blob-3"></div>

        <!-- Minimal Top Bar -->
        <div class="pm-topbar">
            <a href="/" class="pm-back-pill">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Beranda</span>
            </a>

            <button type="button" @click="toggleDarkMode()" class="pm-theme-btn" :aria-label="isDark ? 'Mode terang' : 'Mode gelap'">
                <svg x-show="!isDark" fill="currentColor" viewBox="0 0 20 20" style="color: #f59e0b;">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                </svg>
                <svg x-show="isDark" x-cloak fill="currentColor" viewBox="0 0 20 20" style="color: #60a5fa;">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                </svg>
                <span x-text="isDark ? 'Dark' : 'Light'"></span>
            </button>
        </div>

        <!-- Centered Playful Minimalist Card -->
        <div class="pm-card-wrap">
            <div class="pm-card">
                <div class="pm-brand">
                    <a href="/" class="pm-logo-pill" title="Visi Academy">
                        @include('student.partials.logo')
                    </a>
                    <div>
                        <span class="pm-greeting">Selamat Datang Kembali</span>
                    </div>
                    <h1 class="pm-title">Masuk ke Portal</h1>
                    <p class="pm-subtitle">
                        Satu pintu masuk untuk Member, Staff &amp; Admin Visiyosindo.
                    </p>
                </div>

                @if(session('info'))
                    <div class="pm-alert pm-alert-info">
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                <!-- Error Alert -->
                <div x-show="errors.general" x-cloak class="pm-alert">
                    <svg style="width: 1.1rem; height: 1.1rem; flex-shrink: 0; margin-top: 1px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span style="flex: 1;" x-text="errors.general"></span>
                    <button type="button" @click="errors.general = null" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0;">✕</button>
                </div>

                <!-- Login Form -->
                <form @submit.prevent="submit" class="pm-form">
                    <div>
                        <label for="email" class="pm-label">Email</label>
                        <div class="pm-input-wrap">
                            <svg class="pm-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <input
                                type="email"
                                id="email"
                                x-model="form.email"
                                :disabled="loading"
                                class="pm-input"
                                :class="errors.email && 'is-error'"
                                placeholder="nama@email.com"
                                autocomplete="email"
                            >
                        </div>
                        <p x-show="errors.email" x-cloak class="pm-field-err" x-text="errors.email"></p>
                    </div>

                    <div>
                        <label for="password" class="pm-label">Password</label>
                        <div class="pm-input-wrap">
                            <svg class="pm-input-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                x-model="form.password"
                                :disabled="loading"
                                class="pm-input has-right"
                                :class="errors.password && 'is-error'"
                                placeholder="••••••••"
                                autocomplete="current-password"
                            >
                            <button type="button" @click="showPassword = !showPassword" class="pm-eye-btn" aria-label="Tampilkan password">
                                <svg x-show="!showPassword" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" x-cloak fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <p x-show="errors.password" x-cloak class="pm-field-err" x-text="errors.password"></p>
                    </div>

                    <div class="pm-row">
                        <label class="pm-check-label">
                            <input type="checkbox" x-model="form.remember" class="pm-check">
                            <span>Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="pm-forgot">Lupa password?</a>
                    </div>

                    <button type="submit" :disabled="loading" class="pm-submit">
                        <svg x-show="loading" class="animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="loading ? 'Memproses...' : 'Masuk'"></span>
                        <svg x-show="!loading" class="pm-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                <div class="pm-note">
                    Belum punya akun? Akun Visi Academy dibuatkan oleh Admin.
                </div>
            </div>

            <!-- Minimalist playful chips -->
            <div class="pm-chips">
                <span class="pm-chip"><i class="pm-chip-dot" style="background: #3b82f6;"></i> Visi Academy</span>
                <span class="pm-chip"><i class="pm-chip-dot" style="background: #10b981;"></i> E-Sertifikat QR</span>
                <span class="pm-chip"><i class="pm-chip-dot" style="background: #f59e0b;"></i> Akses Otomatis</span>
            </div>

            <div class="pm-footer">
                &copy; 2013–{{ date('Y') }} PT Visi Yosindo Medikal
            </div>
        </div>
    </div>

    <script>
        function loginForm() {
            return {
                form: {
                    email: '',
                    password: '',
                    remember: false,
                },
                errors: {},
                loading: false,
                showPassword: false,
                isDark: document.documentElement.classList.contains('dark'),

                toggleDarkMode() {
                    this.isDark = !this.isDark;
                    localStorage.setItem('darkMode', this.isDark);
                    document.documentElement.classList.toggle('dark', this.isDark);
                },

                async submit() {
                    this.errors = {};

                    if (!this.form.email) {
                        this.errors.email = 'Email wajib diisi.';
                    } else if (!this.isValidEmail(this.form.email)) {
                        this.errors.email = 'Format email tidak valid.';
                    }

                    if (!this.form.password) {
                        this.errors.password = 'Password wajib diisi.';
                    }

                    if (Object.keys(this.errors).length > 0) {
                        return;
                    }

                    this.loading = true;

                    try {
                        const response = await fetch('{{ route('login') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            },
                            body: JSON.stringify(this.form),
                        });

                        const data = await response.json();

                        if (response.ok && data.success) {
                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: {
                                    type: 'success',
                                    title: 'Login Berhasil!',
                                    message: data.message || 'Selamat datang!',
                                    duration: 3000,
                                }
                            }));

                            setTimeout(() => {
                                window.location.href = data.redirect || '{{ route('dashboard') }}';
                            }, 800);
                        } else {
                            if (response.status === 422 && data.errors) {
                                this.errors = data.errors;
                                if (data.message) {
                                    this.errors.general = data.message;
                                }
                            } else if (response.status === 401) {
                                this.errors.general = data.message || 'Email atau password salah.';
                            } else {
                                this.errors.general = data.message || 'Terjadi kesalahan. Silakan coba lagi.';
                            }

                            window.dispatchEvent(new CustomEvent('toast', {
                                detail: {
                                    type: 'error',
                                    title: 'Login Gagal',
                                    message: this.errors.general || 'Periksa kembali email dan password Anda.',
                                    duration: 5000,
                                }
                            }));
                        }
                    } catch (error) {
                        console.error('Login error:', error);
                        this.errors.general = 'Tidak dapat terhubung ke server. Silakan coba lagi.';
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: {
                                type: 'error',
                                title: 'Koneksi Error',
                                message: this.errors.general,
                                duration: 5000,
                            }
                        }));
                    } finally {
                        this.loading = false;
                    }
                },

                isValidEmail(email) {
                    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
                }
            };
        }
    </script>
</body>

</html>
