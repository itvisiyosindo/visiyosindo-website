<x-layouts.frontend 
    :title="__('Mitra Kami') . ' - ' . config('app.name')"
    :description="__('Mitra dan klien terpercaya dari PT Visi Yosindo Medikal. Kami dengan bangga berkolaborasi dengan organisasi kesehatan dan institusi medis terkemuka.')"
>
    {{-- Scoped logo card contrast fix for Dark Mode (no Tailwind rebuild needed on cPanel) --}}
    <style>
        html.dark .vop-logo-card {
            background: rgba(255, 255, 255, 0.95) !important;
            border-color: rgba(255, 255, 255, 0.22) !important;
            box-shadow: 0 10px 26px -14px rgba(0, 0, 0, 0.65) !important;
        }
        html.dark .vop-logo-card:hover {
            background: #ffffff !important;
            box-shadow: 0 16px 34px -12px rgba(59, 130, 246, 0.35) !important;
        }
    </style>

    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden">
        {{-- Gradient Background --}}
        <div class="absolute inset-0 bg-gradient-to-br from-primary-100 via-blue-50 to-blue-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900"></div>
        
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%239C92AC&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;%3E%3C/path%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
        </div>
        
        {{-- Animated Background Elements --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-primary-400/10 dark:bg-primary-400/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-blue-400/10 dark:bg-blue-400/5 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary-100 dark:bg-primary-900/50 text-primary-700 dark:text-primary-300 rounded-full text-sm font-semibold mb-6 backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ __('Kemitraan Terpercaya') }}
                </div>

                {{-- Heading --}}
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 dark:text-white mb-6 leading-tight">
                    {{ __('Mitra') }} <span class="bg-gradient-to-r from-primary-600 to-blue-600 bg-clip-text text-transparent">{{ __('Kami') }}</span>
                </h1>

                {{-- Description --}}
                <p class="text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                    {{ __('Kami berkolaborasi dengan organisasi kesehatan, institusi medis, dan mitra industri terkemuka untuk menghadirkan keunggulan dalam peralatan dan layanan medis.') }}
                </p>
            </div>
        </div>
    </section>

    {{-- Partners Marquee Section --}}
    <section class="py-20 bg-white dark:bg-slate-900 overflow-hidden">
        <div class="container mx-auto px-4 mb-16">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Brand & Klien yang Bekerjasama dengan Kami') }}
                </h2>
                <p class="text-slate-600 dark:text-slate-400">
                    {{ __('Dipercaya oleh penyedia layanan kesehatan di seluruh Indonesia. Arahkan kursor untuk menjeda marquee.') }}
                </p>
            </div>
        </div>

        {{-- Marquee Container --}}
        <div class="space-y-8">
            @if($partners->count() > 0)
                @php
                    // Create 4 rows, each with all partners (for better seamless infinite scroll)
                    $rows = 4;
                @endphp

                @for($rowIndex = 0; $rowIndex < $rows; $rowIndex++)
                    @php
                        // Alternate direction: row 0,2 = left, row 1,3 = right
                        $animationClass = $rowIndex % 2 === 0 ? 'animate-marquee' : 'animate-marquee-reverse';
                    @endphp

                    <div class="relative group">
                        {{-- Gradient Overlays (wider) --}}
                        <div class="absolute left-0 top-0 bottom-0 w-40 bg-gradient-to-r from-white dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>
                        <div class="absolute right-0 top-0 bottom-0 w-40 bg-gradient-to-l from-white dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>

                        {{-- Marquee Track --}}
                        <div class="flex overflow-hidden" x-data="{ paused: false }">
                            {{-- Triple duplication for seamless infinite scroll --}}
                            @for($i = 0; $i < 3; $i++)
                                <div class="flex {{ $animationClass }} gap-6 px-3" :class="paused ? 'pause-animation' : ''"
                                    @mouseenter="paused = true" @mouseleave="paused = false" {!! $i > 0 ? 'aria-hidden="true"' : '' !!}>
                                    @foreach($partners as $partner)
                                        @if(stripos($partner->name, 'jpi') !== false)
                                            @continue
                                        @endif
                                        <div class="flex-shrink-0">
                                            @php
                                                $logoExists = !empty($partner->logo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($partner->logo_path);
                                                $initials = collect(explode(' ', $partner->name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join('');
                                            @endphp

                                            @if($partner->website_url)
                                                <a href="{{ $partner->website_url }}" 
                                                    target="_blank" 
                                                    rel="noopener noreferrer"
                                                    class="block"
                                                    title="{{ $partner->name }}">
                                                    @if($logoExists)
                                                        <div class="vop-logo-card w-56 h-24 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center p-6 hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700 shadow-sm hover:scale-110 hover:-translate-y-2">
                                                            <img src="{{ $partner->logo_url }}" 
                                                                alt="{{ $partner->name }}" 
                                                                loading="lazy"
                                                                decoding="async"
                                                                class="max-h-16 max-w-full w-auto h-auto object-contain transition-all duration-300">
                                                        </div>
                                                    @else
                                                        <div class="w-56 h-24 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-50 dark:from-slate-700/50 dark:to-slate-800/50 flex flex-col items-center justify-center p-4 hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700 shadow-sm hover:scale-110 hover:-translate-y-2">
                                                            <div class="text-2xl font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $initials }}</div>
                                                            <div class="text-xs text-center text-slate-500 dark:text-slate-400 line-clamp-2 px-2 leading-tight">{{ $partner->name }}</div>
                                                        </div>
                                                    @endif
                                                </a>
                                            @else
                                                <div class="block" title="{{ $partner->name }}">
                                                    @if($logoExists)
                                                        <div class="vop-logo-card w-56 h-24 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center p-6 hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700 shadow-sm hover:scale-110 hover:-translate-y-2">
                                                            <img src="{{ $partner->logo_url }}" 
                                                                alt="{{ $partner->name }}" 
                                                                loading="lazy"
                                                                decoding="async"
                                                                class="max-h-16 max-w-full w-auto h-auto object-contain transition-all duration-300">
                                                        </div>
                                                    @else
                                                        <div class="w-56 h-24 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-50 dark:from-slate-700/50 dark:to-slate-800/50 flex flex-col items-center justify-center p-4 hover:shadow-xl transition-all duration-300 border border-slate-200 dark:border-slate-700 shadow-sm hover:scale-110 hover:-translate-y-2">
                                                            <div class="text-2xl font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $initials }}</div>
                                                            <div class="text-xs text-center text-slate-500 dark:text-slate-400 line-clamp-2 px-2 leading-tight">{{ $partner->name }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>
                @endfor
            @else
                <div class="text-center py-20">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 mb-4">
                        <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">{{ __('Belum Ada Mitra') }}</h3>
                    <p class="text-slate-600 dark:text-slate-400">{{ __('Logo mitra akan muncul di sini setelah ditambahkan.') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Our Clients Section --}}
    <section class="py-16 bg-slate-50 dark:bg-slate-900">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ __('Klien Kami') }}
                </h2>
                <p class="text-slate-600 dark:text-slate-400">
                    {{ __('Organisasi dan institusi yang telah mempercayakan kebutuhan layanan medisnya kepada kami.') }}
                </p>
            </div>

            @if($clients->count() > 0)
                @if($clients->count() <= 6)
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ min(6, $clients->count()) }} gap-4 lg:gap-5 justify-items-center">
                        @foreach($clients as $client)
                            @if(stripos($client->name, 'jpi') !== false)
                                @continue
                            @endif
                            @php
                                $logoExists = !empty($client->logo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($client->logo_path);
                                $initials = collect(explode(' ', $client->name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join('');
                            @endphp

                            @if($client->website_url)
                                <a href="{{ $client->website_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $client->name }}"
                                    class="{{ $logoExists ? 'vop-logo-card ' : '' }}group/logo block w-full max-w-[220px] h-24 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-3 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                                    @if($logoExists)
                                        <div class="w-full h-full flex items-center justify-center overflow-hidden">
                                            <img src="{{ $client->logo_url }}"
                                                alt="{{ $client->name }}"
                                                loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-contain object-center transition-all duration-300">
                                        </div>
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-center overflow-hidden">
                                            <div class="text-xl font-bold text-slate-600 dark:text-slate-300">{{ $initials }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">{{ $client->name }}</div>
                                        </div>
                                    @endif
                                </a>
                            @else
                                <div title="{{ $client->name }}"
                                    class="{{ $logoExists ? 'vop-logo-card ' : '' }}w-full max-w-[220px] h-24 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-3 overflow-hidden shadow-sm">
                                    @if($logoExists)
                                        <div class="w-full h-full flex items-center justify-center overflow-hidden">
                                            <img src="{{ $client->logo_url }}"
                                                alt="{{ $client->name }}"
                                                loading="lazy"
                                                decoding="async"
                                                class="w-full h-full object-contain object-center">
                                        </div>
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-center overflow-hidden">
                                            <div class="text-xl font-bold text-slate-600 dark:text-slate-300">{{ $initials }}</div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">{{ $client->name }}</div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    @php
                        // Keep a calm, constant visual speed (~38px/s & ~32px/s) regardless of client count
                        $clientCount = max(1, $clients->count());
                    @endphp
                    <div class="space-y-5">
                        @for($row = 0; $row < 2; $row++)
                            @php
                                $rowAnimation = $row % 2 === 0 ? 'animate-marquee-loop' : 'animate-marquee-loop-reverse';
                                $clientDuration = $row % 2 === 0
                                    ? max(45, $clientCount * 6)
                                    : max(52, $clientCount * 7);
                            @endphp

                            <div class="relative group overflow-hidden">
                                <div class="absolute left-0 top-0 bottom-0 w-24 bg-gradient-to-r from-slate-50 dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>
                                <div class="absolute right-0 top-0 bottom-0 w-24 bg-gradient-to-l from-slate-50 dark:from-slate-900 to-transparent z-10 pointer-events-none"></div>

                                <div class="flex overflow-hidden">
                                    <div class="flex w-max gap-4 lg:gap-5 py-1 {{ $rowAnimation }} group-hover:[animation-play-state:paused]"
                                        style="animation-duration: {{ $clientDuration }}s;">
                                        @for($dup = 0; $dup < 2; $dup++)
                                            @foreach($clients as $client)
                            @if(stripos($client->name, 'jpi') !== false)
                                @continue
                            @endif
                                                @php
                                                    $logoExists = !empty($client->logo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($client->logo_path);
                                                    $initials = collect(explode(' ', $client->name))->map(fn($word) => strtoupper(substr($word, 0, 1)))->take(2)->join('');
                                                @endphp

                                                @if($client->website_url)
                                                    <a href="{{ $client->website_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        title="{{ $client->name }}"
                                                        class="{{ $logoExists ? 'vop-logo-card ' : '' }}group/logo block shrink-0 w-52 h-24 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-3 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5"
                                                        {!! $dup > 0 ? 'aria-hidden="true" tabindex="-1"' : '' !!}>
                                                        @if($logoExists)
                                                            <div class="w-full h-full flex items-center justify-center overflow-hidden">
                                                                <img src="{{ $client->logo_url }}"
                                                                    alt="{{ $client->name }}"
                                                                    loading="lazy"
                                                                    decoding="async"
                                                                    class="w-full h-full object-contain object-center transition-all duration-300">
                                                            </div>
                                                        @else
                                                            <div class="w-full h-full flex flex-col items-center justify-center text-center overflow-hidden">
                                                                <div class="text-xl font-bold text-slate-600 dark:text-slate-300">{{ $initials }}</div>
                                                                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">{{ $client->name }}</div>
                                                            </div>
                                                        @endif
                                                    </a>
                                                @else
                                                    <div title="{{ $client->name }}"
                                                        class="{{ $logoExists ? 'vop-logo-card ' : '' }}shrink-0 w-52 h-24 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-3 overflow-hidden shadow-sm"
                                                        {!! $dup > 0 ? 'aria-hidden="true"' : '' !!}>
                                                        @if($logoExists)
                                                            <div class="w-full h-full flex items-center justify-center overflow-hidden">
                                                                <img src="{{ $client->logo_url }}"
                                                                    alt="{{ $client->name }}"
                                                                    loading="lazy"
                                                                    decoding="async"
                                                                    class="w-full h-full object-contain object-center">
                                                            </div>
                                                        @else
                                                            <div class="w-full h-full flex flex-col items-center justify-center text-center overflow-hidden">
                                                                <div class="text-xl font-bold text-slate-600 dark:text-slate-300">{{ $initials }}</div>
                                                                <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">{{ $client->name }}</div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endfor
                    </div>
                @endif
            @else
                <div class="text-center py-10 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700">
                    <p class="text-slate-600 dark:text-slate-400">{{ __('Daftar client akan tampil di sini setelah ditambahkan dari dashboard.') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Customer Distribution Map Section --}}
    <section class="py-20 lg:py-28 bg-white dark:bg-slate-900 relative overflow-hidden" data-gsap="reveal-up">
        <!-- Background Decoration -->
        <div class="absolute inset-0">
            <div class="absolute top-1/4 left-0 w-96 h-96 bg-blue-50 dark:bg-blue-950/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-cyan-50 dark:bg-cyan-950/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <span data-gsap="fade-down"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-sm font-semibold mb-4">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ __('Jangkauan Nasional') }}
                </span>
                <h2 data-gsap="fade-up" class="text-3xl lg:text-4xl font-bold text-slate-900 dark:text-white mb-4">
                    {{ $companyInfo->coverage_title ?? __('Persebaran Customer Kami') }}
                </h2>
                <p data-gsap="fade-up" class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                    {{ $companyInfo->coverage_description ?? __('Melayani berbagai fasilitas kesehatan di seluruh Indonesia dengan dedikasi dan profesionalisme tinggi') }}
                </p>
            </div>

            <!-- Leaflet Map Container -->
            <div data-gsap="smooth-scale"
                class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 dark:border-slate-700">
                <div id="indonesia-map" class="w-full h-[500px] lg:h-[600px]"></div>
            </div>

            <!-- Legend (dynamic counts from database markers) -->
            <div class="flex flex-wrap justify-center gap-6 mt-8" data-gsap-stagger="cascade">
                <div data-gsap-item
                    class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 rounded-full shadow-md border border-slate-200 dark:border-slate-700">
                    <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Rumah Sakit') }}</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">({{ $markerCounts['hospital'] ?? 0 }})</span>
                </div>
                <div data-gsap-item
                    class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 rounded-full shadow-md border border-slate-200 dark:border-slate-700">
                    <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Klinik') }}</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">({{ $markerCounts['clinic'] ?? 0 }})</span>
                </div>
                <div data-gsap-item
                    class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-800 rounded-full shadow-md border border-slate-200 dark:border-slate-700">
                    <div class="w-4 h-4 bg-orange-500 rounded-full"></div>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Laboratorium') }}</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400">({{ $markerCounts['lab'] ?? 0 }})</span>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-10" data-gsap-stagger="cascade">
                <div data-gsap-item
                    class="bg-linear-to-br from-blue-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 text-center border border-blue-100 dark:border-slate-700">
                    <div class="text-3xl lg:text-4xl font-bold text-blue-600 dark:text-blue-400 mb-1">{{ $companyInfo->coverage_stat_provinces ?? 34 }}</div>
                    <div class="text-sm text-slate-600 dark:text-slate-400">{{ __('Provinsi Terjangkau') }}</div>
                </div>
                <div data-gsap-item
                    class="bg-linear-to-br from-green-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 text-center border border-green-100 dark:border-slate-700">
                    <div class="text-3xl lg:text-4xl font-bold text-green-600 dark:text-green-400 mb-1">{{ $companyInfo->coverage_stat_hospitals ?? 500 }}+</div>
                    <div class="text-sm text-slate-600 dark:text-slate-400">{{ __('Rumah Sakit') }}</div>
                </div>
                <div data-gsap-item
                    class="bg-linear-to-br from-purple-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 text-center border border-purple-100 dark:border-slate-700">
                    <div class="text-3xl lg:text-4xl font-bold text-purple-600 dark:text-purple-400 mb-1">{{ $companyInfo->coverage_stat_clinics ?? 1200 }}+</div>
                    <div class="text-sm text-slate-600 dark:text-slate-400">{{ __('Klinik & Puskesmas') }}</div>
                </div>
                <div data-gsap-item
                    class="bg-linear-to-br from-orange-50 to-white dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 text-center border border-orange-100 dark:border-slate-700">
                    <div class="text-3xl lg:text-4xl font-bold text-orange-600 dark:text-orange-400 mb-1">{{ $companyInfo->coverage_stat_cities ?? 150 }}+</div>
                    <div class="text-sm text-slate-600 dark:text-slate-400">{{ __('Kota') }}</div>
                </div>
            </div>
        </div>
    </section>

    {{-- Leaflet Map Initialization --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof L === 'undefined') return;

            const map = L.map('indonesia-map', {
                scrollWheelZoom: false
            }).setView([-2.5, 118], 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 18
            }).addTo(map);

            const hospitalIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div class="w-8 h-8 bg-blue-500 rounded-full border-3 border-white shadow-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -16]
            });

            const clinicIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div class="w-8 h-8 bg-green-500 rounded-full border-3 border-white shadow-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -16]
            });

            const labIcon = L.divIcon({
                className: 'custom-marker',
                html: `<div class="w-8 h-8 bg-orange-500 rounded-full border-3 border-white shadow-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -16]
            });

            const customers = @json($mapMarkers ?? []);

            customers.forEach(customer => {
                let icon = hospitalIcon;
                let typeLabel = @js(__('Rumah Sakit'));
                let badgeColor = 'bg-blue-100 text-blue-600';

                switch (customer.type) {
                    case 'clinic':
                        icon = clinicIcon;
                        typeLabel = @js(__('Klinik'));
                        badgeColor = 'bg-green-100 text-green-600';
                        break;
                    case 'lab':
                        icon = labIcon;
                        typeLabel = @js(__('Laboratorium'));
                        badgeColor = 'bg-orange-100 text-orange-600';
                        break;
                }

                const popupContent = `
                    <div class="p-2 min-w-[200px]">
                        <div class="inline-block px-2 py-1 rounded-full text-xs font-semibold mb-2 ${badgeColor}">
                            ${typeLabel}
                        </div>
                        <h3 class="font-bold text-slate-900 text-sm">${customer.name}</h3>
                        <p class="text-slate-500 text-xs mt-1">${customer.city}</p>
                        <div class="flex items-center gap-1 mt-2 text-xs text-green-600">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>${@js(__('Customer Aktif'))}</span>
                        </div>
                    </div>
                `;

                L.marker([customer.lat, customer.lng], { icon })
                    .addTo(map)
                    .bindPopup(popupContent, { className: 'custom-popup' });
            });

            map.on('focus', () => map.scrollWheelZoom.enable());
            map.on('blur', () => map.scrollWheelZoom.disable());
        });
    </script>

    {{-- Custom Map Styles --}}
    <style>
        .custom-marker {
            background: transparent;
            border: none;
        }

        .custom-marker>div {
            display: flex;
            align-items: center;
            justify-content: center;
            border-width: 3px;
        }

        .custom-popup .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
        }

        .custom-popup .leaflet-popup-content {
            margin: 0;
        }

        .custom-popup .leaflet-popup-tip {
            background: white;
        }

        #indonesia-map {
            z-index: 1;
        }
    </style>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-br from-primary-600 to-blue-600">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    {{ __('Tertarik Menjadi Mitra Kami?') }}
                </h2>
                <p class="text-lg text-white/90 mb-8">
                    {{ __('Bergabunglah dengan jaringan mitra kesehatan kami yang terus berkembang dan rasakan keunggulan dalam solusi peralatan medis.') }}
                </p>
                <a href="{{ route('contact') }}" 
                    class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary-600 rounded-full font-semibold hover:bg-primary-50 transition-all duration-300 hover:scale-105 shadow-lg">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    {{ __('Hubungi Kami') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.frontend>
