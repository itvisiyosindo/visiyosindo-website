<x-layouts.frontend :title="($config['hero_title'] ?? 'Service') . ' - ' . config('app.name')">
    @php
        $services = array_values($config['services'] ?? []);
        $addresses = array_values($config['addresses'] ?? []);
        $gallerySlides = array_values($config['gallery'] ?? []);
        $warehouseSlides = array_values($config['warehouse_gallery'] ?? []);
        $technicians = array_values($config['technicians'] ?? []);
        $serviceIcons = [
            'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
            'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
            'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
            'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
        ];
    @endphp

    {{-- Scoped Service styles (prefix ass-, no Tailwind rebuild needed) --}}
    <style>
        .ass-wrap { max-width: 80rem; margin: 0 auto; padding: 0 1.25rem; position: relative; z-index: 2; }
        @media (min-width: 640px) { .ass-wrap { padding: 0 1.75rem; } }
        @media (min-width: 1024px) { .ass-wrap { padding: 0 2rem; } }

        /* Hero */
        .ass-hero {
            position: relative; overflow: hidden; padding: 8.5rem 0 5.5rem;
            background: linear-gradient(145deg, #0b1220 0%, #172554 52%, #0f172a 100%);
            color: #ffffff;
        }
        .ass-hero::before {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0.25;
            background-image: radial-gradient(rgba(148, 163, 184, 0.35) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .ass-hero-glow-1 {
            position: absolute; top: -6rem; left: -6rem; width: 24rem; height: 24rem; border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.35) 0%, rgba(37, 99, 235, 0) 70%); pointer-events: none;
        }
        .ass-hero-glow-2 {
            position: absolute; bottom: -8rem; right: -5rem; width: 28rem; height: 28rem; border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.25) 0%, rgba(6, 182, 212, 0) 70%); pointer-events: none;
        }
        .ass-hero-inner { text-align: center; max-width: 50rem; margin: 0 auto; }
        .ass-hero-pill {
            display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.45rem 1rem; border-radius: 999px;
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px); font-size: 0.8125rem; font-weight: 600; color: #e2e8f0; margin-bottom: 1.5rem;
        }
        .ass-hero-pill svg { width: 1rem; height: 1rem; color: #38bdf8; flex-shrink: 0; }
        .ass-hero-title {
            margin: 0 0 1.25rem; font-weight: 800; letter-spacing: -0.025em; line-height: 1.12;
            font-size: clamp(2.2rem, 4.6vw, 3.65rem); color: #ffffff;
        }
        .ass-hero-title span {
            background: linear-gradient(90deg, #60a5fa, #22d3ee);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .ass-hero-sub {
            margin: 0 auto 2rem; max-width: 42rem; font-size: clamp(1rem, 1.5vw, 1.15rem);
            line-height: 1.7; color: #cbd5e1;
        }
        .ass-hero-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.85rem; margin-bottom: 2.5rem; }
        .ass-btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.9rem 1.75rem; border-radius: 0.95rem; font-size: 0.9375rem; font-weight: 700;
            color: #ffffff; text-decoration: none; border: none; cursor: pointer;
            background: linear-gradient(135deg, #2563eb, #0891b2);
            box-shadow: 0 14px 28px -10px rgba(37, 99, 235, 0.65);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .ass-btn-primary:hover { transform: translateY(-2px); filter: brightness(1.06); box-shadow: 0 18px 34px -10px rgba(37, 99, 235, 0.75); }
        .ass-btn-glass {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.55rem;
            padding: 0.9rem 1.65rem; border-radius: 0.95rem; font-size: 0.9375rem; font-weight: 600;
            color: #ffffff; text-decoration: none;
            background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(8px); transition: background 0.2s ease, transform 0.2s ease;
        }
        .ass-btn-glass:hover { background: rgba(255, 255, 255, 0.18); transform: translateY(-2px); }
        .ass-btn-primary svg, .ass-btn-glass svg { width: 1.15rem; height: 1.15rem; flex-shrink: 0; }
        .ass-trust-strip {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.75rem 1.75rem;
            padding-top: 1.75rem; border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .ass-trust-item { display: inline-flex; align-items: center; gap: 0.45rem; font-size: 0.85rem; color: #cbd5e1; font-weight: 500; }
        .ass-trust-item svg { width: 1rem; height: 1rem; color: #34d399; flex-shrink: 0; }

        /* Section shared */
        .ass-section-light { padding: 5rem 0; background: #ffffff; color: #0f172a; }
        html.dark .ass-section-light { background: #0b1220; color: #f8fafc; }
        .ass-section-muted { padding: 5rem 0; background: #f8fafc; color: #0f172a; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        html.dark .ass-section-muted { background: #0f172a; color: #f8fafc; border-color: rgba(255, 255, 255, 0.06); }
        .ass-head { text-align: center; max-width: 42rem; margin: 0 auto 3.25rem; }
        .ass-eyebrow {
            display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.38rem 0.9rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
            color: #2563eb; background: #eff6ff; border: 1px solid #dbeafe; margin-bottom: 0.9rem;
        }
        html.dark .ass-eyebrow { color: #93c5fd; background: rgba(59, 130, 246, 0.14); border-color: rgba(96, 165, 250, 0.25); }
        .ass-eyebrow i { width: 0.38rem; height: 0.38rem; border-radius: 50%; background: currentColor; }
        .ass-title {
            margin: 0 0 0.75rem; font-weight: 800; letter-spacing: -0.025em; line-height: 1.18;
            font-size: clamp(1.75rem, 3.2vw, 2.6rem); color: #0f172a;
        }
        html.dark .ass-title { color: #ffffff; }
        .ass-title span {
            background: linear-gradient(90deg, #2563eb, #06b6d4);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        html.dark .ass-title span {
            background: linear-gradient(90deg, #60a5fa, #22d3ee);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .ass-desc { margin: 0; font-size: 1rem; line-height: 1.65; color: #64748b; }
        html.dark .ass-desc { color: #94a3b8; }

        /* Services Grid */
        .ass-services-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 768px) { .ass-services-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .ass-services-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1.75rem; } }

        .ass-service-card {
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 1.85rem; border-radius: 1.4rem;
            background: #f8fafc; border: 1px solid #e2e8f0;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.12);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        }
        html.dark .ass-service-card { background: rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .ass-service-card:hover {
            transform: translateY(-5px); background: #ffffff; border-color: #93c5fd;
            box-shadow: 0 22px 42px -18px rgba(37, 99, 235, 0.22);
        }
        html.dark .ass-service-card:hover { background: rgba(255, 255, 255, 0.07); border-color: rgba(96, 165, 250, 0.45); }

        .ass-card-media {
            position: relative; aspect-ratio: 16 / 10; border-radius: 1rem; overflow: hidden;
            margin-bottom: 1.25rem; background: #eff6ff; border: 1px solid #dbeafe;
        }
        html.dark .ass-card-media { background: rgba(30, 41, 59, 0.7); border-color: rgba(255, 255, 255, 0.08); }
        .ass-card-media img {
            width: 100%; height: 100%; object-fit: cover; display: block;
            transition: transform 0.45s ease;
        }
        .ass-service-card:hover .ass-card-media img { transform: scale(1.05); }
        .ass-card-media-placeholder {
            width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 0.55rem; padding: 1rem; text-align: center;
            background: linear-gradient(145deg, #eff6ff 0%, #f1f5f9 100%);
            border: 1.5px dashed #bfdbfe; border-radius: 1rem; box-sizing: border-box;
        }
        html.dark .ass-card-media-placeholder {
            background: linear-gradient(145deg, rgba(30, 58, 138, 0.22) 0%, rgba(15, 23, 42, 0.65) 100%);
            border-color: rgba(96, 165, 250, 0.25);
        }
        .ass-card-media-placeholder span { font-size: 0.75rem; font-weight: 600; color: #64748b; }
        html.dark .ass-card-media-placeholder span { color: #94a3b8; }
        .ass-card-num-overlay {
            position: absolute; top: 0.75rem; right: 0.75rem; z-index: 2;
            font-size: 0.75rem; font-weight: 800; letter-spacing: 0.06em; padding: 0.25rem 0.65rem; border-radius: 999px;
            color: #ffffff; background: rgba(15, 23, 42, 0.68); backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .ass-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.35rem; }
        .ass-card-icon {
            width: 3.1rem; height: 3.1rem; border-radius: 0.95rem;
            display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #2563eb, #0891b2); color: #ffffff;
            box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.5);
        }
        .ass-card-icon svg { width: 1.45rem; height: 1.45rem; }
        .ass-card-num {
            font-size: 0.78rem; font-weight: 800; letter-spacing: 0.06em; padding: 0.25rem 0.65rem; border-radius: 999px;
            color: #2563eb; background: #dbeafe;
        }
        html.dark .ass-card-num { color: #93c5fd; background: rgba(59, 130, 246, 0.18); }
        .ass-card-title { margin: 0 0 0.6rem; font-size: 1.18rem; font-weight: 700; color: #0f172a; line-height: 1.35; }
        html.dark .ass-card-title { color: #ffffff; }
        .ass-card-text { margin: 0; font-size: 0.92rem; line-height: 1.65; color: #475569; }
        html.dark .ass-card-text { color: #cbd5e1; }
        .ass-card-footer { margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; }
        html.dark .ass-card-footer { border-top-color: rgba(255, 255, 255, 0.08); }
        .ass-card-btn {
            width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;
            padding: 0.65rem 1rem; border-radius: 0.8rem; border: 1px solid #bfdbfe;
            background: #eff6ff; color: #2563eb; font-size: 0.84rem; font-weight: 600; cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .ass-card-btn:hover { background: #2563eb; color: #ffffff; border-color: #2563eb; }
        html.dark .ass-card-btn { background: rgba(59, 130, 246, 0.14); border-color: rgba(96, 165, 250, 0.3); color: #93c5fd; }
        html.dark .ass-card-btn:hover { background: #2563eb; color: #ffffff; border-color: #2563eb; }

        /* Technician Team */
        .ass-team-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
        @media (min-width: 640px) { .ass-team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (min-width: 1024px) { .ass-team-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.5rem; } }
        .ass-team-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.35rem; overflow: hidden;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.12);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s ease, box-shadow 0.3s ease;
        }
        html.dark .ass-team-card { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        .ass-team-card:hover {
            transform: translateY(-5px); border-color: #93c5fd;
            box-shadow: 0 20px 38px -18px rgba(37, 99, 235, 0.24);
        }
        html.dark .ass-team-card:hover { border-color: rgba(96, 165, 250, 0.45); }
        .ass-team-photo {
            aspect-ratio: 1 / 1; width: 100%; overflow: hidden;
            background: linear-gradient(155deg, #eff6ff 0%, #e2e8f0 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem;
        }
        html.dark .ass-team-photo { background: linear-gradient(155deg, #1e293b 0%, #0f172a 100%); }
        .ass-team-photo img {
            width: 100%; height: 100%; object-fit: cover; object-position: top center; display: block;
            transition: transform 0.45s ease;
        }
        .ass-team-card:hover .ass-team-photo img { transform: scale(1.04); }
        .ass-team-placeholder-icon {
            width: 4.5rem; height: 4.5rem; border-radius: 999px;
            background: rgba(37, 99, 235, 0.12); color: #2563eb;
            display: inline-flex; align-items: center; justify-content: center;
        }
        html.dark .ass-team-placeholder-icon { background: rgba(96, 165, 250, 0.16); color: #60a5fa; }
        .ass-team-placeholder-icon svg { width: 2.35rem; height: 2.35rem; }
        .ass-team-placeholder-text { font-size: 0.74rem; font-weight: 600; color: #64748b; }
        html.dark .ass-team-placeholder-text { color: #94a3b8; }
        .ass-team-body { padding: 1.25rem 1.15rem 1.35rem; text-align: center; }
        .ass-team-name { margin: 0 0 0.35rem; font-size: 1.08rem; font-weight: 700; color: #0f172a; line-height: 1.3; }
        html.dark .ass-team-name { color: #ffffff; }
        .ass-team-role {
            display: inline-block; padding: 0.25rem 0.75rem; border-radius: 999px;
            font-size: 0.75rem; font-weight: 600; color: #2563eb; background: #eff6ff; border: 1px solid #dbeafe;
        }
        html.dark .ass-team-role { color: #93c5fd; background: rgba(59, 130, 246, 0.15); border-color: rgba(96, 165, 250, 0.28); }

        /* Form + Contact Layout */
        .ass-contact-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 2rem; align-items: start; }
        @media (min-width: 1024px) {
            .ass-contact-grid { grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.9fr); gap: 2.25rem; }
        }
        .ass-panel {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1.5rem; padding: 2rem;
            box-shadow: 0 18px 40px -24px rgba(15, 23, 42, 0.14);
        }
        html.dark .ass-panel { background: #111c32; border-color: rgba(255, 255, 255, 0.09); box-shadow: none; }
        @media (min-width: 640px) { .ass-panel { padding: 2.25rem; } }
        .ass-panel-title { margin: 0 0 0.45rem; font-size: 1.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
        html.dark .ass-panel-title { color: #ffffff; }
        .ass-panel-sub { margin: 0 0 1.75rem; font-size: 0.9rem; line-height: 1.6; color: #64748b; }
        html.dark .ass-panel-sub { color: #94a3b8; }

        .ass-form-stack { display: flex; flex-direction: column; gap: 1.1rem; }
        .ass-form-row { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.1rem; }
        @media (min-width: 640px) { .ass-form-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .ass-label { display: block; font-size: 0.84rem; font-weight: 600; color: #334155; margin-bottom: 0.45rem; }
        html.dark .ass-label { color: #cbd5e1; }
        .ass-req { color: #ef4444; }
        .ass-input, .ass-textarea, .ass-select {
            width: 100%; box-sizing: border-box; padding: 0.72rem 0.95rem; border-radius: 0.8rem;
            border: 1px solid #cbd5e1; background: #f8fafc; color: #0f172a;
            font-size: 0.9rem; line-height: 1.5; outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .ass-input:focus, .ass-textarea:focus, .ass-select:focus {
            background: #ffffff; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
        }
        html.dark .ass-input, html.dark .ass-textarea, html.dark .ass-select {
            background: #1e293b; border-color: #334155; color: #f8fafc;
        }
        html.dark .ass-input:focus, html.dark .ass-textarea:focus, html.dark .ass-select:focus {
            background: #1e293b; border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
        }
        .ass-submit-btn {
            width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 0.6rem;
            margin-top: 0.4rem; padding: 0.95rem 1.5rem; border-radius: 0.95rem; border: none; cursor: pointer;
            background: linear-gradient(135deg, #16a34a, #059669); color: #ffffff;
            font-size: 0.95rem; font-weight: 700; box-shadow: 0 14px 28px -12px rgba(22, 163, 74, 0.6);
            transition: transform 0.2s ease, filter 0.2s ease;
        }
        .ass-submit-btn:hover { transform: translateY(-2px); filter: brightness(1.05); }
        .ass-submit-btn svg { width: 1.2rem; height: 1.2rem; }

        /* Contact Cards */
        .ass-info-list { display: flex; flex-direction: column; gap: 1rem; }
        .ass-info-item {
            display: flex; align-items: flex-start; gap: 0.95rem; padding: 1.05rem; border-radius: 1rem;
            background: #f8fafc; border: 1px solid #e2e8f0;
        }
        html.dark .ass-info-item { background: rgba(255, 255, 255, 0.04); border-color: rgba(255, 255, 255, 0.08); }
        .ass-info-icon {
            width: 2.75rem; height: 2.75rem; border-radius: 0.8rem; flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .ass-info-icon svg { width: 1.3rem; height: 1.3rem; }
        .ass-icon-blue { background: #dbeafe; color: #2563eb; }
        .ass-icon-green { background: #d1fae5; color: #059669; }
        .ass-icon-purple { background: #ede9fe; color: #7c3aed; }
        html.dark .ass-icon-blue { background: rgba(59, 130, 246, 0.18); color: #60a5fa; }
        html.dark .ass-icon-green { background: rgba(16, 185, 129, 0.18); color: #34d399; }
        html.dark .ass-icon-purple { background: rgba(139, 92, 246, 0.18); color: #a78bfa; }
        .ass-info-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin-bottom: 0.25rem; }
        html.dark .ass-info-label { color: #94a3b8; }
        .ass-info-link { display: block; font-size: 0.95rem; font-weight: 700; color: #0f172a; text-decoration: none; word-break: break-word; }
        html.dark .ass-info-link { color: #f8fafc; }
        .ass-info-link:hover { color: #2563eb; }
        .ass-info-link-wa { color: #059669; }
        html.dark .ass-info-link-wa { color: #34d399; }
        .ass-addr-list { display: flex; flex-direction: column; gap: 0.65rem; margin-top: 0.45rem; }
        .ass-addr-card {
            padding: 0.7rem 0.85rem; border-radius: 0.75rem;
            background: #ffffff; border: 1px solid #e2e8f0;
        }
        html.dark .ass-addr-card { background: rgba(15, 23, 42, 0.65); border-color: rgba(255, 255, 255, 0.08); }
        .ass-addr-name { font-size: 0.86rem; font-weight: 700; color: #0f172a; }
        html.dark .ass-addr-name { color: #ffffff; }
        .ass-addr-detail { font-size: 0.78rem; color: #64748b; margin-top: 0.15rem; line-height: 1.5; }
        html.dark .ass-addr-detail { color: #94a3b8; }

        /* Gallery Slider */
        .ass-stage-wrap { max-width: 58rem; margin: 0 auto; }
        .ass-stage {
            position: relative; height: 22rem; border-radius: 1.5rem; overflow: hidden;
            background: #0f172a; border: 1px solid #e2e8f0;
            box-shadow: 0 24px 50px -24px rgba(15, 23, 42, 0.35);
        }
        html.dark .ass-stage { border-color: rgba(255, 255, 255, 0.1); }
        @media (min-width: 640px) { .ass-stage { height: 31rem; } }
        .ass-slide { position: absolute; inset: 0; cursor: zoom-in; }
        .ass-slide-bg {
            position: absolute; inset: -1.5rem; width: calc(100% + 3rem); height: calc(100% + 3rem);
            object-fit: cover; filter: blur(22px) brightness(0.45); transform: scale(1.08); pointer-events: none;
        }
        .ass-slide-img {
            position: relative; z-index: 1; width: 100%; height: 100%; object-fit: contain; display: block;
        }
        .ass-slide-caption {
            position: absolute; z-index: 2; left: 0; right: 0; bottom: 0;
            padding: 2.25rem 1.5rem 1.25rem;
            background: linear-gradient(180deg, rgba(2, 6, 23, 0) 0%, rgba(2, 6, 23, 0.85) 100%);
            display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem;
        }
        .ass-slide-title { margin: 0; color: #ffffff; font-size: 1rem; font-weight: 600; line-height: 1.4; }
        .ass-slide-hint {
            flex-shrink: 0; font-size: 0.72rem; font-weight: 600; color: #e2e8f0;
            background: rgba(255, 255, 255, 0.16); backdrop-filter: blur(6px);
            padding: 0.3rem 0.7rem; border-radius: 999px;
        }
        .ass-counter {
            position: absolute; top: 1rem; right: 1rem; z-index: 3;
            padding: 0.3rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700;
            color: #ffffff; background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .ass-nav-btn {
            position: absolute; top: 50%; transform: translateY(-50%); z-index: 3;
            width: 2.85rem; height: 2.85rem; border-radius: 999px; border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(8px); color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .ass-nav-btn:hover { background: rgba(37, 99, 235, 0.85); transform: translateY(-50%) scale(1.06); }
        .ass-nav-prev { left: 1rem; }
        .ass-nav-next { right: 1rem; }
        .ass-nav-btn svg { width: 1.35rem; height: 1.35rem; }

        .ass-thumbs {
            display: flex; flex-wrap: wrap; justify-content: center; gap: 0.6rem; margin-top: 1.15rem;
        }
        .ass-thumb {
            width: 4.75rem; height: 3.5rem; border-radius: 0.7rem; overflow: hidden; padding: 0;
            border: 2px solid transparent; background: #0f172a; opacity: 0.58; cursor: pointer;
            transition: opacity 0.2s ease, transform 0.2s ease, border-color 0.2s ease;
        }
        .ass-thumb:hover { opacity: 0.9; }
        .ass-thumb.is-active { opacity: 1; border-color: #2563eb; transform: translateY(-2px); box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.55); }
        .ass-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Lightbox */
        .ass-lightbox {
            position: fixed; inset: 0; z-index: 9999; background: rgba(2, 6, 23, 0.92);
            backdrop-filter: blur(6px); display: flex; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .ass-lightbox-inner { position: relative; max-width: 60rem; width: 100%; text-align: center; }
        .ass-lightbox-img { max-height: 80vh; max-width: 100%; margin: 0 auto; border-radius: 1rem; object-fit: contain; box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6); }
        .ass-lightbox-close {
            position: absolute; top: -2.75rem; right: 0; background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.2); color: #ffffff; border-radius: 999px;
            width: 2.35rem; height: 2.35rem; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;
        }
        .ass-lightbox-close:hover { background: rgba(255, 255, 255, 0.28); }
        .ass-lightbox-cap { color: #e2e8f0; font-size: 0.92rem; font-weight: 500; margin-top: 0.85rem; }
    </style>

    <div
        x-data="{
            nama: '',
            telp: '',
            instansi: '',
            alamat: '',
            modality: '',
            serialNo: '',
            problem: @js($services[0]['title'] ?? 'Garansi Resmi'),
            waNumber: @js($waNumber),
            selectService(title) {
                this.problem = title;
                const el = document.getElementById('form-pelayanan');
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            },
            submitToWhatsapp() {
                const lines = [
                    'Halo Tim Service PT Visi Yosindo Medikal,',
                    'Saya ingin mengajukan laporan layanan:',
                    '',
                    '• Nama Pelapor: ' + this.nama,
                    '• No. Telp/WA: ' + this.telp,
                    '• Instansi: ' + this.instansi,
                    '• Alamat: ' + this.alamat,
                    '• Modality/Alat: ' + this.modality,
                    '• Serial No (SN): ' + this.serialNo,
                    '• Problem / Layanan: ' + this.problem,
                ];
                const url = 'https://wa.me/' + this.waNumber + '?text=' + encodeURIComponent(lines.join('\n'));
                window.open(url, '_blank', 'noopener,noreferrer');
            }
        }"
    >
        {{-- Hero Section --}}
        <section class="ass-hero">
            <div class="ass-hero-glow-1"></div>
            <div class="ass-hero-glow-2"></div>
            <div class="ass-wrap">
                <div class="ass-hero-inner">
                    <span class="ass-hero-pill">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>PT Visi Yosindo Medikal</span>
                    </span>

                    @php
                        $heroTitle = trim($config['hero_title'] ?? 'Service');
                        $heroWords = preg_split('/\s+/', $heroTitle);
                        $heroLast = array_pop($heroWords);
                        $heroFirst = implode(' ', $heroWords);
                    @endphp
                    <h1 class="ass-hero-title">
                        {{ $heroFirst }}@if($heroLast !== '') <span>{{ $heroLast }}</span>@endif
                    </h1>
                    <p class="ass-hero-sub">
                        {{ $config['hero_subtitle'] ?? 'Layanan purna jual profesional untuk menjamin keandalan, keamanan, dan keberlangsungan operasional alat kesehatan Anda.' }}
                    </p>

                    <div class="ass-hero-actions">
                        <a href="#form-pelayanan" class="ass-btn-primary">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Ajukan Layanan</span>
                        </a>
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="ass-btn-glass">
                            <svg fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            <span>WhatsApp Teknisi</span>
                        </a>
                    </div>

                    <div class="ass-trust-strip">
                        <span class="ass-trust-item">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" /></svg>
                            Garansi Resmi
                        </span>
                        <span class="ass-trust-item">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" /></svg>
                            Teknisi Berpengalaman
                        </span>
                        <span class="ass-trust-item">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" /></svg>
                            Jaminan Sparepart Hingga 10 Tahun
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Jenis Layanan --}}
        <section class="ass-section-light">
            <div class="ass-wrap">
                <div class="ass-head">
                    <span class="ass-eyebrow"><i></i> Jenis Layanan</span>
                    <h2 class="ass-title">Solusi <span>Service</span></h2>
                    <p class="ass-desc">
                        Enam layanan purna jual terpadu untuk menjaga peralatan medis Anda tetap akurat, aman, dan siap pakai setiap saat.
                    </p>
                </div>

                <div class="ass-services-grid">
                    @foreach($services as $index => $service)
                        @php
                            $iconPath = $serviceIcons[$index % count($serviceIcons)];
                            $serviceImg = trim((string) ($service['image'] ?? ''));
                        @endphp
                        <div class="ass-service-card">
                            <div>
                                <div class="ass-card-media">
                                    <span class="ass-card-num-overlay">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    @if($serviceImg !== '')
                                        <img src="{{ $serviceImg }}" alt="{{ $service['title'] }}" loading="lazy" decoding="async">
                                    @else
                                        <div class="ass-card-media-placeholder">
                                            <div class="ass-card-icon">
                                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="{{ $iconPath }}" />
                                                </svg>
                                            </div>
                                            <span>Foto layanan segera hadir</span>
                                        </div>
                                    @endif
                                </div>
                                <h3 class="ass-card-title">{{ $service['title'] }}</h3>
                                <p class="ass-card-text">{{ $service['description'] }}</p>
                            </div>
                            <div class="ass-card-footer">
                                <button type="button" class="ass-card-btn" @click="selectService(@js($service['title']))">
                                    <span>Ajukan Layanan Ini</span>
                                    <span>→</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Technician Team --}}
        @if(count($technicians) > 0)
        <section class="ass-section-muted">
            <div class="ass-wrap">
                <div class="ass-head">
                    <span class="ass-eyebrow"><i></i> Technician Team</span>
                    <h2 class="ass-title">Tim <span>Teknisi Kami</span></h2>
                    <p class="ass-desc">
                        Didukung oleh tim teknisi profesional dan tersertifikasi yang siap menangani instalasi, perawatan, dan perbaikan alat kesehatan Anda.
                    </p>
                </div>

                <div class="ass-team-grid">
                    @foreach($technicians as $tech)
                        @php $techPhoto = trim((string) ($tech['photo'] ?? '')); @endphp
                        <div class="ass-team-card">
                            <div class="ass-team-photo">
                                @if($techPhoto !== '')
                                    <img src="{{ $techPhoto }}" alt="{{ $tech['name'] }} - {{ $tech['title'] }}" loading="lazy" decoding="async">
                                @else
                                    <div class="ass-team-placeholder-icon">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <span class="ass-team-placeholder-text">Foto segera hadir</span>
                                @endif
                            </div>
                            <div class="ass-team-body">
                                <h3 class="ass-team-name">{{ $tech['name'] }}</h3>
                                <span class="ass-team-role">{{ $tech['title'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        {{-- Form Pelayanan & Info Kontak --}}
        <section id="form-pelayanan" class="ass-section-light">
            <div class="ass-wrap">
                <div class="ass-contact-grid">
                    {{-- Form Pelayanan --}}
                    <div class="ass-panel">
                        <span class="ass-eyebrow"><i></i> Form Pelayanan</span>
                        <h2 class="ass-panel-title">Ajukan Permintaan Layanan</h2>
                        <p class="ass-panel-sub">
                            Isi data alat dan kendala Anda di bawah ini. Laporan akan otomatis terformat dan langsung terkirim ke WhatsApp tim Service kami.
                        </p>

                        <form @submit.prevent="submitToWhatsapp()" class="ass-form-stack">
                            <div class="ass-form-row">
                                <div>
                                    <label class="ass-label">Nama Pelapor <span class="ass-req">*</span></label>
                                    <input type="text" x-model="nama" required placeholder="Nama lengkap pelapor" class="ass-input">
                                </div>
                                <div>
                                    <label class="ass-label">No. Telp / WA <span class="ass-req">*</span></label>
                                    <input type="text" x-model="telp" required placeholder="08xxxxxxxxxx" class="ass-input">
                                </div>
                            </div>

                            <div>
                                <label class="ass-label">Instansi <span class="ass-req">*</span></label>
                                <input type="text" x-model="instansi" required placeholder="Nama Rumah Sakit / Klinik / Instansi" class="ass-input">
                            </div>

                            <div>
                                <label class="ass-label">Alamat <span class="ass-req">*</span></label>
                                <textarea x-model="alamat" required rows="2" placeholder="Alamat lengkap lokasi alat" class="ass-textarea"></textarea>
                            </div>

                            <div class="ass-form-row">
                                <div>
                                    <label class="ass-label">Modality / Alat <span class="ass-req">*</span></label>
                                    <input type="text" x-model="modality" required placeholder="Contoh: Mobile X-Ray, DR Panel, CR" class="ass-input">
                                </div>
                                <div>
                                    <label class="ass-label">Serial No (SN) <span class="ass-req">*</span></label>
                                    <input type="text" x-model="serialNo" required placeholder="Nomor seri pada unit alat" class="ass-input">
                                </div>
                            </div>

                            <div>
                                <label class="ass-label">Problem / Jenis Layanan <span class="ass-req">*</span></label>
                                <select x-model="problem" required class="ass-select">
                                    @foreach($services as $service)
                                        <option value="{{ $service['title'] }}">{{ $service['title'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="ass-submit-btn">
                                <svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                <span>Kirim Laporan via WhatsApp</span>
                            </button>
                        </form>
                    </div>

                    {{-- Info Kontak --}}
                    <div class="ass-panel">
                        <span class="ass-eyebrow"><i></i> Info Kontak</span>
                        <h2 class="ass-panel-title">Hubungi Tim ASS</h2>
                        <p class="ass-panel-sub">
                            Layanan bantuan teknis dan koordinasi sparepart siap melayani Anda melalui saluran resmi berikut.
                        </p>

                        <div class="ass-info-list">
                            <div class="ass-info-item">
                                <div class="ass-info-icon ass-icon-blue">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div style="min-width: 0;">
                                    <div class="ass-info-label">Email</div>
                                    <a href="mailto:{{ $config['contact_email'] ?? 'admin@visiyosindo.com' }}" class="ass-info-link">
                                        {{ $config['contact_email'] ?? 'admin@visiyosindo.com' }}
                                    </a>
                                </div>
                            </div>

                            <div class="ass-info-item">
                                <div class="ass-info-icon ass-icon-green">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div style="min-width: 0;">
                                    <div class="ass-info-label">WhatsApp &amp; Telepon</div>
                                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="ass-info-link ass-info-link-wa">
                                        WA Teknisi: {{ $config['contact_whatsapp'] ?? '+62 896-3098-5976' }}
                                    </a>
                                    @if(!empty($config['contact_phone']))
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $config['contact_phone']) }}" class="ass-info-link" style="font-size: 0.88rem; margin-top: 0.25rem; font-weight: 600;">
                                            Telp: {{ $config['contact_phone'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="ass-info-item">
                                <div class="ass-info-icon ass-icon-purple">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div class="ass-info-label">Alamat &amp; Warehouse</div>
                                    <div class="ass-addr-list">
                                        @foreach($addresses as $addr)
                                            <div class="ass-addr-card">
                                                <div class="ass-addr-name">{{ $addr['label'] }}</div>
                                                @if(!empty($addr['detail']))
                                                    <div class="ass-addr-detail">{{ $addr['detail'] }}</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 1.25rem;">
                            <x-frontend.contact-barcode-card slot-key="after_sales_teknisi" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Galeri Dokumentasi (Slide) --}}
        @if(count($gallerySlides) > 0)
        <section class="ass-section-muted">
            <div class="ass-wrap">
                <div class="ass-head">
                    <span class="ass-eyebrow"><i></i> Dokumentasi</span>
                    <h2 class="ass-title">Galeri <span>Service</span></h2>
                    <p class="ass-desc">
                        Dokumentasi instalasi, uji fungsi, maintenance, dan kunjungan teknisi kami di rumah sakit &amp; klinik mitra.
                    </p>
                </div>

                <div
                    class="ass-stage-wrap"
                    x-data="{
                        activeSlide: 0,
                        slides: @js($gallerySlides),
                        lightboxOpen: false,
                        interval: null,
                        init() {
                            if (this.slides.length > 1) this.startAuto();
                        },
                        startAuto() {
                            clearInterval(this.interval);
                            this.interval = setInterval(() => {
                                if (!this.lightboxOpen) {
                                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                                }
                            }, 5000);
                        },
                        goTo(i) { this.activeSlide = i; this.startAuto(); },
                        prev() { this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1; this.startAuto(); },
                        next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length; this.startAuto(); }
                    }"
                    @keydown.escape.window="lightboxOpen = false"
                >
                    <div class="ass-stage">
                        <span class="ass-counter" x-text="(activeSlide + 1) + ' / ' + slides.length"></span>

                        <template x-for="(slide, index) in slides" :key="index">
                            <div
                                x-show="activeSlide === index"
                                x-transition.opacity.duration.400ms
                                class="ass-slide"
                                @click="lightboxOpen = true"
                            >
                                <img :src="slide.image" alt="" aria-hidden="true" class="ass-slide-bg">
                                <img :src="slide.image" :alt="slide.caption || 'Dokumentasi ASS'" class="ass-slide-img">
                                <div class="ass-slide-caption">
                                    <p class="ass-slide-title" x-text="slide.caption || 'Dokumentasi Service'"></p>
                                    <span class="ass-slide-hint">Klik perbesar</span>
                                </div>
                            </div>
                        </template>

                        <button type="button" class="ass-nav-btn ass-nav-prev" @click.stop="prev()" aria-label="Slide sebelumnya">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button type="button" class="ass-nav-btn ass-nav-next" @click.stop="next()" aria-label="Slide berikutnya">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>

                    <div class="ass-thumbs">
                        <template x-for="(slide, index) in slides" :key="'thumb-' + index">
                            <button type="button" @click="goTo(index)" class="ass-thumb" :class="activeSlide === index && 'is-active'">
                                <img :src="slide.image" :alt="slide.caption || 'Thumb'">
                            </button>
                        </template>
                    </div>

                    {{-- Lightbox --}}
                    <div x-show="lightboxOpen" x-cloak x-transition.opacity @click.self="lightboxOpen = false" class="ass-lightbox">
                        <div class="ass-lightbox-inner">
                            <button type="button" @click="lightboxOpen = false" class="ass-lightbox-close" aria-label="Tutup">
                                <svg style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <img :src="slides[activeSlide]?.image" :alt="slides[activeSlide]?.caption" class="ass-lightbox-img">
                            <p x-text="slides[activeSlide]?.caption" class="ass-lightbox-cap"></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif

        {{-- Warehouse Gallery --}}
        <section class="ass-section-light">
            <div class="ass-wrap">
                <div class="ass-head">
                    <span class="ass-eyebrow"><i></i> Fasilitas &amp; Stok</span>
                    <h2 class="ass-title">Warehouse <span>Gallery</span></h2>
                    <p class="ass-desc">
                        Dokumentasi fasilitas gudang, penyimpanan unit, dan kesiapan stok suku cadang PT Visi Yosindo Medikal.
                    </p>
                </div>

                @if(count($warehouseSlides) > 0)
                    <div
                        class="ass-stage-wrap"
                        x-data="{
                            activeSlide: 0,
                            slides: @js($warehouseSlides),
                            lightboxOpen: false,
                            interval: null,
                            init() {
                                if (this.slides.length > 1) this.startAuto();
                            },
                            startAuto() {
                                clearInterval(this.interval);
                                this.interval = setInterval(() => {
                                    if (!this.lightboxOpen) {
                                        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                                    }
                                }, 5000);
                            },
                            goTo(i) { this.activeSlide = i; this.startAuto(); },
                            prev() { this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1; this.startAuto(); },
                            next() { this.activeSlide = (this.activeSlide + 1) % this.slides.length; this.startAuto(); }
                        }"
                        @keydown.escape.window="lightboxOpen = false"
                    >
                        <div class="ass-stage">
                            <span class="ass-counter" x-text="(activeSlide + 1) + ' / ' + slides.length"></span>

                            <template x-for="(slide, index) in slides" :key="'wh-' + index">
                                <div
                                    x-show="activeSlide === index"
                                    x-transition.opacity.duration.400ms
                                    class="ass-slide"
                                    @click="lightboxOpen = true"
                                >
                                    <img :src="slide.image" alt="" aria-hidden="true" class="ass-slide-bg">
                                    <img :src="slide.image" :alt="slide.caption || 'Warehouse Gallery'" class="ass-slide-img">
                                    <div class="ass-slide-caption">
                                        <p class="ass-slide-title" x-text="slide.caption || 'Dokumentasi Warehouse'"></p>
                                        <span class="ass-slide-hint">Klik perbesar</span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="slides.length > 1">
                                <div>
                                    <button type="button" class="ass-nav-btn ass-nav-prev" @click.stop="prev()" aria-label="Slide sebelumnya">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7" /></svg>
                                    </button>
                                    <button type="button" class="ass-nav-btn ass-nav-next" @click.stop="next()" aria-label="Slide berikutnya">
                                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7" /></svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <template x-if="slides.length > 1">
                            <div class="ass-thumbs">
                                <template x-for="(slide, index) in slides" :key="'wh-thumb-' + index">
                                    <button type="button" @click="goTo(index)" class="ass-thumb" :class="activeSlide === index && 'is-active'">
                                        <img :src="slide.image" :alt="slide.caption || 'Thumb'">
                                    </button>
                                </template>
                            </div>
                        </template>

                        {{-- Lightbox --}}
                        <div x-show="lightboxOpen" x-cloak x-transition.opacity @click.self="lightboxOpen = false" class="ass-lightbox">
                            <div class="ass-lightbox-inner">
                                <button type="button" @click="lightboxOpen = false" class="ass-lightbox-close" aria-label="Tutup">
                                    <svg style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                                <img :src="slides[activeSlide]?.image" :alt="slides[activeSlide]?.caption" class="ass-lightbox-img">
                                <p x-text="slides[activeSlide]?.caption" class="ass-lightbox-cap"></p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="ass-stage-wrap">
                        <div style="border: 2px dashed #cbd5e1; border-radius: 1.25rem; padding: 3.5rem 1.5rem; text-align: center; background: #f8fafc;">
                            <div style="width: 3.5rem; height: 3.5rem; border-radius: 1rem; background: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                                <svg style="width: 1.75rem; height: 1.75rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p style="margin: 0; font-size: 1rem; font-weight: 700; color: #0f172a;">Foto Warehouse Gallery segera hadir</p>
                            <p style="margin: 0.4rem 0 0; font-size: 0.875rem; color: #64748b;">Dokumentasi fasilitas warehouse dapat diunggah melalui Panel Admin &rarr; Service (ASS).</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.frontend>
