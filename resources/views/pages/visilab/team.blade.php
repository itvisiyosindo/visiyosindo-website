<x-layouts.frontend :title="($config['hero_title'] ?? 'Team Visilab') . ' - ' . config('app.name')">
    @php
        $logo = trim((string) ($config['logo'] ?? ''));
        $teamMembers = array_values($config['team_members'] ?? []);
        $certificates = array_values($config['certificates'] ?? []);
        $locations = array_values($config['locations'] ?? []);
        $speakerSlides = array_values($config['speaker_gallery'] ?? []);
        $officeSlides = array_values($config['office_gallery'] ?? []);
    @endphp

    {{-- Scoped Team Visilab styles (prefix vlt-, no Tailwind rebuild needed) --}}
    <style>
        .vlt-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .vlt-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .vlt-wrap { padding: 0 2rem; } }

        /* Hero */
        .vlt-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 5.5rem;
            background: linear-gradient(145deg, #0b1220 0%, #172554 50%, #0e7490 100%);
            color: #ffffff;
        }
        .vlt-hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0.24;
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .vlt-hero-glow-1 {
            position: absolute; top: -6rem; left: -6rem; width: 24rem; height: 24rem; border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.35) 0%, rgba(37, 99, 235, 0) 70%); pointer-events: none;
        }
        .vlt-hero-glow-2 {
            position: absolute; bottom: -8rem; right: -5rem; width: 28rem; height: 28rem; border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.32) 0%, rgba(6, 182, 212, 0) 70%); pointer-events: none;
        }
        .vlt-hero-inner { text-align: center; max-width: 52rem; margin: 0 auto; }
        .vlt-logo-box {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 1rem 1.75rem; border-radius: 1.5rem; margin-bottom: 1.75rem;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 20px 45px -16px rgba(2, 6, 23, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .vlt-logo-img { max-height: 5.5rem; max-width: 16rem; width: auto; height: auto; object-fit: contain; display: block; }
        .vlt-logo-fallback {
            display: inline-flex; align-items: center; gap: 0.7rem;
            font-weight: 900; font-size: 1.5rem; letter-spacing: 0.06em; color: #0f172a;
        }
        .vlt-logo-mark {
            width: 2.4rem; height: 2.4rem; border-radius: 0.75rem;
            background: linear-gradient(135deg, #2563eb, #06b6d4); color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 900;
        }
        .vlt-hero-title {
            margin: 0 0 1.15rem; font-weight: 800; letter-spacing: -0.025em; line-height: 1.12;
            font-size: clamp(2.15rem, 4.5vw, 3.5rem); color: #ffffff;
        }
        .vlt-hero-title span {
            background: linear-gradient(90deg, #60a5fa, #22d3ee);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .vlt-hero-sub {
            margin: 0 auto 2rem; max-width: 44rem; font-size: clamp(1rem, 1.5vw, 1.12rem);
            line-height: 1.7; color: #cbd5e1;
        }
        .vlt-hero-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.85rem; }
        .vlt-btn-primary {
            display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.85rem 1.65rem;
            border-radius: 999px; font-weight: 700; font-size: 0.92rem; text-decoration: none;
            color: #ffffff; background: linear-gradient(135deg, #2563eb, #06b6d4);
            box-shadow: 0 12px 28px -8px rgba(37, 99, 235, 0.55); transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .vlt-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 18px 32px -8px rgba(6, 182, 212, 0.55); }
        .vlt-btn-glass {
            display: inline-flex; align-items: center; gap: 0.55rem; padding: 0.85rem 1.65rem;
            border-radius: 999px; font-weight: 700; font-size: 0.92rem; text-decoration: none;
            color: #ffffff; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px); transition: background 0.2s ease, transform 0.2s ease;
        }
        .vlt-btn-glass:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }

        /* Sections */
        .vlt-sec-light { padding: 4.75rem 0; background: #ffffff; }
        .vlt-sec-muted { padding: 4.75rem 0; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        html.dark .vlt-sec-light { background: #0b1120; }
        html.dark .vlt-sec-muted { background: #0f172a; border-color: rgba(255, 255, 255, 0.06); }

        .vlt-head { text-align: center; max-width: 44rem; margin: 0 auto 3rem; }
        .vlt-eyebrow {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.32rem 0.9rem;
            border-radius: 999px; font-size: 0.74rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.08em; background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; margin-bottom: 0.9rem;
        }
        html.dark .vlt-eyebrow { background: rgba(37, 99, 235, 0.16); color: #60a5fa; border-color: rgba(96, 165, 250, 0.28); }
        .vlt-title {
            margin: 0 0 0.75rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.18;
            font-size: clamp(1.75rem, 3vw, 2.4rem); color: #0f172a;
        }
        html.dark .vlt-title { color: #ffffff; }
        .vlt-title span {
            background: linear-gradient(90deg, #2563eb, #06b6d4);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .vlt-desc { margin: 0; font-size: 0.98rem; line-height: 1.65; color: #475569; }
        html.dark .vlt-desc { color: #94a3b8; }

        /* Struktur Team */
        .vlt-team-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vlt-team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vlt-team-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .vlt-team-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.35rem; overflow: hidden;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vlt-team-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .vlt-team-card:hover { transform: translateY(-5px); border-color: #93c5fd; box-shadow: 0 20px 36px -18px rgba(37, 99, 235, 0.24); }
        .vlt-team-photo {
            aspect-ratio: 1 / 1; width: 100%; overflow: hidden;
            background: linear-gradient(155deg, #eff6ff 0%, #e2e8f0 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.45rem;
        }
        html.dark .vlt-team-photo { background: linear-gradient(155deg, #1e293b 0%, #0f172a 100%); }
        .vlt-team-photo img { width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block; transition: transform 0.45s ease; }
        .vlt-team-card:hover .vlt-team-photo img { transform: scale(1.04); }
        .vlt-team-body { padding: 1.2rem 1.1rem 1.35rem; text-align: center; }
        .vlt-team-div {
            display: inline-block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.06em; color: #0891b2; margin-bottom: 0.3rem;
        }
        html.dark .vlt-team-div { color: #22d3ee; }
        .vlt-team-name { margin: 0 0 0.4rem; font-size: 1.05rem; font-weight: 700; color: #0f172a; line-height: 1.3; }
        html.dark .vlt-team-name { color: #ffffff; }
        .vlt-team-role {
            display: inline-block; padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #dbeafe;
        }
        html.dark .vlt-team-role { color: #93c5fd; background: rgba(59, 130, 246, 0.15); border-color: rgba(96, 165, 250, 0.28); }

        /* Integrated Services Grid */
        .vlt-srv-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; }
        @media (min-width: 640px) { .vlt-srv-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vlt-srv-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vlt-srv-card {
            display: flex; flex-direction: column; justify-content: space-between; text-decoration: none;
            padding: 1.5rem; border-radius: 1.35rem; background: #ffffff; border: 1px solid #e2e8f0;
            box-shadow: 0 12px 24px -18px rgba(15, 23, 42, 0.12);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vlt-srv-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .vlt-srv-card:hover { transform: translateY(-4px); border-color: #60a5fa; box-shadow: 0 20px 36px -18px rgba(37, 99, 235, 0.24); }
        .vlt-srv-cat {
            display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; margin-bottom: 0.65rem;
        }
        html.dark .vlt-srv-cat { color: #94a3b8; }
        .vlt-srv-dot { width: 0.5rem; height: 0.5rem; border-radius: 999px; flex-shrink: 0; }
        .vlt-srv-title { margin: 0 0 0.5rem; font-size: 1.12rem; font-weight: 800; color: #0f172a; line-height: 1.3; }
        html.dark .vlt-srv-title { color: #ffffff; }
        .vlt-srv-desc { margin: 0 0 1.25rem; font-size: 0.88rem; line-height: 1.6; color: #475569; }
        html.dark .vlt-srv-desc { color: #94a3b8; }
        .vlt-srv-cta {
            display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.84rem; font-weight: 700; color: #2563eb;
        }
        html.dark .vlt-srv-cta { color: #60a5fa; }

        /* Certificates Grid */
        .vlt-cert-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vlt-cert-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vlt-cert-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vlt-cert-card {
            text-align: left; padding: 0; cursor: zoom-in; background: #ffffff;
            border: 1px solid #e2e8f0; border-radius: 1.35rem; overflow: hidden;
            box-shadow: 0 12px 24px -18px rgba(15, 23, 42, 0.12);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vlt-cert-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .vlt-cert-card:hover { transform: translateY(-4px); border-color: #60a5fa; }
        .vlt-cert-media {
            aspect-ratio: 4 / 3; width: 100%; background: #f8fafc; padding: 1rem;
            display: flex; align-items: center; justify-content: center; overflow: hidden;
        }
        html.dark .vlt-cert-media { background: #0f172a; }
        .vlt-cert-media img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; transition: transform 0.35s ease; }
        .vlt-cert-card:hover .vlt-cert-media img { transform: scale(1.04); }
        .vlt-cert-body { padding: 1rem 1.2rem 1.2rem; border-top: 1px solid #f1f5f9; }
        html.dark .vlt-cert-body { border-top-color: rgba(255, 255, 255, 0.06); }
        .vlt-cert-title { margin: 0 0 0.25rem; font-size: 0.96rem; font-weight: 700; color: #0f172a; }
        html.dark .vlt-cert-title { color: #ffffff; }
        .vlt-cert-issuer { margin: 0; font-size: 0.8rem; color: #64748b; }
        html.dark .vlt-cert-issuer { color: #94a3b8; }

        /* Lokasi & Kontak */
        .vlt-lk-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 1024px) { .vlt-lk-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .vlt-panel {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem; padding: 1.85rem;
            box-shadow: 0 14px 28px -20px rgba(15, 23, 42, 0.14);
        }
        html.dark .vlt-panel { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .vlt-panel-title { margin: 0 0 0.35rem; font-size: 1.3rem; font-weight: 800; color: #0f172a; }
        html.dark .vlt-panel-title { color: #ffffff; }
        .vlt-panel-sub { margin: 0 0 1.4rem; font-size: 0.9rem; color: #64748b; line-height: 1.55; }
        html.dark .vlt-panel-sub { color: #94a3b8; }
        .vlt-loc-item {
            padding: 1rem 1.1rem; border-radius: 1rem; background: #f8fafc; border: 1px solid #e2e8f0;
            margin-bottom: 0.85rem;
        }
        html.dark .vlt-loc-item { background: rgba(15, 23, 42, 0.65); border-color: rgba(255, 255, 255, 0.08); }
        .vlt-loc-name { font-size: 0.96rem; font-weight: 700; color: #0f172a; margin-bottom: 0.25rem; }
        html.dark .vlt-loc-name { color: #ffffff; }
        .vlt-loc-addr { font-size: 0.86rem; color: #475569; line-height: 1.55; }
        html.dark .vlt-loc-addr { color: #94a3b8; }
        .vlt-loc-map {
            display: inline-flex; align-items: center; gap: 0.35rem; margin-top: 0.55rem;
            font-size: 0.8rem; font-weight: 700; color: #2563eb; text-decoration: none;
        }
        html.dark .vlt-loc-map { color: #60a5fa; }
        .vlt-contact-row {
            display: flex; align-items: flex-start; gap: 0.9rem; padding: 0.9rem 1rem;
            border-radius: 1rem; background: #f8fafc; border: 1px solid #e2e8f0; margin-bottom: 0.8rem;
        }
        html.dark .vlt-contact-row { background: rgba(15, 23, 42, 0.65); border-color: rgba(255, 255, 255, 0.08); }
        .vlt-contact-icon {
            width: 2.4rem; height: 2.4rem; border-radius: 0.75rem; flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
            background: #eff6ff; color: #2563eb;
        }
        html.dark .vlt-contact-icon { background: rgba(37, 99, 235, 0.18); color: #60a5fa; }
        .vlt-contact-icon svg { width: 1.2rem; height: 1.2rem; }
        .vlt-contact-lbl { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .vlt-contact-val { display: block; font-size: 0.95rem; font-weight: 700; color: #0f172a; text-decoration: none; margin-top: 0.15rem; word-break: break-word; }
        html.dark .vlt-contact-val { color: #ffffff; }

        /* Galleries (Pemateri & Office) */
        .vlt-gal-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.35rem; }
        @media (min-width: 640px) { .vlt-gal-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vlt-gal-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vlt-gal-card {
            text-align: left; padding: 0; cursor: zoom-in; background: #ffffff;
            border: 1px solid #e2e8f0; border-radius: 1.25rem; overflow: hidden;
            box-shadow: 0 12px 24px -18px rgba(15, 23, 42, 0.12);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        html.dark .vlt-gal-card { background: #111c32; border-color: rgba(255, 255, 255, 0.08); box-shadow: none; }
        .vlt-gal-card:hover { transform: translateY(-4px); border-color: #60a5fa; }
        .vlt-gal-thumb { aspect-ratio: 4 / 3; width: 100%; overflow: hidden; background: #0f172a; }
        .vlt-gal-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vlt-gal-card:hover .vlt-gal-thumb img { transform: scale(1.05); }
        .vlt-gal-cap { padding: 0.9rem 1.05rem; font-size: 0.88rem; font-weight: 600; color: #0f172a; line-height: 1.4; }
        html.dark .vlt-gal-cap { color: #e2e8f0; }

        /* Empty Placeholder */
        .vlt-empty {
            max-width: 38rem; margin: 0 auto; text-align: center; padding: 2.75rem 1.5rem;
            border-radius: 1.35rem; border: 2px dashed #cbd5e1; background: #f8fafc;
        }
        html.dark .vlt-empty { background: rgba(15, 23, 42, 0.55); border-color: #334155; }
        .vlt-empty-title { margin: 0 0 0.35rem; font-size: 1rem; font-weight: 700; color: #0f172a; }
        html.dark .vlt-empty-title { color: #ffffff; }
        .vlt-empty-sub { margin: 0; font-size: 0.85rem; color: #64748b; }
        html.dark .vlt-empty-sub { color: #94a3b8; }

        /* Lightbox */
        .vlt-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .vlt-lightbox-inner { position: relative; max-width: 58rem; width: 100%; text-align: center; }
        .vlt-lightbox-img { max-height: 80vh; max-width: 100%; margin: 0 auto; border-radius: 1rem; object-fit: contain; }
        .vlt-lightbox-cap { color: #e2e8f0; margin-top: 0.85rem; font-size: 0.92rem; font-weight: 500; }
        .vlt-lightbox-close {
            position: absolute; top: -2.75rem; right: 0; background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff; border-radius: 999px;
            width: 2.35rem; height: 2.35rem; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
        }
    </style>

    <div x-data="{ lightboxSrc: null, lightboxCap: '' }" @keydown.escape.window="lightboxSrc = null">
        {{-- 1. Hero & Logo Visilab --}}
        <section class="vlt-hero">
            <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visilab.jpg')" tint="rgba(23, 37, 84, 0.68)" />
            <div class="vlt-hero-glow-1"></div>
            <div class="vlt-hero-glow-2"></div>
            <div class="vlt-wrap">
                <div class="vlt-hero-inner">
                    <div class="vlt-logo-box">
                        @if($logo !== '')
                            <img src="{{ $logo }}" alt="Logo VISILAB" class="vlt-logo-img">
                        @else
                            <span class="vlt-logo-fallback">
                                <span class="vlt-logo-mark">VL</span>
                                <span>VISILAB</span>
                            </span>
                        @endif
                    </div>

                    @php
                        $heroTitle = trim($config['hero_title'] ?? 'Team Visilab');
                        $heroWords = preg_split('/\s+/', $heroTitle);
                        $heroLast = array_pop($heroWords);
                        $heroFirst = implode(' ', $heroWords);
                    @endphp
                    <h1 class="vlt-hero-title">
                        @if($heroFirst){{ $heroFirst }} @endif<span>{{ $heroLast }}</span>
                    </h1>
                    <p class="vlt-hero-sub">
                        {{ $config['hero_subtitle'] ?? 'Laboratorium Pengujian, Kalibrasi, Proteksi Radiasi, dan Pelatihan Resmi PT Visi Yosindo Medikal.' }}
                    </p>

                    <div class="vlt-hero-actions">
                        <a href="#layanan-visilab" class="vlt-btn-primary">Jenis Pelayanan Visilab →</a>
                        <a href="#kontak-visilab" class="vlt-btn-glass">Lokasi &amp; Kontak</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Struktur Team --}}
        <section class="vlt-sec-light">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Struktur Organisasi</span>
                    <h2 class="vlt-title">Struktur <span>Team Visilab</span></h2>
                    <p class="vlt-desc">Tim profesional dan tenaga ahli pengujian, kalibrasi, serta pelatihan proteksi radiasi VISILAB.</p>
                </div>

                @if(count($teamMembers) > 0)
                    <div class="vlt-team-grid">
                        @foreach($teamMembers as $member)
                            @php $photo = trim((string) ($member['photo'] ?? '')); @endphp
                            <div class="vlt-team-card">
                                <div class="vlt-team-photo">
                                    @if($photo !== '')
                                        <img src="{{ $photo }}" alt="{{ $member['name'] }}" loading="lazy" decoding="async">
                                    @else
                                        <svg style="width: 3rem; height: 3rem; color: #94a3b8;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="vlt-team-body">
                                    @if(!empty($member['division']))
                                        <span class="vlt-team-div">{{ $member['division'] }}</span>
                                    @endif
                                    <h3 class="vlt-team-name">{{ $member['name'] }}</h3>
                                    <span class="vlt-team-role">{{ $member['title'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="vlt-empty">
                        <p class="vlt-empty-title">Struktur Team Visilab segera hadir</p>
                        <p class="vlt-empty-sub">Data struktur team dapat ditambahkan melalui Panel Admin &rarr; Team Visilab.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- 3. Jenis Pelayanan (Terintegrasi langsung ke menu layanan Visilab) --}}
        <section id="layanan-visilab" class="vlt-sec-muted">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Jenis Pelayanan</span>
                    <h2 class="vlt-title">Layanan Resmi <span>VISILAB</span></h2>
                    <p class="vlt-desc">Pilih layanan pengujian, kalibrasi, evaluasi TLD, atau program pelatihan Visi Academy yang terintegrasi langsung di bawah ini.</p>
                </div>

                <div class="vlt-srv-grid">
                    @foreach($services as $srv)
                        <a href="{{ route($srv['route']) }}" class="vlt-srv-card">
                            <div>
                                <span class="vlt-srv-cat">
                                    <span class="vlt-srv-dot" style="background: {{ $srv['accent'] }};"></span>
                                    {{ $srv['category'] }}
                                </span>
                                <h3 class="vlt-srv-title">{{ $srv['title'] }}</h3>
                                <p class="vlt-srv-desc">{{ $srv['description'] }}</p>
                            </div>
                            <span class="vlt-srv-cta">Lihat Detail Layanan <span>→</span></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 4. Sertifikat --}}
        <section class="vlt-sec-light">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Legalitas &amp; Akreditasi</span>
                    <h2 class="vlt-title">Sertifikat <span>VISILAB</span></h2>
                    <p class="vlt-desc">Sertifikasi, akreditasi, dan penunjukan resmi sebagai bukti komitmen mutu layanan pengujian dan pelatihan kami.</p>
                </div>

                @if(count($certificates) > 0)
                    <div class="vlt-cert-grid">
                        @foreach($certificates as $cert)
                            @php
                                $certCap = collect([$cert['title'] ?? '', $cert['issuer'] ?? ''])->filter()->implode(' — ');
                            @endphp
                            <button type="button" class="vlt-cert-card" @click="lightboxSrc = @js($cert['image']); lightboxCap = @js($certCap)">
                                <div class="vlt-cert-media">
                                    <img src="{{ $cert['image'] }}" alt="{{ $cert['title'] ?? 'Sertifikat Visilab' }}" loading="lazy" decoding="async">
                                </div>
                                <div class="vlt-cert-body">
                                    <h3 class="vlt-cert-title">{{ $cert['title'] ?: 'Sertifikat Visilab' }}</h3>
                                    @if(!empty($cert['issuer']))
                                        <p class="vlt-cert-issuer">{{ $cert['issuer'] }}</p>
                                    @endif
                                </div>
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="vlt-empty">
                        <p class="vlt-empty-title">Sertifikat Visilab segera hadir</p>
                        <p class="vlt-empty-sub">Unggah sertifikat resmi Visilab melalui Panel Admin &rarr; Team Visilab.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- 5. Lokasi & Kontak --}}
        <section id="kontak-visilab" class="vlt-sec-muted">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Lokasi &amp; Kontak</span>
                    <h2 class="vlt-title">Hubungi <span>VISILAB</span></h2>
                    <p class="vlt-desc">Informasi alamat laboratorium, training center, serta saluran komunikasi resmi tim VISILAB.</p>
                </div>

                <div class="vlt-lk-grid">
                    {{-- Lokasi --}}
                    <div class="vlt-panel">
                        <h3 class="vlt-panel-title">Lokasi VISILAB</h3>
                        <p class="vlt-panel-sub">Alamat operasional laboratorium pengujian, kalibrasi, dan pelatihan.</p>

                        @forelse($locations as $loc)
                            <div class="vlt-loc-item">
                                <div class="vlt-loc-name">{{ $loc['label'] }}</div>
                                @if(!empty($loc['address']))
                                    <div class="vlt-loc-addr">{{ $loc['address'] }}</div>
                                @endif
                                @if(!empty($loc['maps_url']))
                                    <a href="{{ $loc['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="vlt-loc-map">
                                        Buka di Google Maps →
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="vlt-empty-sub">Alamat belum ditambahkan.</p>
                        @endforelse
                    </div>

                    {{-- Kontak --}}
                    <div class="vlt-panel">
                        <h3 class="vlt-panel-title">Kontak Resmi</h3>
                        <p class="vlt-panel-sub">Konsultasi jadwal pengujian, kalibrasi, TLD, maupun pendaftaran pelatihan.</p>

                        <div class="vlt-contact-row">
                            <div class="vlt-contact-icon">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <div class="vlt-contact-lbl">Email</div>
                                <a href="mailto:{{ $config['contact_email'] ?? 'visilab@visiyosindo.com' }}" class="vlt-contact-val">
                                    {{ $config['contact_email'] ?? 'visilab@visiyosindo.com' }}
                                </a>
                            </div>
                        </div>

                        <div class="vlt-contact-row">
                            <div class="vlt-contact-icon" style="background: #ecfdf5; color: #059669;">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <div class="vlt-contact-lbl">WhatsApp VISILAB</div>
                                <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="vlt-contact-val" style="color: #059669;">
                                    {{ $config['contact_whatsapp'] ?? '+62 895-0724-0145' }}
                                </a>
                                @if(!empty($config['contact_phone']))
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $config['contact_phone']) }}" class="vlt-contact-val" style="font-size: 0.85rem; font-weight: 600; margin-top: 0.2rem;">
                                        Telp: {{ $config['contact_phone'] }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if(!empty($config['operational_hours']))
                            <div class="vlt-contact-row" style="margin-bottom: 0;">
                                <div class="vlt-contact-icon" style="background: #f5f3ff; color: #7c3aed;">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <div class="vlt-contact-lbl">Jam Operasional</div>
                                    <span class="vlt-contact-val">{{ $config['operational_hours'] }}</span>
                                </div>
                            </div>
                        @endif

                        <div style="margin-top: 1.25rem;">
                            <x-frontend.contact-barcode-card slot-key="visilab_admin" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. Galeri Pemateri --}}
        <section class="vlt-sec-light">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Dokumentasi Pemateri</span>
                    <h2 class="vlt-title">Galeri <span>Pemateri</span></h2>
                    <p class="vlt-desc">Dokumentasi narasumber, instruktur, dan kegiatan pemaparan materi oleh tim VISILAB &amp; Visi Academy.</p>
                </div>

                @if(count($speakerSlides) > 0)
                    <div class="vlt-gal-grid">
                        @foreach($speakerSlides as $item)
                            <button type="button" class="vlt-gal-card" @click="lightboxSrc = @js($item['image']); lightboxCap = @js($item['caption'] ?? 'Galeri Pemateri Visilab')">
                                <div class="vlt-gal-thumb">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Galeri Pemateri' }}" loading="lazy" decoding="async">
                                </div>
                                @if(!empty($item['caption']))
                                    <div class="vlt-gal-cap">{{ $item['caption'] }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="vlt-empty">
                        <p class="vlt-empty-title">Foto Galeri Pemateri segera hadir</p>
                        <p class="vlt-empty-sub">Unggah foto pemateri melalui Panel Admin &rarr; Team Visilab.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- 7. Galeri Office --}}
        <section class="vlt-sec-muted">
            <div class="vlt-wrap">
                <div class="vlt-head">
                    <span class="vlt-eyebrow">Fasilitas &amp; Ruang Kerja</span>
                    <h2 class="vlt-title">Galeri <span>Office</span></h2>
                    <p class="vlt-desc">Suasana kantor, ruang pelatihan, dan fasilitas laboratorium VISILAB.</p>
                </div>

                @if(count($officeSlides) > 0)
                    <div class="vlt-gal-grid">
                        @foreach($officeSlides as $item)
                            <button type="button" class="vlt-gal-card" @click="lightboxSrc = @js($item['image']); lightboxCap = @js($item['caption'] ?? 'Galeri Office Visilab')">
                                <div class="vlt-gal-thumb">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Galeri Office' }}" loading="lazy" decoding="async">
                                </div>
                                @if(!empty($item['caption']))
                                    <div class="vlt-gal-cap">{{ $item['caption'] }}</div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="vlt-empty">
                        <p class="vlt-empty-title">Foto Galeri Office segera hadir</p>
                        <p class="vlt-empty-sub">Unggah foto kantor &amp; laboratorium melalui Panel Admin &rarr; Team Visilab.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Shared Lightbox --}}
        <div x-show="lightboxSrc" x-cloak x-transition.opacity @click.self="lightboxSrc = null" class="vlt-lightbox">
            <div class="vlt-lightbox-inner">
                <button type="button" @click="lightboxSrc = null" class="vlt-lightbox-close" aria-label="Tutup">✕</button>
                <img :src="lightboxSrc" :alt="lightboxCap" class="vlt-lightbox-img">
                <p x-show="lightboxCap" x-text="lightboxCap" class="vlt-lightbox-cap"></p>
            </div>
        </div>
    </div>
</x-layouts.frontend>
