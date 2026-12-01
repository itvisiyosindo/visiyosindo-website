<x-layouts.frontend
    :title="__('Alamat Kantor') . ' - ' . config('app.name')"
    :description="__('Alamat kantor pusat dan kantor pemasaran PT Visi Yosindo Medikal beserta kontak dan lokasi di Google Maps.')"
>
    {{-- Hero --}}
    <section class="relative pt-32 pb-10 lg:pt-40 lg:pb-14 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-100 via-blue-50 to-blue-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 dark:text-white mb-6 leading-tight">
                    {{ __('Alamat') }} <span class="bg-gradient-to-r from-primary-600 to-blue-600 bg-clip-text text-transparent">{{ __('Kantor') }}</span>
                </h1>
                <p class="text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                    {{ __('Temukan kantor PT Visi Yosindo Medikal terdekat dan buka lokasinya langsung di Google Maps.') }}
                </p>
            </div>
        </div>
    </section>

    <x-frontend.offices-section :offices="$offices" />
</x-layouts.frontend>
