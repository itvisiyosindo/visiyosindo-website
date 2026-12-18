<x-layouts.frontend :title="($config['title'] ?? 'Produk') . ' - ' . config('app.name')">
    @php
        $installations = array_values($config['installations'] ?? []);
        $flyers = array_values($config['flyers'] ?? []);
        $servicePoints = array_values($config['service_points'] ?? []);
        $busStationPhotos = array_values($config['bus_station_photos'] ?? []);
    @endphp

    {{-- Scoped styles (prefix vps-, no Tailwind rebuild needed on cPanel) --}}
    <style>
        .vps-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .vps-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .vps-wrap { padding: 0 2rem; } }

        .vps-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 4.5rem;
            background: linear-gradient(145deg, #0b1220 0%, #172554 55%, #0f172a 100%);
            color: #ffffff;
        }
        .vps-hero::before {
            content: ""; position: absolute; inset: 0; opacity: 0.22; pointer-events: none;
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .vps-hero-inner { text-align: center; max-width: 48rem; margin: 0 auto; }
        .vps-hero-badge {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.4rem 0.95rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;
            color: #e2e8f0; margin-bottom: 1.25rem;
        }
        .vps-hero-title {
            margin: 0 0 0.65rem; font-weight: 800; letter-spacing: -0.025em; line-height: 1.15;
            font-size: clamp(2rem, 4.2vw, 3.25rem); color: #ffffff;
        }
        .vps-hero-tagline {
            margin: 0 0 1rem; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.08em;
            text-transform: uppercase; color: #93c5fd;
        }
        .vps-hero-sub { margin: 0 auto 2rem; font-size: 1.05rem; line-height: 1.65; color: #cbd5e1; max-width: 40rem; }

        /* Flyer 4:5 (1080x1350) Grid & Modal */
        .vps-flyer-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vps-flyer-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vps-flyer-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .vps-flyer-card {
            display: flex; flex-direction: column; overflow: hidden; border-radius: 1.35rem;
            background: #ffffff; border: 1px solid #e2e8f0; cursor: pointer; text-align: left; padding: 0;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        html.dark .vps-flyer-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .vps-flyer-card:hover { transform: translateY(-4px); border-color: #93c5fd; box-shadow: 0 22px 42px -18px rgba(37, 99, 235, 0.24); }
        .vps-flyer-thumb { width: 100%; aspect-ratio: 1080 / 1350; overflow: hidden; background: #0f172a; position: relative; }
        .vps-flyer-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vps-flyer-card:hover .vps-flyer-thumb img { transform: scale(1.04); }
        .vps-flyer-body { padding: 1.05rem 1.15rem; display: flex; flex-direction: column; gap: 0.35rem; flex: 1; }
        .vps-flyer-title { margin: 0; font-size: 0.95rem; font-weight: 700; color: #0f172a; line-height: 1.35; }
        html.dark .vps-flyer-title { color: #ffffff; }
        .vps-flyer-desc { margin: 0; font-size: 0.8rem; color: #64748b; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        html.dark .vps-flyer-desc { color: #94a3b8; }
        .vps-flyer-more { margin-top: auto; padding-top: 0.65rem; font-size: 0.78rem; font-weight: 700; color: #2563eb; }
        html.dark .vps-flyer-more { color: #60a5fa; }

        .vps-flyer-modal-box {
            position: relative; width: 100%; max-width: 56rem; border-radius: 1.5rem; overflow: hidden;
            background: #ffffff; color: #0f172a; display: grid; grid-template-columns: minmax(0, 1fr);
            box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.65); max-height: 90vh; overflow-y: auto;
        }
        html.dark .vps-flyer-modal-box { background: #0f172a; color: #f8fafc; border: 1px solid rgba(255, 255, 255, 0.12); }
        @media (min-width: 768px) { .vps-flyer-modal-box { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
        .vps-flyer-modal-imgwrap { background: #0b1220; aspect-ratio: 1080 / 1350; position: relative; }
        .vps-flyer-modal-imgwrap img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; }
        .vps-flyer-modal-info { padding: 1.75rem; display: flex; flex-direction: column; justify-content: center; gap: 1rem; text-align: left; }
        .vps-flyer-wa {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            padding: 0.8rem 1.35rem; border-radius: 0.9rem; background: #16a34a; color: #ffffff;
            font-size: 0.88rem; font-weight: 700; text-decoration: none; transition: background 0.2s ease;
        }
        .vps-flyer-wa:hover { background: #15803d; }

        /* Service Points (text-only) */
        .vps-srv-list {
            max-width: 56rem; margin: 0 auto; padding: 0; list-style: none;
            display: grid; grid-template-columns: minmax(0, 1fr); gap: 0.85rem;
        }
        @media (min-width: 768px) { .vps-srv-list { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .vps-srv-item {
            display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem 1.2rem;
            border-radius: 1rem; background: #ffffff; border: 1px solid #e2e8f0;
            font-size: 0.92rem; line-height: 1.55; color: #334155; font-weight: 500;
        }
        html.dark .vps-srv-item { background: #111c32; border-color: rgba(255, 255, 255, 0.09); color: #e2e8f0; }
        .vps-srv-check {
            width: 1.35rem; height: 1.35rem; border-radius: 999px; flex-shrink: 0; margin-top: 0.1rem;
            background: #dbeafe; color: #2563eb; display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 800;
        }
        html.dark .vps-srv-check { background: rgba(59, 130, 246, 0.22); color: #93c5fd; }

        /* Segment Switcher Pills */
        .vps-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.45rem; }
        .vps-pill {
            display: inline-flex; align-items: center; padding: 0.45rem 0.9rem; border-radius: 999px;
            font-size: 0.78rem; font-weight: 700; text-decoration: none; white-space: nowrap;
            color: #e2e8f0; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            transition: background 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }
        .vps-pill:hover { background: rgba(255, 255, 255, 0.22); transform: translateY(-1px); }
        .vps-pill.is-active { background: #ffffff; color: #0f172a; border-color: #ffffff; }

        /* Sections */
        .vps-section-light { padding: 4.5rem 0; background: #ffffff; color: #0f172a; }
        html.dark .vps-section-light { background: #0b1220; color: #f8fafc; }
        .vps-section-muted { padding: 4.5rem 0; background: #f8fafc; color: #0f172a; border-top: 1px solid #e2e8f0; }
        html.dark .vps-section-muted { background: #0f172a; color: #f8fafc; border-top-color: rgba(255, 255, 255, 0.08); }

        .vps-head { text-align: center; max-width: 42rem; margin: 0 auto 3rem; }
        .vps-eyebrow {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.35rem 0.9rem; border-radius: 999px;
            font-size: 0.74rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            color: #2563eb; background: #eff6ff; border: 1px solid #dbeafe; margin-bottom: 0.85rem;
        }
        html.dark .vps-eyebrow { color: #93c5fd; background: rgba(59, 130, 246, 0.15); border-color: rgba(96, 165, 250, 0.28); }
        .vps-title { margin: 0 0 0.65rem; font-size: clamp(1.65rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -0.02em; }
        .vps-desc { margin: 0; font-size: 0.96rem; line-height: 1.6; color: #64748b; }
        html.dark .vps-desc { color: #94a3b8; }

        /* Product Cards Grid */
        .vps-prod-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .vps-prod-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vps-prod-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); } }

        .vps-prod-card {
            display: flex; flex-direction: column; overflow: hidden; border-radius: 1.35rem;
            background: #ffffff; border: 1px solid #e2e8f0;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }
        html.dark .vps-prod-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .vps-prod-card:hover { transform: translateY(-5px); border-color: #93c5fd; box-shadow: 0 22px 42px -18px rgba(37, 99, 235, 0.24); }
        .vps-prod-thumb {
            aspect-ratio: 1 / 1; background: linear-gradient(135deg, #f8fafc, #f1f5f9); overflow: hidden; position: relative;
        }
        html.dark .vps-prod-thumb { background: linear-gradient(135deg, #334155, #1e293b); }
        .vps-prod-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vps-prod-card:hover .vps-prod-thumb img { transform: scale(1.06); }
        .vps-prod-body { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
        .vps-prod-meta { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.5rem; }
        .vps-prod-cat { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #2563eb; }
        html.dark .vps-prod-cat { color: #60a5fa; }
        .vps-prod-brand { font-size: 0.72rem; font-weight: 600; color: #64748b; }
        html.dark .vps-prod-brand { color: #94a3b8; }
        .vps-prod-name {
            margin: 0 0 0.5rem; font-size: 1rem; font-weight: 700; color: #0f172a; line-height: 1.35;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        html.dark .vps-prod-name { color: #ffffff; }
        .vps-prod-short {
            margin: 0 0 1rem; font-size: 0.82rem; line-height: 1.55; color: #64748b;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        html.dark .vps-prod-short { color: #94a3b8; }
        .vps-prod-foot {
            margin-top: auto; padding-top: 0.85rem; border-top: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
        }
        html.dark .vps-prod-foot { border-top-color: rgba(255, 255, 255, 0.08); }
        .vps-prod-sku { font-size: 0.72rem; color: #94a3b8; }
        .vps-prod-link {
            font-size: 0.82rem; font-weight: 700; color: #2563eb; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.3rem;
        }
        .vps-prod-link:hover { text-decoration: underline; }
        html.dark .vps-prod-link { color: #60a5fa; }

        /* Installation Gallery Grid */
        .vps-inst-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.75rem; }
        @media (min-width: 640px) { .vps-inst-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .vps-inst-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .vps-inst-card {
            text-align: left; padding: 0; border: 1px solid #e2e8f0; border-radius: 1.35rem; overflow: hidden;
            background: #ffffff; cursor: zoom-in;
            box-shadow: 0 12px 26px -18px rgba(15, 23, 42, 0.14);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }
        html.dark .vps-inst-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .vps-inst-card:hover { transform: translateY(-4px); border-color: #93c5fd; box-shadow: 0 20px 38px -18px rgba(37, 99, 235, 0.25); }
        .vps-inst-thumb { width: 100%; aspect-ratio: 1080 / 1350; flex-shrink: 0; overflow: hidden; background: #0f172a; position: relative; }
        .vps-inst-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.45s ease; }
        .vps-inst-card:hover .vps-inst-thumb img { transform: scale(1.05); }
        .vps-inst-badge {
            position: absolute; top: 0.7rem; left: 0.7rem; padding: 0.25rem 0.65rem; border-radius: 999px;
            background: rgba(15, 23, 42, 0.78); backdrop-filter: blur(6px); color: #ffffff;
            font-size: 0.72rem; font-weight: 700; max-width: calc(100% - 1.4rem);
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .vps-inst-body { padding: 1.05rem 1.15rem; display: flex; flex-direction: column; gap: 0.3rem; }
        .vps-inst-inst { font-size: 0.8rem; font-weight: 700; color: #2563eb; }
        html.dark .vps-inst-inst { color: #60a5fa; }
        .vps-inst-cap { font-size: 0.92rem; font-weight: 700; color: #0f172a; line-height: 1.4; }
        html.dark .vps-inst-cap { color: #f1f5f9; }
        .vps-inst-loc { font-size: 0.76rem; color: #64748b; }
        html.dark .vps-inst-loc { color: #94a3b8; }

        .vps-empty {
            max-width: 36rem; margin: 0 auto; text-align: center; padding: 3rem 1.5rem;
            border-radius: 1.5rem; border: 1.5px dashed #cbd5e1; background: #f8fafc;
        }
        html.dark .vps-empty { background: rgba(15, 23, 42, 0.55); border-color: #334155; }
        .vps-empty-btn {
            display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 1.25rem;
            padding: 0.7rem 1.35rem; border-radius: 0.9rem; background: #2563eb; color: #ffffff;
            font-size: 0.85rem; font-weight: 700; text-decoration: none;
        }

        /* Lightbox */
        .vps-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .vps-lightbox-inner { position: relative; max-width: 58rem; width: 100%; text-align: center; }
        .vps-lightbox-img { max-height: 80vh; max-width: 100%; margin: 0 auto; border-radius: 1rem; object-fit: contain; }
        .vps-lightbox-close {
            position: absolute; top: -2.75rem; right: 0; background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff; border-radius: 999px;
            width: 2.35rem; height: 2.35rem; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
        }
    </style>

    {{-- Hero Section --}}
    <section class="vps-hero">
        <div class="vps-wrap">
            <div class="vps-hero-inner">
                <span class="vps-hero-badge">{{ $config['badge'] ?? 'Kategori Package' }}</span>
                <h1 class="vps-hero-title">{{ $config['title'] }}</h1>
                @if(!empty($config['tagline']))
                    <p class="vps-hero-tagline">{{ $config['tagline'] }}</p>
                @endif
                <p class="vps-hero-sub">{{ $config['subtitle'] }}</p>

                <div class="vps-pills">
                    @foreach($allSegments as $segSlug => $segMeta)
                        <a href="{{ route('products.segment', $segSlug) }}"
                            class="vps-pill {{ $segSlug === $slug ? 'is-active' : '' }}">
                            {{ $segMeta['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('products.special-offers') }}" class="vps-pill">Special Offers</a>
                    <a href="{{ route('products') }}" class="vps-pill">All Product</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 1. Space Flyer (1080 x 1350 px / rasio 4:5) --}}
    @if(count($flyers) > 0)
    <section
        class="vps-section-muted"
        x-data="{ activeFlyer: null }"
        @keydown.escape.window="activeFlyer = null"
    >
        <div class="vps-wrap">
            <div class="vps-head">
                <span class="vps-eyebrow">Flyer {{ $config['label'] ?? strtoupper($slug) }}</span>
                <h2 class="vps-title">Penawaran &amp; Flyer {{ $config['label'] ?? strtoupper($slug) }}</h2>
                <p class="vps-desc">Klik flyer untuk melihat detail produk dan menghubungi tim CRO kami.</p>
            </div>

            <div class="vps-flyer-grid">
                @foreach($flyers as $flyer)
                    <button
                        type="button"
                        class="vps-flyer-card"
                        @click="activeFlyer = @js($flyer)"
                    >
                        <div class="vps-flyer-thumb">
                            <img src="{{ $flyer['image'] }}" alt="{{ $flyer['title'] ?: 'Flyer' }}" loading="lazy" decoding="async">
                        </div>
                        <div class="vps-flyer-body">
                            @if(!empty($flyer['title']))
                                <h3 class="vps-flyer-title">{{ $flyer['title'] }}</h3>
                            @endif
                            @if(!empty($flyer['description']))
                                <p class="vps-flyer-desc">{{ $flyer['description'] }}</p>
                            @endif
                            <span class="vps-flyer-more">Detail →</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <div x-show="activeFlyer" x-cloak x-transition.opacity @click.self="activeFlyer = null" class="vps-lightbox">
            <div class="vps-flyer-modal-box" x-show="activeFlyer">
                <button type="button" @click="activeFlyer = null"
                    style="position: absolute; top: 0.75rem; right: 0.75rem; z-index: 10; width: 2.25rem; height: 2.25rem; border-radius: 999px; background: rgba(15, 23, 42, 0.7); color: #fff; border: 0; cursor: pointer;"
                    aria-label="Tutup">✕</button>
                <div class="vps-flyer-modal-imgwrap">
                    <img :src="activeFlyer?.image" :alt="activeFlyer?.title">
                </div>
                <div class="vps-flyer-modal-info">
                    <span class="vps-eyebrow" style="margin-bottom: 0; align-self: flex-start;">{{ $config['label'] ?? strtoupper($slug) }}</span>
                    <h3 style="margin: 0; font-size: 1.35rem; font-weight: 800; line-height: 1.3;" x-text="activeFlyer?.title || '{{ $config['label'] }}'"></h3>
                    <p x-show="activeFlyer?.description" x-text="activeFlyer?.description" class="vps-desc" style="white-space: pre-line;"></p>
                    <a :href="'https://wa.me/6281261457547?text=' + encodeURIComponent('Halo CRO PT Visi Yosindo Medikal, saya tertarik dengan flyer ' + (activeFlyer?.title || '{{ $config['label'] }}'))"
                        target="_blank" rel="noopener noreferrer" class="vps-flyer-wa">
                        Hubungi CRO via WhatsApp →
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- 1b. Dokumentasi Instalasi Bus Station (Klinik Package — tepat di bawah Penawaran & Flyer Klinik Package) --}}
    @if($slug === 'klinik')
    <section
        class="vps-section-light"
        style="border-top: 1px solid rgba(148, 163, 184, 0.2);"
        x-data="{ busLightboxSrc: null, busLightboxCap: '' }"
        @keydown.escape.window="busLightboxSrc = null"
    >
        <div class="vps-wrap">
            <div class="vps-head">
                <span class="vps-eyebrow">Bus Station / Mobile Station MCU</span>
                <h2 class="vps-title">{{ $config['bus_station_title'] ?? 'Dokumentasi Instalasi Bus Station' }}</h2>
                @if(!empty($config['bus_station_subtitle']))
                    <p class="vps-desc">{{ $config['bus_station_subtitle'] }}</p>
                @endif
            </div>

            @if(count($busStationPhotos) > 0)
                <div class="vps-inst-grid">
                    @foreach($busStationPhotos as $item)
                        <button
                            type="button"
                            class="vps-inst-card"
                            @click="busLightboxSrc = @js($item['image']); busLightboxCap = @js($item['caption'] ?? 'Dokumentasi Instalasi Bus Station')"
                        >
                            <div class="vps-inst-thumb">
                                <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Dokumentasi Instalasi Bus Station' }}" loading="lazy" decoding="async">
                            </div>
                            @if(!empty($item['caption']))
                                <div class="vps-inst-body">
                                    <div class="vps-inst-cap">{{ $item['caption'] }}</div>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="vps-empty">
                    <h3 style="margin: 0 0 0.45rem; font-size: 1.1rem; font-weight: 700;">Dokumentasi Instalasi Bus Station Segera Hadir</h3>
                    <p class="vps-desc">Foto dan keterangan dokumentasi instalasi Bus Station dapat ditambahkan melalui dashboard admin.</p>
                </div>
            @endif
        </div>

        <div x-show="busLightboxSrc" x-cloak x-transition.opacity @click.self="busLightboxSrc = null" class="vps-lightbox">
            <div class="vps-lightbox-inner">
                <button type="button" @click="busLightboxSrc = null" class="vps-lightbox-close" aria-label="Tutup">✕</button>
                <img :src="busLightboxSrc" :alt="busLightboxCap" class="vps-lightbox-img">
                <p x-show="busLightboxCap" x-text="busLightboxCap" style="color: #e2e8f0; font-size: 0.92rem; font-weight: 500; margin-top: 0.85rem;"></p>
            </div>
        </div>
    </section>
    @endif

    {{-- Produk Segmen --}}
    <section class="vps-section-light">
        <div class="vps-wrap">
            <div class="vps-head">
                <span class="vps-eyebrow">Katalog {{ $config['label'] ?? strtoupper($slug) }}</span>
                <h2 class="vps-title">Produk Rekomendasi {{ $config['label'] ?? strtoupper($slug) }}</h2>
                <p class="vps-desc">Pilihan perangkat medis dan radiologi yang sesuai untuk kebutuhan {{ $config['label'] ?? strtoupper($slug) }}.</p>
            </div>

            @if($products->count() > 0)
                <div class="vps-prod-grid">
                    @foreach($products as $product)
                        <div class="vps-prod-card">
                            <a href="{{ route('product.detail', $product->slug) }}" class="vps-prod-thumb">
                                <img
                                    src="{{ $product->thumbnail ? asset('storage/' . $product->thumbnail) : 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=400&h=400&fit=crop' }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </a>
                            <div class="vps-prod-body">
                                <div class="vps-prod-meta">
                                    <span class="vps-prod-cat">{{ $product->category->name ?? 'Medical Equipment' }}</span>
                                    @if($product->brand)
                                        <span class="vps-prod-brand">{{ $product->brand }}</span>
                                    @endif
                                </div>
                                <h3 class="vps-prod-name">{{ $product->name }}</h3>
                                @if($product->short_description)
                                    <p class="vps-prod-short">{{ $product->short_description }}</p>
                                @endif
                                <div class="vps-prod-foot">
                                    <span class="vps-prod-sku">{{ $product->sku ? ('SKU: ' . $product->sku) : '' }}</span>
                                    <a href="{{ route('product.detail', $product->slug) }}" class="vps-prod-link">
                                        Details <span>→</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="vps-empty">
                    <h3 style="margin: 0 0 0.45rem; font-size: 1.15rem; font-weight: 700;">Daftar Produk Segera Diperbarui</h3>
                    <p class="vps-desc">Produk pilihan untuk segmen {{ $config['label'] ?? strtoupper($slug) }} sedang disiapkan. Anda dapat menjelajahi katalog lengkap kami.</p>
                    <a href="{{ route('products') }}" class="vps-empty-btn">Lihat All Product →</a>
                </div>
            @endif
        </div>
    </section>

    {{-- 2. Service (Poin-Poin Tulisan Only) --}}
    @if(count($servicePoints) > 0)
    <section class="vps-section-light" style="border-top: 1px solid rgba(148, 163, 184, 0.2);">
        <div class="vps-wrap">
            <div class="vps-head">
                <span class="vps-eyebrow">Service</span>
                <h2 class="vps-title">{{ $config['service_title'] ?? 'Service & Dukungan' }}</h2>
            </div>
            <ul class="vps-srv-list">
                @foreach($servicePoints as $point)
                    <li class="vps-srv-item">
                        <span class="vps-srv-check">✓</span>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif

    {{-- 3. Dokumentasi Instalasi Segmen --}}
    <section
        class="vps-section-muted"
        x-data="{ lightboxSrc: null, lightboxCap: '' }"
        @keydown.escape.window="lightboxSrc = null"
    >
        <div class="vps-wrap">
            <div class="vps-head">
                <span class="vps-eyebrow">Dokumentasi Instalasi</span>
                <h2 class="vps-title">{{ $config['installation_title'] ?? ('Dokumentasi Instalasi ' . ($config['label'] ?? strtoupper($slug))) }}</h2>
                <p class="vps-desc">{{ $config['installation_subtitle'] ?? 'Dokumentasi pemasangan, uji fungsi, dan penggunaan unit di fasilitas kesehatan mitra.' }}</p>
            </div>

            @php
                $hasAnyInst = (isset($selectedInstallations) && $selectedInstallations->count() > 0) || count($installations) > 0;
            @endphp
            @if($hasAnyInst)
                <div class="vps-inst-grid">
                    @foreach(($selectedInstallations ?? collect()) as $inst)
                        @php
                            $lbText = collect([$inst->institution_name, $inst->title, $inst->location])->filter()->implode(' — ');
                        @endphp
                        <button
                            type="button"
                            class="vps-inst-card"
                            @click="lightboxSrc = @js($inst->image_url); lightboxCap = @js($lbText)"
                        >
                            <div class="vps-inst-thumb">
                                <img src="{{ $inst->image_url }}" alt="{{ $inst->institution_name ?: $inst->title }}" loading="lazy" decoding="async">
                                @if($inst->product_name)
                                    <span class="vps-inst-badge">{{ $inst->product_name }}</span>
                                @endif
                            </div>
                            <div class="vps-inst-body">
                                @if($inst->institution_name)
                                    <div class="vps-inst-inst">{{ $inst->institution_name }}</div>
                                @endif
                                <div class="vps-inst-cap">{{ $inst->title }}</div>
                                @if($inst->location)
                                    <div class="vps-inst-loc">{{ $inst->location }}</div>
                                @endif
                            </div>
                        </button>
                    @endforeach

                    @foreach($installations as $item)
                        <button
                            type="button"
                            class="vps-inst-card"
                            @click="lightboxSrc = @js($item['image']); lightboxCap = @js($item['caption'] ?? '')"
                        >
                            <div class="vps-inst-thumb">
                                <img src="{{ $item['image'] }}" alt="{{ $item['caption'] ?? 'Dokumentasi Instalasi' }}" loading="lazy" decoding="async">
                            </div>
                            @if(!empty($item['caption']))
                                <div class="vps-inst-body">
                                    <div class="vps-inst-cap">{{ $item['caption'] }}</div>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            @else
                <div class="vps-empty">
                    <h3 style="margin: 0 0 0.45rem; font-size: 1.1rem; font-weight: 700;">Dokumentasi Instalasi Segera Hadir</h3>
                    <p class="vps-desc">Foto dokumentasi instalasi untuk segmen {{ $config['label'] ?? strtoupper($slug) }} sedang ditambahkan oleh tim kami.</p>
                </div>
            @endif
        </div>

        <div x-show="lightboxSrc" x-cloak x-transition.opacity @click.self="lightboxSrc = null" class="vps-lightbox">
            <div class="vps-lightbox-inner">
                <button type="button" @click="lightboxSrc = null" class="vps-lightbox-close" aria-label="Tutup">✕</button>
                <img :src="lightboxSrc" :alt="lightboxCap" class="vps-lightbox-img">
                <p x-show="lightboxCap" x-text="lightboxCap" style="color: #e2e8f0; font-size: 0.92rem; font-weight: 500; margin-top: 0.85rem;"></p>
            </div>
        </div>
    </section>
</x-layouts.frontend>
