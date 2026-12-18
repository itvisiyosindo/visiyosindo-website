@props([
    'slotKey' => null,
    'barcodeData' => null,
    'compact' => false,
])

@php
    $data = is_array($barcodeData) ? $barcodeData : ($slotKey ? \App\Models\ContactBarcode::getSlot($slotKey) : null);
    $isActive = is_array($data) && !empty($data['is_active']);
    $waUrl = $isActive ? \App\Models\ContactBarcode::normalizeWhatsappUrl($data['whatsapp'] ?? '') : null;
    $imgUrl = $isActive ? trim((string) ($data['image'] ?? '')) : '';
    $badge = $isActive ? trim((string) ($data['badge'] ?? '')) : '';
    $title = $isActive ? trim((string) ($data['title'] ?? '')) : '';
    $desc = $isActive ? trim((string) ($data['description'] ?? '')) : '';
    $btnText = $isActive ? (trim((string) ($data['button_text'] ?? 'Klik WA')) ?: 'Klik WA') : 'Klik WA';
@endphp

@if($isActive)
    @once
        <style>
            .vbc-card {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 0.95rem 1.1rem;
                border-radius: 1.1rem;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                box-shadow: 0 10px 24px -16px rgba(15, 23, 42, 0.14);
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .vbc-card:hover {
                border-color: #86efac;
                box-shadow: 0 14px 28px -16px rgba(22, 163, 74, 0.2);
            }
            html.dark .vbc-card {
                background: rgba(15, 23, 42, 0.72);
                border-color: rgba(255, 255, 255, 0.12);
                box-shadow: none;
            }
            html.dark .vbc-card:hover {
                border-color: rgba(74, 222, 128, 0.45);
            }
            .vbc-card.vbc-compact {
                padding: 0.8rem 0.95rem;
                gap: 0.85rem;
            }
            .vbc-qr-wrap {
                flex: 0 0 auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.25rem;
            }
            .vbc-qr-box {
                width: 5.25rem;
                height: 5.25rem;
                border-radius: 0.75rem;
                background: #ffffff;
                border: 1.5px solid #e2e8f0;
                padding: 0.3rem;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
            }
            .vbc-compact .vbc-qr-box {
                width: 4.5rem;
                height: 4.5rem;
            }
            .vbc-qr-box img {
                width: 100%;
                height: 100%;
                object-fit: contain;
                display: block;
            }
            .vbc-qr-placeholder {
                width: 100%;
                height: 100%;
                border-radius: 0.5rem;
                border: 1.5px dashed #cbd5e1;
                background: #f8fafc;
                color: #64748b;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.15rem;
                font-size: 0.62rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-align: center;
            }
            .vbc-qr-placeholder svg {
                width: 1.55rem;
                height: 1.55rem;
                color: #94a3b8;
            }
            .vbc-scan-label {
                font-size: 0.62rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #475569;
            }
            html.dark .vbc-scan-label {
                color: #94a3b8;
            }
            .vbc-body {
                min-width: 0;
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 0.3rem;
            }
            .vbc-badge {
                display: inline-block;
                padding: 0.18rem 0.6rem;
                border-radius: 999px;
                background: #d1fae5;
                color: #047857;
                font-size: 0.66rem;
                font-weight: 700;
                letter-spacing: 0.04em;
                text-transform: uppercase;
                line-height: 1.3;
            }
            html.dark .vbc-badge {
                background: rgba(16, 185, 129, 0.2);
                color: #6ee7b7;
            }
            .vbc-title {
                margin: 0;
                font-size: 1rem;
                font-weight: 700;
                color: #0f172a;
                line-height: 1.25;
            }
            .vbc-compact .vbc-title {
                font-size: 0.94rem;
            }
            html.dark .vbc-title {
                color: #ffffff;
            }
            .vbc-desc {
                margin: 0;
                font-size: 0.78rem;
                line-height: 1.45;
                color: #64748b;
            }
            html.dark .vbc-desc {
                color: #94a3b8;
            }
            .vbc-wa-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                margin-top: 0.2rem;
                padding: 0.38rem 0.85rem;
                border-radius: 999px;
                background: #16a34a;
                color: #ffffff !important;
                font-size: 0.76rem;
                font-weight: 700;
                text-decoration: none;
                transition: background 0.18s ease, transform 0.18s ease;
            }
            .vbc-wa-btn:hover {
                background: #15803d;
                transform: translateY(-1px);
            }
            .vbc-wa-btn svg {
                width: 0.9rem;
                height: 0.9rem;
                flex-shrink: 0;
            }
        </style>
    @endonce

    <div {{ $attributes->merge(['class' => 'vbc-card' . ($compact ? ' vbc-compact' : '')]) }}>
        <div class="vbc-qr-wrap">
            <div class="vbc-qr-box">
                @if($imgUrl !== '')
                    <img src="{{ $imgUrl }}" alt="Barcode {{ $title ?: 'Kontak' }}" loading="lazy" decoding="async">
                @else
                    <div class="vbc-qr-placeholder">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h6v6H4V4zm10 0h6v6h-6V4zM4 14h6v6H4v-6zm10 3h2m4 0h-2m0-3v6" />
                        </svg>
                        <span>QR CODE</span>
                    </div>
                @endif
            </div>
            <span class="vbc-scan-label">SCAN ME</span>
        </div>

        <div class="vbc-body">
            @if($badge !== '')
                <span class="vbc-badge">{{ $badge }}</span>
            @endif
            @if($title !== '')
                <h4 class="vbc-title">{{ $title }}</h4>
            @endif
            @if($desc !== '')
                <p class="vbc-desc">{{ $desc }}</p>
            @endif
            @if($waUrl)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="vbc-wa-btn">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                    </svg>
                    <span>{{ $btnText }}</span>
                </a>
            @endif
        </div>
    </div>
@endif
