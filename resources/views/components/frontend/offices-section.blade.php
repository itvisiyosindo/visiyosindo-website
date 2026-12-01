@props(['offices'])
    {{-- Office Locations Section (redesigned, scoped styles prefix vo-) --}}
    <style>
        .vo-section { position: relative; overflow: hidden; padding: 5rem 0; background: #ffffff; color: #0f172a; transition: background .3s ease; }
        html.dark .vo-section { background: linear-gradient(180deg, #0b1220 0%, #080f1d 100%); color: #fff; }
        .vo-section::before {
            content: ""; position: absolute; top: -10rem; left: 50%; transform: translateX(-50%); width: 44rem; height: 44rem; border-radius: 50%; pointer-events: none;
            background: radial-gradient(circle, rgba(59, 130, 246, .08) 0%, rgba(59, 130, 246, 0) 70%);
        }
        html.dark .vo-section::before { background: radial-gradient(circle, rgba(59, 130, 246, .15) 0%, rgba(59, 130, 246, 0) 70%); }
        .vo-container { position: relative; z-index: 1; max-width: 80rem; margin: 0 auto; padding: 0 1rem; }
        .vo-head { text-align: center; max-width: 42rem; margin: 0 auto 3.5rem; }
        .vo-eyebrow {
            display: inline-flex; align-items: center; gap: .5rem; margin-bottom: 1.25rem; padding: .4rem .9rem; font-size: .78rem; font-weight: 600;
            letter-spacing: .04em; text-transform: uppercase; color: #2563eb; background: #eff6ff; border: 1px solid #dbeafe; border-radius: 999px;
        }
        html.dark .vo-eyebrow { color: #93c5fd; background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .14); }
        .vo-eyebrow i { width: .4rem; height: .4rem; border-radius: 50%; background: currentColor; }
        .vo-title { margin: 0; font-weight: 700; letter-spacing: -.025em; line-height: 1.15; font-size: clamp(1.9rem, 3.6vw, 3rem); color: #0f172a; }
        html.dark .vo-title { color: #fff; }
        .vo-title span { background: linear-gradient(90deg, #2563eb, #06b6d4); -webkit-background-clip: text; background-clip: text; color: transparent; }
        html.dark .vo-title span { background: linear-gradient(90deg, #60a5fa, #22d3ee); -webkit-background-clip: text; background-clip: text; color: transparent; }

        .vo-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        .vo-card {
            position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 2rem 1.75rem; border-radius: 1.5rem;
            background: #f8fafc; border: 1px solid #e2e8f0; box-shadow: 0 14px 34px -18px rgba(15, 23, 42, .08);
            transition: transform .45s cubic-bezier(.22, 1, .36, 1), background .4s ease, border-color .4s ease, box-shadow .4s ease;
        }
        html.dark .vo-card { background: rgba(255, 255, 255, .04); border-color: rgba(255, 255, 255, .08); box-shadow: none; }
        .vo-card:hover {
            transform: translateY(-6px); background: #ffffff; border-color: #93c5fd;
            box-shadow: 0 20px 40px -16px rgba(37, 99, 235, .2);
        }
        html.dark .vo-card:hover {
            background: rgba(255, 255, 255, .08); border-color: rgba(96, 165, 250, .4);
            box-shadow: 0 20px 40px -20px rgba(37, 99, 235, .4);
        }
        .vo-card-top { margin-bottom: 1.5rem; }
        .vo-icon-row { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .vo-icon {
            width: 3.25rem; height: 3.25rem; display: inline-flex; align-items: center; justify-content: center; border-radius: 1rem;
            color: #2563eb; background: #dbeafe; border: 1px solid #bfdbfe;
        }
        html.dark .vo-icon {
            color: #60a5fa; background: rgba(59, 130, 246, .15); border-color: rgba(96, 165, 250, .2);
        }
        .vo-icon svg { width: 1.6rem; height: 1.6rem; }
        .vo-badge-hq {
            display: inline-flex; align-items: center; gap: .35rem; padding: .3rem .75rem; border-radius: 999px;
            font-size: .72rem; font-weight: 600; letter-spacing: .03em; text-transform: uppercase;
            color: #b45309; background: #fef3c7; border: 1px solid #fde68a;
        }
        html.dark .vo-badge-hq {
            color: #fde047; background: rgba(234, 179, 8, .15); border-color: rgba(250, 204, 21, .3);
        }
        .vo-badge-hq svg { width: .8rem; height: .8rem; color: #d97706; }
        html.dark .vo-badge-hq svg { color: #facc15; }
        .vo-name { margin: 0 0 .5rem; font-size: 1.25rem; font-weight: 700; color: #0f172a; line-height: 1.3; }
        html.dark .vo-name { color: #fff; }
        .vo-addr { margin: 0; font-size: .9rem; line-height: 1.65; color: #64748b; }
        html.dark .vo-addr { color: rgba(203, 213, 225, .82); }

        .vo-contacts { display: flex; flex-direction: column; gap: .6rem; padding-top: 1.25rem; margin-top: auto; border-top: 1px solid #e2e8f0; }
        html.dark .vo-contacts { border-top-color: rgba(255, 255, 255, .08); }
        .vo-item { display: inline-flex; align-items: center; gap: .65rem; font-size: .85rem; color: #475569; text-decoration: none; transition: color .2s ease; }
        html.dark .vo-item { color: rgba(147, 197, 253, .85); }
        .vo-item:hover { color: #2563eb; }
        html.dark .vo-item:hover { color: #fff; }
        .vo-item svg { flex: 0 0 auto; width: 1rem; height: 1rem; color: #2563eb; }
        html.dark .vo-item svg { color: #60a5fa; }

        .vo-map-btn { display: flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; padding: .65rem 1rem; border-radius: .85rem; font-size: .85rem; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; text-decoration: none; transition: background .2s ease, color .2s ease, transform .2s ease; }
        .vo-map-btn svg { width: 1.05rem; height: 1.05rem; }
        .vo-map-btn:hover { background: #2563eb; color: #fff; transform: translateY(-1px); }
        html.dark .vo-map-btn { color: #93c5fd; background: rgba(59, 130, 246, .14); border-color: rgba(59, 130, 246, .3); }
        html.dark .vo-map-btn:hover { background: #2563eb; color: #fff; }

        .vo-empty { text-align: center; padding: 4rem 1rem; color: #64748b; }
        html.dark .vo-empty { color: rgba(203, 213, 225, .6); }

        @media (min-width: 640px) { .vo-container { padding: 0 1.5rem; } }
        @media (min-width: 768px) { .vo-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) {
            .vo-section { padding: 7rem 0; }
            .vo-container { padding: 0 2rem; }
            .vo-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.75rem; }
            .vo-card { padding: 2.25rem 2rem; }
        }
    </style>

    <section id="offices" class="vo-section">
        <div class="vo-container">
            {{-- Section Header --}}
            <div class="vo-head" data-gsap="fade-up">
                <span class="vo-eyebrow"><i></i> {{ __('Our Offices') }}</span>
                <h2 class="vo-title">{{ __('Where We') }} <span>{{ __('Operate') }}</span></h2>
            </div>

            {{-- Office Cards (hooks: data-gsap-stagger, data-gsap-item) --}}
            <div class="vo-grid" data-gsap-stagger="scale">
                @forelse($offices as $index => $office)
                    <div data-gsap-item style="display:flex; height:100%;">
                        <div class="vo-card" style="width:100%;">
                            <div class="vo-card-top">
                                <div class="vo-icon-row">
                                    <div class="vo-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                 d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>

                                    @if ($index === 0)
                                        <span class="vo-badge-hq">
                                            <svg fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            {{ __('Head Office') }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="vo-name">{{ $office->name }} - {{ $office->city }}</h3>
                                <p class="vo-addr">
                                    {!! nl2br(e($office->address)) !!}<br>
                                    {{ $office->city }}, {{ $office->province }}<br>
                                    Indonesia
                                </p>
                            </div>

                            {{-- Contact Info (only rendered if exists) --}}
                            @if ($office->phone || $office->email)
                                <div class="vo-contacts">
                                    @if ($office->phone)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $office->phone) }}" class="vo-item">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            <span>{{ $office->phone }}</span>
                                        </a>
                                    @endif
                                    @if ($office->email)
                                        <a href="mailto:{{ $office->email }}" class="vo-item">
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ $office->email }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif

                            {{-- Maps button: exact pin if lat/lng set, otherwise search by address --}}
                            @php
                                $mapsUrl = ($office->latitude && $office->longitude)
                                    ? 'https://www.google.com/maps/search/?api=1&query=' . $office->latitude . ',' . $office->longitude
                                    : 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim($office->address . ' ' . $office->city . ' ' . $office->province));
                                $hasContacts = $office->phone || $office->email;
                            @endphp
                            <div style="margin-top: {{ $hasContacts ? '1rem' : 'auto' }};">
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer" class="vo-map-btn">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ __('Lihat di Maps') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="vo-empty">
                        {{ __('Belum ada lokasi kantor yang ditambahkan.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>