<x-layouts.frontend :title="__('Penyegaran TK. 2 Medik - Visi Academy')">
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
        <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visi-academy.jpg')" tint="rgba(59, 7, 100, 0.66)" />
        <div class="absolute inset-0 opacity-30">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hexagons-penyegaran" width="50" height="43.4" patternUnits="userSpaceOnUse" patternTransform="scale(2)">
                        <polygon points="24.8,22 37.3,29.2 37.3,43.7 24.8,50.9 12.3,43.7 12.3,29.2" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                        <polygon points="24.8,-0.9 37.3,6.3 37.3,20.8 24.8,28 12.3,20.8 12.3,6.3" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hexagons-penyegaran)"/>
            </svg>
        </div>
        <div class="absolute top-20 left-20 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Visi Academy</span>
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                {{ $page->hero_title ?? 'Penyegaran Petugas Proteksi Radiasi TK. 2 Medik' }}
            </h1>
            <p class="text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto">
                {{ $page->hero_description ?? 'Program penyegaran kompetensi Petugas Proteksi Radiasi (PPR) TK. 2 Medik untuk perpanjangan SIB sesuai regulasi BAPETEN.' }}
            </p>
        </div>
    </section>

    {{-- Program Info & Two-Branch Flyers (Jakarta & Pekanbaru) --}}
    <section class="py-20 lg:py-28 bg-white dark:bg-slate-900 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-purple-50 to-transparent dark:from-purple-950/20 dark:to-transparent"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ __('Tentang Program') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ $page->intro_title ?? 'Penyegaran TK. 2 Medik' }}
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    {{ $page->intro_description ?? 'Pelatihan penyegaran bagi pemegang Surat Izin Bekerja (SIB) Petugas Proteksi Radiasi Medik Tingkat 2 untuk memperbarui pengetahuan regulasi dan keselamatan radiasi terkini.' }}
                </p>
            </div>

            @php
                $flyerJakarta = $page->additional_data['flyer_image'] ?? null;
                $flyerPekanbaru = $page->additional_data['flyer_image_pku'] ?? null;
            @endphp
            <div class="va-branch-grid" data-gsap="fade-up">
                <!-- Branch 1: Jakarta -->
                <div class="bg-gradient-to-br from-purple-50 to-white dark:from-slate-800 dark:to-slate-900 border border-purple-100 dark:border-slate-700 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">Cabang Pelaksanaan</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Penyegaran TK. 2 Medik — Jakarta</h3>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-purple-100 to-violet-100 dark:from-purple-900/30 dark:to-violet-900/30 rounded-2xl p-3">
                        <div class="va-flyer-frame rounded-xl overflow-hidden bg-white dark:bg-slate-800 shadow-inner">
                            @if(!empty($flyerJakarta))
                                <img src="{{ $flyerJakarta }}" alt="Flyer Penyegaran TK. 2 Medik Jakarta" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            @else
                                <div class="va-flyer-placeholder">
                                    <h4 class="text-2xl font-bold text-white mb-2">Penyegaran TK. 2 Medik</h4>
                                    <p class="text-purple-200 font-semibold text-lg mb-4">Cabang Jakarta</p>
                                    <p class="text-sm text-slate-300 max-w-xs">
                                        Flyer &amp; jadwal pelaksanaan untuk wilayah Jakarta akan diperbarui melalui admin.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-4">
                        Informasi jadwal pelaksanaan dan pendaftaran Penyegaran TK. 2 Medik cabang Jakarta.
                    </p>
                </div>

                <!-- Branch 2: Pekanbaru -->
                <div class="bg-gradient-to-br from-violet-50 to-white dark:from-slate-800 dark:to-slate-900 border border-violet-100 dark:border-slate-700 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-violet-600 dark:text-violet-400">Cabang Pelaksanaan</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Penyegaran TK. 2 Medik — Pekanbaru</h3>
                        </div>
                        @if(empty($flyerPekanbaru))
                            <span class="va-coming-badge">COMING SOON</span>
                        @endif
                    </div>
                    <div class="bg-gradient-to-br from-violet-100 to-purple-100 dark:from-violet-900/30 dark:to-purple-900/30 rounded-2xl p-3">
                        <div class="va-flyer-frame rounded-xl overflow-hidden bg-white dark:bg-slate-800 shadow-inner">
                            @if(!empty($flyerPekanbaru))
                                <img src="{{ $flyerPekanbaru }}" alt="Flyer Penyegaran TK. 2 Medik Pekanbaru" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            @else
                                <div class="va-flyer-placeholder">
                                    <span class="va-coming-badge mb-4">COMING SOON</span>
                                    <h4 class="text-2xl font-bold text-white mb-2">Penyegaran TK. 2 Medik</h4>
                                    <p class="text-purple-200 font-semibold text-lg mb-4">Cabang Pekanbaru</p>
                                    <p class="text-sm text-slate-300 max-w-xs">
                                        Flyer &amp; jadwal pelaksanaan untuk wilayah Pekanbaru sedang dipersiapkan dan akan segera diumumkan.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-4">
                        Jadwal pelaksanaan dan pendaftaran Penyegaran TK. 2 Medik cabang Pekanbaru segera dibuka.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Informasi Lengkap --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden">
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    {{ __('Rincian Program') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Informasi') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">{{ __('Lengkap') }}</span>
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    Informasi program Penyegaran Petugas Proteksi Radiasi TK. 2 Medik
                </p>
            </div>

            @php
                $pricing = $page->additional_data['pricing'] ?? [];
                $priceRegular = (int) ($pricing['regular'] ?? 0);
                $priceEarlyBird = (int) ($pricing['early_bird'] ?? 0);
                $priceGroupRate = (int) ($pricing['group_rate'] ?? 0);
                $priceGroupMin = (int) ($pricing['group_min'] ?? 3);
                $hasPricing = $priceRegular > 0 || $priceEarlyBird > 0 || $priceGroupRate > 0;
            @endphp
            <div class="va-details-grid {{ $hasPricing ? '' : 'is-three' }}">
                @if($hasPricing)
                <!-- Biaya (ditampilkan jika sudah diinput admin) -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Biaya') }}</h3>
                    <div class="space-y-3">
                        @if($priceRegular > 0)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800">
                                <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Regular</span>
                                <span class="font-bold text-slate-900 dark:text-white">Rp {{ number_format($priceRegular, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($priceEarlyBird > 0)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 dark:bg-emerald-900/20">
                                <span class="text-sm font-medium text-emerald-700 dark:text-emerald-300">Early Bird</span>
                                <span class="font-bold text-emerald-700 dark:text-emerald-300">Rp {{ number_format($priceEarlyBird, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($priceGroupRate > 0)
                            <div class="flex items-center justify-between p-3 rounded-xl bg-purple-50 dark:bg-purple-900/20">
                                <span class="text-sm font-medium text-purple-700 dark:text-purple-300">Group (min. {{ $priceGroupMin }} org)</span>
                                <span class="font-bold text-purple-700 dark:text-purple-300">Rp {{ number_format($priceGroupRate, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Fasilitas -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Fasilitas') }}</h3>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['facilities'] ?? ['Modul & Materi Regulasi Terkini', 'Coffee Break & Makan Siang', 'Sertifikat Penyegaran Resmi', 'Pendampingan Perpanjangan SIB']) as $facility)
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-slate-600 dark:text-slate-400">{{ __($facility) }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Persyaratan -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Persyaratan') }}</h3>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['requirements'] ?? ['Salinan SIB PPR TK. 2 Medik', 'Fotokopi KTP', 'Pas Foto 3x4 Terbaru', 'Surat Tugas dari Instansi']) as $index => $requirement)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 bg-purple-100 dark:bg-purple-900/50 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-xs font-bold text-purple-600 dark:text-purple-400">{{ $index + 1 }}</span>
                            </span>
                            <span class="text-slate-600 dark:text-slate-400">{{ __($requirement) }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Peserta -->
                <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg border border-slate-200 dark:border-slate-700">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-violet-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Peserta') }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-4">{{ __('Ditujukan untuk:') }}</p>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['target_participants'] ?? ['Pemegang SIB PPR Medik Tingkat 2', 'Radiografer / Fisikawan Medis', 'Petugas Proteksi Radiasi Rumah Sakit & Klinik']) as $participant)
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            <span class="text-slate-600 dark:text-slate-400">{{ __($participant) }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Galeri Section (if uploaded) --}}
    @if(!empty($gallerySlides))
    <section class="py-20 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white mb-3">
                    Galeri <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">Penyegaran PPR</span>
                </h2>
            </div>
            <div class="va-gallery-grid">
                @foreach($gallerySlides as $slide)
                <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-md">
                    <div class="aspect-[4/3] overflow-hidden">
                        <img src="{{ $slide['image'] }}" alt="{{ $slide['caption'] ?? 'Dokumentasi Penyegaran PPR' }}" loading="lazy" class="w-full h-full object-cover">
                    </div>
                    @if(!empty($slide['caption']))
                    <div class="p-4">
                        <p class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $slide['caption'] }}</p>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-purple-900 via-violet-900 to-slate-900 relative overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                {{ $page->cta_title ?? 'Tertarik Mengikuti Penyegaran TK. 2 Medik?' }}
            </h2>
            <p class="text-lg text-slate-300 mb-8 max-w-2xl mx-auto">
                {{ $page->cta_description ?? 'Hubungi tim Visi Academy untuk mendapatkan informasi jadwal pembukaan pendaftaran cabang Jakarta dan Pekanbaru.' }}
            </p>
            <a
                href="https://wa.me/6289507240145?text={{ urlencode('Halo Admin Visi Academy, saya ingin menanyakan informasi Penyegaran TK. 2 Medik (Jakarta / Pekanbaru).') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-purple-900 font-bold rounded-2xl shadow-lg hover:bg-purple-50 transition-all duration-300"
            >
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi Admin Visi Academy
            </a>
        </div>
    </section>

    <style>
        .va-branch-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            max-width: 64rem;
            margin-left: auto;
            margin-right: auto;
        }
        @media (min-width: 768px) {
            .va-branch-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        .va-flyer-frame {
            aspect-ratio: 3 / 4;
            width: 100%;
        }
        .va-flyer-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
            background: linear-gradient(145deg, #1e1b4b 0%, #581c87 55%, #0f172a 100%);
        }
        .va-coming-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.9rem;
            border-radius: 9999px;
            background: linear-gradient(90deg, #9333ea, #7c3aed);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }
        .va-details-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        @media (min-width: 768px) {
            .va-details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .va-details-grid.is-three {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        .va-gallery-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 640px) {
            .va-gallery-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .va-gallery-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
    </style>
</x-layouts.frontend>
