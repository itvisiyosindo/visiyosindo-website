<x-layouts.frontend :title="__('PPR - Pelatihan Petugas Radiasi')">
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
        <x-frontend.hero-banner-bg :image="asset('assets/images/hero-banners/hero-visi-academy.jpg')" tint="rgba(59, 7, 100, 0.66)" />
        <!-- Background Pattern - Hexagonal/Circuit Pattern -->
        <div class="absolute inset-0 opacity-30">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="hexagons" width="50" height="43.4" patternUnits="userSpaceOnUse" patternTransform="scale(2)">
                        <polygon points="24.8,22 37.3,29.2 37.3,43.7 24.8,50.9 12.3,43.7 12.3,29.2" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                        <polygon points="24.8,-0.9 37.3,6.3 37.3,20.8 24.8,28 12.3,20.8 12.3,6.3" fill="none" stroke="rgba(168,85,247,0.3)" stroke-width="0.5"/>
                        <polygon points="0,8.7 12.5,15.9 12.5,30.4 0,37.6 -12.5,30.4 -12.5,15.9" fill="none" stroke="rgba(139,92,246,0.2)" stroke-width="0.5"/>
                        <polygon points="49.5,8.7 62,15.9 62,30.4 49.5,37.6 37,30.4 37,15.9" fill="none" stroke="rgba(139,92,246,0.2)" stroke-width="0.5"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#hexagons)"/>
            </svg>
        </div>
        
        <!-- Animated Radiation Rings -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none">
            <div class="absolute w-[600px] h-[600px] border border-purple-500/20 rounded-full animate-ping" style="animation-duration: 3s;"></div>
            <div class="absolute w-[400px] h-[400px] border border-violet-500/20 rounded-full animate-ping -translate-x-[100px] -translate-y-[100px]" style="animation-duration: 4s; animation-delay: 1s;"></div>
            <div class="absolute w-[200px] h-[200px] border border-purple-400/30 rounded-full animate-ping -translate-x-[200px] -translate-y-[200px]" style="animation-duration: 2.5s; animation-delay: 0.5s;"></div>
        </div>
        
        <!-- Floating Orbs -->
        <div class="absolute top-20 left-20 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-20 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Visi Academy</span>
            </span>
            @php
                $pprHeroTitle = trim(preg_replace('/\s+di\s+jakarta\b/i', '', $page->hero_title ?? __('Pelatihan Petugas Radiasi')));
            @endphp
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                {!! str_replace(['Pelatihan Petugas Radiasi', 'Petugas Radiasi'], [__('Pelatihan') . ' <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-violet-400">' . __('Petugas Radiasi') . '</span>', '<span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-violet-400">' . __('Petugas Radiasi') . '</span>'], $pprHeroTitle) !!}
            </h1>
            <p class="text-lg sm:text-xl text-slate-300 max-w-3xl mx-auto">
                {{ $page->hero_description ?? __('Program pelatihan komprehensif untuk meningkatkan kompetensi dan keahlian petugas radiasi sesuai standar keselamatan nasional.') }}
            </p>
        </div>
    </section>

    {{-- Program Info & Two-Branch Flyers (Jakarta & Pekanbaru) --}}
    <section class="py-20 lg:py-28 bg-white dark:bg-slate-900 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-purple-50 to-transparent dark:from-purple-950/20 dark:to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-purple-100/50 dark:bg-purple-900/20 rounded-full blur-3xl -translate-x-1/2 translate-y-1/2"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Tentang Program -->
            <div class="text-center max-w-3xl mx-auto mb-12" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ __('Tentang Program') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ $page->intro_title ?? __('Apa itu PPR?') }}
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    {{ $page->intro_description ?? __('Pelatihan Petugas Radiasi (PPR) adalah program pelatihan yang dirancang khusus untuk membekali peserta dengan pengetahuan dan keterampilan dalam pengelolaan radiasi di fasilitas kesehatan. Program ini sesuai dengan regulasi BAPETEN dan standar keselamatan radiasi internasional.') }}
                </p>
            </div>

            <!-- 2-Branch Showcase: Jakarta & Pekanbaru -->
            @php
                $flyerJakarta = $page->additional_data['flyer_image'] ?? asset('assets/images/flyers/ppr-batch-6.jpg');
                $flyerPekanbaru = $page->additional_data['flyer_image_pku'] ?? null;
            @endphp
            <div class="va-branch-grid mb-14" data-gsap="fade-up">
                <!-- Branch 1: Jakarta -->
                <div class="va-branch-card group bg-gradient-to-br from-purple-50 to-white dark:from-slate-800 dark:to-slate-900 border border-purple-100 dark:border-slate-700 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">Cabang Pelaksanaan</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">PPR TK. 2 Medik — Jakarta</h3>
                        </div>
                    </div>
                    <div class="relative bg-gradient-to-br from-purple-100 to-violet-100 dark:from-purple-900/30 dark:to-violet-900/30 rounded-2xl p-3">
                        <div class="va-flyer-frame rounded-xl overflow-hidden bg-white dark:bg-slate-800 shadow-inner">
                            <img
                                src="{{ $flyerJakarta }}"
                                alt="Flyer PPR TK. 2 Medik Jakarta"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-4">
                        Informasi jadwal pelaksanaan dan pendaftaran PPR TK. 2 Medik cabang Jakarta.
                    </p>
                </div>

                <!-- Branch 2: Pekanbaru -->
                <div class="va-branch-card group bg-gradient-to-br from-violet-50 to-white dark:from-slate-800 dark:to-slate-900 border border-violet-100 dark:border-slate-700 rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-violet-600 dark:text-violet-400">Cabang Pelaksanaan</span>
                            <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">PPR TK. 2 Medik — Pekanbaru</h3>
                        </div>
                        @if(empty($flyerPekanbaru))
                            <span class="va-coming-badge">COMING SOON</span>
                        @endif
                    </div>
                    <div class="relative bg-gradient-to-br from-violet-100 to-purple-100 dark:from-violet-900/30 dark:to-purple-900/30 rounded-2xl p-3">
                        <div class="va-flyer-frame rounded-xl overflow-hidden bg-white dark:bg-slate-800 shadow-inner">
                            @if(!empty($flyerPekanbaru))
                                <img
                                    src="{{ $flyerPekanbaru }}"
                                    alt="Flyer PPR TK. 2 Medik Pekanbaru"
                                    loading="lazy"
                                    decoding="async"
                                    fetchpriority="low"
                                    class="w-full h-full object-cover"
                                >
                            @else
                                <div class="va-flyer-placeholder">
                                    <span class="va-coming-badge mb-4">COMING SOON</span>
                                    <h4 class="text-2xl font-bold text-white mb-2">PPR TK. 2 Medik</h4>
                                    <p class="text-purple-200 font-semibold text-lg mb-4">Cabang Pekanbaru</p>
                                    <p class="text-sm text-slate-300 max-w-xs">
                                        Flyer & jadwal pelaksanaan untuk wilayah Pekanbaru sedang dipersiapkan dan akan segera diumumkan.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-4">
                        Jadwal pelaksanaan dan pendaftaran PPR TK. 2 Medik cabang Pekanbaru segera dibuka.
                    </p>
                </div>
            </div>

            <!-- Key Highlights -->
            <div class="va-highlights-grid" data-gsap="fade-up">
                <div class="bg-gradient-to-br from-purple-50 to-white dark:from-purple-900/20 dark:to-slate-800 rounded-2xl p-5 border border-purple-100 dark:border-purple-900/30">
                    <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white mb-1">{{ __('Tersertifikasi') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Sertifikat resmi BAPETEN') }}</p>
                </div>

                <div class="bg-gradient-to-br from-violet-50 to-white dark:from-violet-900/20 dark:to-slate-800 rounded-2xl p-5 border border-violet-100 dark:border-violet-900/30">
                    <div class="w-12 h-12 bg-violet-100 dark:bg-violet-900/50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white mb-1">{{ $page->additional_data['duration'] ?? __('5 Hari') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Durasi pelatihan') }}</p>
                </div>

                <div class="bg-gradient-to-br from-indigo-50 to-white dark:from-indigo-900/20 dark:to-slate-800 rounded-2xl p-5 border border-indigo-100 dark:border-indigo-900/30">
                    <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white mb-1">{{ __('Max') }} {{ $page->additional_data['max_participants'] ?? 30 }} {{ __('Peserta') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Per batch pelatihan') }}</p>
                </div>

                <div class="bg-gradient-to-br from-fuchsia-50 to-white dark:from-fuchsia-900/20 dark:to-slate-800 rounded-2xl p-5 border border-fuchsia-100 dark:border-fuchsia-900/30">
                    <div class="w-12 h-12 bg-fuchsia-100 dark:bg-fuchsia-900/50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-6 h-6 text-fuchsia-600 dark:text-fuchsia-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white mb-1">{{ __('Praktek Langsung') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Hands-on training') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Jadwal Pelatihan PPR TK. 2 Tahun 2027 (Jakarta & Pekanbaru) --}}
    @php
        $scheduleTitle = $page->additional_data['schedule_title'] ?? 'Jadwal Pelatihan PPR TK. 2 Medik Tahun 2027';
        $scheduleQuotaNote = $page->additional_data['schedule_quota_note'] ?? 'Catatan: Apabila kuota peserta tidak terpenuhi, jadwal pelatihan akan digeser ke jadwal berikutnya.';
        $schedulesJkt = array_values($page->additional_data['schedules_jkt'] ?? []);
        $schedulesPku = array_values($page->additional_data['schedules_pku'] ?? []);
    @endphp
    <section id="jadwal-ppr-2027" class="va-schedule-section">
        <div class="va-schedule-glow" aria-hidden="true"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10" data-gsap="fade-up">
                <span class="va-schedule-pill">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Coming Soon &bull; Jadwal 2027</span>
                </span>
                <h2 class="va-schedule-heading">
                    {!! preg_replace('/(202\d)/', '<span class="va-schedule-accent">$1</span>', e($scheduleTitle)) !!}
                </h2>
                <p class="va-schedule-subtitle">
                    Pilih jadwal pelaksanaan cabang Jakarta (JKT) atau Pekanbaru (PKU) dan daftar langsung pada tanggal pilihan Anda.
                </p>
            </div>

            <!-- Ketentuan Kuota -->
            <div class="va-quota-notice" data-gsap="fade-up">
                <div class="va-quota-icon" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="va-quota-text">{{ $scheduleQuotaNote }}</p>
            </div>

            <!-- 2-Column Schedule Cards: JKT & PKU -->
            <div class="va-schedule-grid" data-gsap="fade-up">
                @foreach([
                    ['code' => 'JKT', 'label' => 'Jakarta', 'headClass' => 'is-jkt', 'rows' => $schedulesJkt],
                    ['code' => 'PKU', 'label' => 'Pekanbaru', 'headClass' => 'is-pku', 'rows' => $schedulesPku],
                ] as $branch)
                    <div class="va-schedule-card">
                        <div class="va-schedule-card-head {{ $branch['headClass'] }}">
                            <div class="va-branch-title-wrap">
                                <span class="va-branch-code">{{ $branch['code'] }}</span>
                                <div>
                                    <span class="va-branch-kicker">Cabang Pelaksanaan</span>
                                    <h3 class="va-branch-title">{{ $branch['label'] }} ({{ $branch['code'] }})</h3>
                                </div>
                            </div>
                            <span class="va-branch-count">
                                {{ count($branch['rows']) > 0 ? count($branch['rows']) . ' Jadwal' : 'Coming Soon' }}
                            </span>
                        </div>

                        <div class="va-schedule-table-wrap">
                            <table class="va-schedule-table">
                                <thead>
                                    <tr>
                                        <th class="col-no">No</th>
                                        <th>Pelatihan</th>
                                        <th>Ujian SIB</th>
                                        <th class="col-action">Daftar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($branch['rows'] as $rowIdx => $row)
                                        <tr>
                                            <td class="col-no">
                                                <span class="va-row-num">{{ str_pad((string) ($rowIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                            </td>
                                            <td class="col-train">{{ $row['training_date'] ?: '-' }}</td>
                                            <td class="col-exam">{{ $row['exam_date'] ?: '-' }}</td>
                                            <td class="col-action">
                                                @if(!empty($row['register_url']))
                                                    <a href="{{ $row['register_url'] }}" target="_blank" rel="noopener noreferrer" class="va-register-btn">
                                                        <span>Daftar</span>
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                        </svg>
                                                    </a>
                                                @else
                                                    <span class="va-soon-chip">Segera Dibuka</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="va-empty-cell">
                                                Jadwal cabang {{ $branch['label'] }} ({{ $branch['code'] }}) tahun 2027 segera diumumkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Details Section - Rincian --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden">
        <div class="absolute inset-0 opacity-50">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-200/30 dark:bg-purple-900/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-violet-200/30 dark:bg-violet-900/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                    {{ __('Rincian Program') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Informasi') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">{{ __('Lengkap') }}</span>
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Semua yang perlu Anda ketahui tentang program Pelatihan Petugas Radiasi') }}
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
            <!-- Details Grid (Biaya hanya tampil jika diinput admin, + Fasilitas, Persyaratan, Peserta) -->
            <div class="va-details-grid {{ $hasPricing ? '' : 'is-three' }}" x-data="{ activeTab: null }" data-gsap-stagger="scale">
                @if($hasPricing)
                <!-- Biaya (dari input admin) -->
                <div 
                    class="group bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 transform hover:-translate-y-2"
                    @mouseenter="activeTab = 'biaya'"
                    @mouseleave="activeTab = null"
                    data-gsap-item
                >
                    <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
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
                <div 
                    class="group bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 transform hover:-translate-y-2"
                    @mouseenter="activeTab = 'fasilitas'"
                    @mouseleave="activeTab = null"
                    data-gsap-item
                >
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Fasilitas') }}</h3>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['facilities'] ?? ['Modul & Materi Lengkap', 'Coffee Break & Makan Siang', 'Sertifikat Resmi', 'Training Kit', 'Akses Lab Praktikum']) as $facility)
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
                <div 
                    class="group bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 transform hover:-translate-y-2"
                    @mouseenter="activeTab = 'persyaratan'"
                    @mouseleave="activeTab = null"
                    data-gsap-item
                >
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-red-600 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Persyaratan') }}</h3>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['requirements'] ?? ['Fotokopi KTP', 'Fotokopi Ijazah Terakhir', 'Pas Foto 3x4 (2 lembar)', 'Surat Tugas dari Instansi']) as $index => $requirement)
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
                <div 
                    class="group bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 transform hover:-translate-y-2"
                    @mouseenter="activeTab = 'peserta'"
                    @mouseleave="activeTab = null"
                    data-gsap-item
                >
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-violet-600 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Peserta') }}</h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-4">{{ __('Ditujukan untuk:') }}</p>
                    <ul class="space-y-3">
                        @foreach(($page->additional_data['target_participants'] ?? ['Radiografer', 'Dokter Radiologi', 'Fisikawan Medis', 'Petugas Proteksi Radiasi']) as $participant)
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-purple-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            <span class="text-slate-600 dark:text-slate-400">{{ __($participant) }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Lokasi (dinonaktifkan sementara)
                <div 
                    class="group bg-white dark:bg-slate-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-slate-200 dark:border-slate-700 hover:border-purple-300 dark:hover:border-purple-700 transform hover:-translate-y-2 md:col-span-2 lg:col-span-1"
                    @mouseenter="activeTab = 'lokasi'"
                    @mouseleave="activeTab = null"
                    data-gsap-item
                >
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ __('Lokasi') }}</h3>
                    <div class="space-y-4">
                        <div class="bg-slate-50 dark:bg-slate-800 rounded-xl p-4">
                            <p class="font-semibold text-slate-900 dark:text-white mb-1">PT Visi Yosindo Medikal</p>
                            <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                                Jl. Contoh Alamat No. 123<br>
                                Kelurahan, Kecamatan<br>
                                Kota, Provinsi 12345
                            </p>
                        </div>
                        <a href="https://maps.google.com" target="_blank" class="inline-flex items-center gap-2 text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            {{ __('Lihat di Google Maps') }}
                        </a>
                    </div>
                </div>
                --}}
            </div>

            {{-- CTA Button (dinonaktifkan sementara)
            <div class="text-center mt-16">
                <a 
                    href="https://visiyosindo.id/PendaftaranPelatihanPetugasProteksiRadiasiMedikTKII" 
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-purple-600 to-violet-600 hover:from-purple-700 hover:to-violet-700 text-white font-bold rounded-2xl shadow-lg hover:shadow-purple-500/25 transform hover:-translate-y-1 transition-all duration-300"
                >
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    {{ __('Daftar Sekarang - PPR Batch 6') }}
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
                <p class="mt-4 text-sm text-slate-500 dark:text-slate-500">{{ __('Kuota terbatas! Segera daftarkan diri Anda.') }}</p>
            </div>
            --}}
        </div>
    </section>

    {{-- Testimonials Marquee Section --}}
    @if($testimonials->count() > 0)
    <section class="py-20 lg:py-28 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
            <!-- Section Header -->
            <div class="text-center py-20 lg:py-28" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    {{ __('Testimonial') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Apa Kata') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">{{ __('Peserta?') }}</span>
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Dengarkan pengalaman dari peserta PPR sebelumnya') }}
                </p>
            </div>
        </div>

        <!-- Marquee Container -->
        <div class="relative" x-data="{ paused: false }">
            <!-- Gradient Masks -->
            <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-white dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>
            <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-white dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>

            @php
                $testimonialsFirstHalf = $testimonials->take(ceil($testimonials->count() / 2));
                $testimonialsSecondHalf = $testimonials->skip(ceil($testimonials->count() / 2));
            @endphp

            <!-- First Row - Left to Right -->
            <div 
                class="flex gap-6 mb-6"
                :class="paused ? 'pause-animation' : ''"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
            >
                <div class="flex gap-6 animate-marquee-left">
                    @foreach($testimonialsFirstHalf as $testimonial)
                    <div class="flex-shrink-0 w-96 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-700  shadow-lg">
                        <div class="flex items-start gap-4 mb-4">
                            <img 
                                src="{{ $testimonial->avatar_url }}" 
                                alt="{{ $testimonial->name }}"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-purple-200 dark:ring-purple-800"
                            >
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $testimonial->company }}</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-3">
                            @for ($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                            "{{ $testimonial->content }}"
                        </p>
                    </div>
                    @endforeach
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="flex gap-6 animate-marquee-left" aria-hidden="true">
                    @foreach($testimonialsFirstHalf as $testimonial)
                    <div class="flex-shrink-0 w-96 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-lg">
                        <div class="flex items-start gap-4 mb-4">
                            <img 
                                src="{{ $testimonial->avatar_url }}" 
                                alt="{{ $testimonial->name }}"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-purple-200 dark:ring-purple-800"
                            >
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $testimonial->company }}</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-3">
                            @for ($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                            "{{ $testimonial->content }}"
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Second Row - Right to Left (if there are enough testimonials) -->
            @if($testimonialsSecondHalf->count() > 0)
            <div 
                class="flex gap-6"
                :class="paused ? 'pause-animation' : ''"
                @mouseenter="paused = true"
                @mouseleave="paused = false"
            >
                <div class="flex gap-6 animate-marquee-right">
                    @foreach($testimonialsSecondHalf as $testimonial)
                    <div class="flex-shrink-0 w-96 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-lg">
                        <div class="flex items-start gap-4 mb-4">
                            <img 
                                src="{{ $testimonial->avatar_url }}" 
                                alt="{{ $testimonial->name }}"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-violet-200 dark:ring-violet-800"
                            >
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $testimonial->company }}</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-3">
                            @for ($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                            "{{ $testimonial->content }}"
                        </p>
                    </div>
                    @endforeach
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="flex gap-6 animate-marquee-right" aria-hidden="true">
                    @foreach($testimonialsSecondHalf as $testimonial)
                    <div class="flex-shrink-0 w-96 bg-gradient-to-br from-slate-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 border border-slate-200 dark:border-slate-700 shadow-lg">
                        <div class="flex items-start gap-4 mb-4">
                            <img 
                                src="{{ $testimonial->avatar_url }}" 
                                alt="{{ $testimonial->name }}"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-12 h-12 rounded-full object-cover ring-2 ring-violet-200 dark:ring-violet-800"
                            >
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $testimonial->company }}</p>
                            </div>
                        </div>
                        <div class="flex gap-1 mb-3">
                            @for ($i = 0; $i < $testimonial->rating; $i++)
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 text-sm leading-relaxed">
                            "{{ $testimonial->content }}"
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
    @endif

    {{-- Documentation Gallery/Carousel Section --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-slate-800/50 relative overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute top-1/4 left-0 w-96 h-96 bg-purple-200/30 dark:bg-purple-900/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-violet-200/30 dark:bg-violet-900/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12" data-gsap="fade-up">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 text-sm font-medium mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {{ __('Dokumentasi') }}
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Galeri') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-violet-600">PPR</span>
                </h2>
                <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ __('Dokumentasi kegiatan Pelatihan Petugas Radiasi batch sebelumnya') }}
                </p>
            </div>

            <!-- Image Carousel -->
            <div 
                x-data="{
                    activeSlide: 0,
                    slides: {{ json_encode($gallerySlides ?? [], JSON_HEX_QUOT | JSON_HEX_APOS | JSON_UNESCAPED_SLASHES) }},
                    interval: null,
                    init() {
                        this.interval = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 5000);
                    },
                    goTo(index) {
                        this.activeSlide = index;
                        clearInterval(this.interval);
                        this.interval = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 5000);
                    },
                    prev() {
                        this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1;
                        clearInterval(this.interval);
                        this.interval = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 5000);
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        clearInterval(this.interval);
                        this.interval = setInterval(() => {
                            this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                        }, 5000);
                    }
                }"
                class="relative"
            >
                <!-- Main Carousel -->
                <div class="relative aspect-[16/9] max-w-4xl mx-auto rounded-3xl overflow-hidden shadow-2xl">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div 
                            class="absolute inset-0 transition-all duration-700 ease-in-out"
                            :class="activeSlide === index ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                        >
                            <img 
                                :src="slide.image" 
                                :alt="slide.caption"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-full h-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-8">
                                <p class="text-white text-xl sm:text-2xl font-bold" x-text="slide.caption"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Navigation Arrows -->
                    <button 
                        @click="prev()"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all duration-300"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button 
                        @click="next()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 hover:bg-white/40 backdrop-blur-sm rounded-full flex items-center justify-center text-white transition-all duration-300"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Thumbnail Navigation -->
                <div class="flex justify-center gap-3 mt-6">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button 
                            @click="goTo(index)"
                            class="relative w-20 h-14 rounded-xl overflow-hidden transition-all duration-300"
                            :class="activeSlide === index ? 'ring-2 ring-purple-500 ring-offset-2 ring-offset-slate-50 dark:ring-offset-slate-800 scale-110' : 'opacity-60 hover:opacity-100'"
                        >
                            <img 
                                :src="slide.image" 
                                :alt="slide.caption"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                                class="w-full h-full object-cover"
                            >
                        </button>
                    </template>
                </div>

                <!-- Dots Indicator (Mobile) -->
                <div class="flex justify-center gap-2 mt-4 sm:hidden">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button 
                            @click="goTo(index)"
                            class="w-2 h-2 rounded-full transition-all duration-300"
                            :class="activeSlide === index ? 'bg-purple-600 w-6' : 'bg-slate-300 dark:bg-slate-600'"
                        ></button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- Final CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-purple-900 via-violet-900 to-slate-900 relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-violet-500/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm mb-6">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ __('Pendaftaran Dibuka') }}
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                {{ $page->cta_title ?? __('Siap Tingkatkan Kompetensi Anda?') }}
            </h2>
            <p class="text-lg text-slate-300 mb-10 max-w-2xl mx-auto">
                {{ $page->cta_description ?? __('Jangan lewatkan kesempatan untuk mengikuti program Pelatihan Petugas Radiasi. Daftar sekarang dan tingkatkan karir Anda di bidang radiasi medis!') }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                {{-- Tombol Daftar Sekarang (dinonaktifkan sementara)
                <a 
                    href="#" 
                    target="_blank"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-purple-900 font-bold rounded-2xl shadow-lg hover:shadow-white/25 transform hover:-translate-y-1 transition-all duration-300"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    {{ __('Daftar Sekarang') }}
                </a>
                --}}
                <a 
                    href="https://wa.me/6289507240145?text={{ urlencode('Halo Admin Visi Academy, saya ingin menanyakan informasi PPR TK. 2 Medik (Jakarta / Pekanbaru).') }}" 
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-transparent border-2 border-white/30 text-white font-bold rounded-2xl hover:bg-white/10 transform hover:-translate-y-1 transition-all duration-300"
                >
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    {{ __('Hubungi Admin Visi Academy') }}
                </a>
            </div>
        </div>
    </section>

    {{-- Custom Styles for Visi Academy & Marquee --}}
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
        .va-highlights-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (min-width: 1024px) {
            .va-highlights-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 1.5rem;
            }
        }
        .va-details-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .va-schedule-section {
            position: relative;
            overflow: hidden;
            padding: 4.5rem 0 5.5rem;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-top: 1px solid #e2e8f0;
        }
        .dark .va-schedule-section {
            background: linear-gradient(180deg, #0f172a 0%, #141c30 100%);
            border-top-color: rgba(148, 163, 184, 0.14);
        }
        .va-schedule-glow {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(circle at 50% 0%, rgba(139, 92, 246, 0.14), transparent 60%);
        }
        .va-schedule-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.45rem 1rem;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            background: rgba(124, 58, 237, 0.1);
            color: #6d28d9;
            border: 1px solid rgba(124, 58, 237, 0.22);
        }
        .dark .va-schedule-pill {
            background: rgba(139, 92, 246, 0.18);
            color: #c4b5fd;
            border-color: rgba(167, 139, 250, 0.3);
        }
        .va-schedule-heading {
            font-size: clamp(1.875rem, 3.2vw, 2.75rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #0f172a;
            margin: 0 0 0.75rem;
        }
        .dark .va-schedule-heading {
            color: #ffffff;
        }
        .va-schedule-accent {
            background: linear-gradient(90deg, #9333ea, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .dark .va-schedule-accent {
            background: linear-gradient(90deg, #c084fc, #818cf8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .va-schedule-subtitle {
            font-size: 1rem;
            line-height: 1.6;
            color: #475569;
            margin: 0;
        }
        .dark .va-schedule-subtitle {
            color: #94a3b8;
        }
        .va-quota-notice {
            max-width: 56rem;
            margin: 0 auto 2.25rem;
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            background: #fffbeb;
            border: 1px solid #fde68a;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.08);
        }
        .dark .va-quota-notice {
            background: rgba(245, 158, 11, 0.1);
            border-color: rgba(251, 191, 36, 0.28);
            box-shadow: none;
        }
        .va-quota-icon {
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 0.75rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(245, 158, 11, 0.16);
            color: #d97706;
        }
        .dark .va-quota-icon {
            background: rgba(251, 191, 36, 0.16);
            color: #fbbf24;
        }
        .va-quota-text {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.55;
            color: #92400e;
        }
        .dark .va-quota-text {
            color: #fde68a;
        }
        .va-schedule-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .va-schedule-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 2rem;
            }
        }
        .va-schedule-card {
            display: flex;
            flex-direction: column;
            border-radius: 1.5rem;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 18px 40px -20px rgba(15, 23, 42, 0.16);
        }
        .dark .va-schedule-card {
            background: rgba(15, 23, 42, 0.78);
            border-color: rgba(148, 163, 184, 0.18);
            box-shadow: 0 20px 45px -24px rgba(0, 0, 0, 0.65);
        }
        .va-schedule-card-head {
            padding: 1.15rem 1.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            color: #ffffff;
        }
        .va-schedule-card-head.is-jkt {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        .va-schedule-card-head.is-pku {
            background: linear-gradient(135deg, #6d28d9 0%, #9333ea 100%);
        }
        .va-branch-title-wrap {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }
        .va-branch-code {
            width: 2.65rem;
            height: 2.65rem;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            flex-shrink: 0;
        }
        .va-branch-kicker {
            display: block;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.8);
        }
        .va-branch-title {
            margin: 0.1rem 0 0;
            font-size: 1.125rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
        }
        .va-branch-count {
            padding: 0.3rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            white-space: nowrap;
        }
        .va-schedule-table-wrap {
            overflow-x: auto;
            flex: 1;
        }
        .va-schedule-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .va-schedule-table thead th {
            padding: 0.85rem 1rem;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .dark .va-schedule-table thead th {
            color: #94a3b8;
            background: rgba(30, 41, 59, 0.65);
            border-bottom-color: rgba(148, 163, 184, 0.15);
        }
        .va-schedule-table tbody td {
            padding: 0.95rem 1rem;
            font-size: 0.875rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .dark .va-schedule-table tbody td {
            border-bottom-color: rgba(148, 163, 184, 0.1);
        }
        .va-schedule-table tbody tr:last-child td {
            border-bottom: none;
        }
        .va-schedule-table tbody tr:hover td {
            background: rgba(124, 58, 237, 0.04);
        }
        .dark .va-schedule-table tbody tr:hover td {
            background: rgba(139, 92, 246, 0.09);
        }
        .va-schedule-table .col-no {
            width: 3.25rem;
            text-align: center;
        }
        .va-row-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
        }
        .dark .va-row-num {
            background: rgba(148, 163, 184, 0.14);
            color: #cbd5e1;
        }
        .va-schedule-table .col-train {
            font-weight: 700;
            color: #0f172a;
        }
        .dark .va-schedule-table .col-train {
            color: #f8fafc;
        }
        .va-schedule-table .col-exam {
            font-weight: 500;
            color: #475569;
        }
        .dark .va-schedule-table .col-exam {
            color: #cbd5e1;
        }
        .va-schedule-table .col-action {
            text-align: right;
            white-space: nowrap;
        }
        .va-register-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
            border-radius: 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            background: linear-gradient(90deg, #7c3aed, #6366f1);
            box-shadow: 0 6px 14px -4px rgba(124, 58, 237, 0.45);
            transition: transform 0.15s ease, opacity 0.15s ease;
        }
        .va-register-btn:hover {
            opacity: 0.94;
            transform: translateY(-1px);
            color: #ffffff;
        }
        .va-soon-chip {
            display: inline-block;
            padding: 0.35rem 0.7rem;
            border-radius: 0.55rem;
            font-size: 0.72rem;
            font-weight: 600;
            background: #f1f5f9;
            color: #64748b;
        }
        .dark .va-soon-chip {
            background: rgba(148, 163, 184, 0.14);
            color: #94a3b8;
        }
        .va-empty-cell {
            padding: 2.5rem 1.25rem !important;
            text-align: center;
            font-size: 0.85rem;
            color: #64748b;
        }
        .dark .va-empty-cell {
            color: #94a3b8;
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

        @keyframes marquee-left {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-100%);
            }
        }

        @keyframes marquee-right {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(0);
            }
        }

        .animate-marquee-left {
            animation: marquee-left 40s linear infinite;
        }

        .animate-marquee-right {
            animation: marquee-right 40s linear infinite;
        }

        .pause-animation .animate-marquee-left,
        .pause-animation .animate-marquee-right {
            animation-play-state: paused;
        }
    </style>
</x-layouts.frontend>
