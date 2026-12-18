<x-layouts.frontend :title="($page->hero_title ?? 'Membership Visilab') . ' - Visilab'">
    <style>
        .vmv-wrap { max-width: 72rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        .vmv-hero {
            padding: 8.5rem 0 4.5rem; text-align: center; color: #ffffff;
            background: linear-gradient(145deg, #1e1b4b 0%, #4c1d95 55%, #0f172a 100%);
        }
        .vmv-badge {
            display: inline-flex; padding: 0.4rem 1rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.78rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #e9d5ff; margin-bottom: 1rem;
        }
        .vmv-title { margin: 0 0 0.9rem; font-size: clamp(2rem, 4.2vw, 3.25rem); font-weight: 800; line-height: 1.15; }
        .vmv-sub { margin: 0 auto; max-width: 40rem; font-size: 1.02rem; line-height: 1.65; color: #ddd6fe; }

        .vmv-section { padding: 4.5rem 0; background: #ffffff; color: #0f172a; }
        html.dark .vmv-section { background: #0b1220; color: #f8fafc; }
        .vmv-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 2.5rem; align-items: center; }
        @media (min-width: 900px) { .vmv-grid { grid-template-columns: 420px minmax(0, 1fr); } }

        .vmv-flyer {
            aspect-ratio: 1080 / 1350; border-radius: 1.5rem; overflow: hidden; cursor: zoom-in;
            border: 1px solid #e2e8f0; background: #0f172a; box-shadow: 0 24px 50px -24px rgba(76, 29, 149, 0.35);
            position: relative; width: 100%; padding: 0;
        }
        html.dark .vmv-flyer { border-color: rgba(255, 255, 255, 0.12); }
        .vmv-flyer img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease; }
        .vmv-flyer:hover img { transform: scale(1.03); }

        .vmv-tag {
            display: inline-flex; padding: 0.3rem 0.85rem; border-radius: 999px;
            font-size: 0.74rem; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase;
            background: #f3e8ff; color: #7e22ce; margin-bottom: 0.85rem;
        }
        html.dark .vmv-tag { background: rgba(139, 92, 246, 0.24); color: #d8b4fe; }
        .vmv-h2 { margin: 0 0 0.75rem; font-size: clamp(1.5rem, 2.8vw, 2.1rem); font-weight: 800; letter-spacing: -0.02em; }
        .vmv-desc { margin: 0; font-size: 0.98rem; line-height: 1.65; color: #475569; }
        html.dark .vmv-desc { color: #94a3b8; }

        .vmv-list { list-style: none; padding: 0; margin: 1.5rem 0 2rem; display: flex; flex-direction: column; gap: 0.8rem; }
        .vmv-item {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.85rem 1.1rem;
            border-radius: 0.95rem; background: #f8fafc; border: 1px solid #e2e8f0; font-weight: 600; font-size: 0.94rem;
        }
        html.dark .vmv-item { background: #111c32; border-color: rgba(255, 255, 255, 0.09); color: #e2e8f0; }
        .vmv-check {
            width: 1.4rem; height: 1.4rem; border-radius: 999px; background: #ede9fe; color: #7c3aed;
            display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 800; flex-shrink: 0;
        }
        html.dark .vmv-check { background: rgba(139, 92, 246, 0.25); color: #c4b5fd; }

        .vmv-actions { display: flex; flex-wrap: wrap; gap: 0.85rem; }
        .vmv-btn-primary {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.95rem 1.75rem; border-radius: 999px;
            background: linear-gradient(135deg, #7c3aed, #db2777); color: #ffffff; font-weight: 700; text-decoration: none;
            box-shadow: 0 12px 26px -10px rgba(124, 58, 237, 0.55); transition: transform 0.2s ease;
        }
        .vmv-btn-primary:hover { transform: translateY(-2px); }
        .vmv-btn-wa {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.95rem 1.5rem; border-radius: 999px;
            background: #16a34a; color: #ffffff; font-weight: 700; text-decoration: none; transition: background 0.2s ease;
        }
        .vmv-btn-wa:hover { background: #15803d; }

        .vmv-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
    </style>

    <section class="vmv-hero">
        <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visi-academy.jpg')" tint="rgba(23, 37, 84, 0.68)" />
        <div class="vmv-wrap">
            <span class="vmv-badge">VISILAB Program</span>
            <h1 class="vmv-title">{{ $page->hero_title ?? 'Membership Visilab' }}</h1>
            <p class="vmv-sub">{{ $page->hero_description ?? 'Program keanggotaan resmi VISILAB dengan berbagai keuntungan eksklusif selama 1 tahun penuh.' }}</p>
        </div>
    </section>

    <section class="vmv-section" x-data="{ zoomOpen: false }" @keydown.escape.window="zoomOpen = false">
        <div class="vmv-wrap">
            <div class="vmv-grid">
                <button type="button" class="vmv-flyer" @click="zoomOpen = true" aria-label="Perbesar Flyer Membership Visilab">
                    <img src="{{ $flyerImage }}" alt="Flyer Membership Visilab">
                </button>

                <div>
                    <span class="vmv-tag">Program Keanggotaan</span>
                    <h2 class="vmv-h2">{{ $page->intro_title ?? 'Keuntungan Membership Visilab' }}</h2>
                    <p class="vmv-desc">{{ $page->intro_description ?? 'Nikmati diskon pelatihan PPR, webinar SKP, training center, dan referral reward bersama VISILAB.' }}</p>

                    @if(!empty($benefits))
                        <ul class="vmv-list">
                            @foreach($benefits as $benefit)
                                <li class="vmv-item">
                                    <span class="vmv-check">✓</span>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="vmv-actions">
                        <a href="{{ $registrationUrl }}" target="_blank" rel="noopener noreferrer" class="vmv-btn-primary">
                            Daftar Membership Sekarang →
                        </a>
                        <a href="https://wa.me/6289507240145?text={{ rawurlencode('Halo Admin VISILAB, saya ingin bertanya tentang Membership Visilab.') }}"
                            target="_blank" rel="noopener noreferrer" class="vmv-btn-wa">
                            Tanya Admin VISILAB
                        </a>
                    </div>
                    <div style="margin-top: 1.25rem; max-width: 26rem;">
                        <x-frontend.contact-barcode-card slot-key="visilab_admin" />
                    </div>
                </div>
            </div>
        </div>

        <div x-show="zoomOpen" x-cloak x-transition.opacity @click.self="zoomOpen = false" class="vmv-lightbox">
            <div style="position: relative; max-width: 40rem; width: 100%; text-align: center;">
                <button type="button" @click="zoomOpen = false" aria-label="Tutup"
                    style="position: absolute; top: -2.75rem; right: 0; width: 2.35rem; height: 2.35rem; border-radius: 999px; background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.22); cursor: pointer;">✕</button>
                <img src="{{ $flyerImage }}" alt="Flyer Membership Visilab" style="max-height: 85vh; max-width: 100%; margin: 0 auto; border-radius: 1rem; object-fit: contain;">
            </div>
        </div>
    </section>
</x-layouts.frontend>
