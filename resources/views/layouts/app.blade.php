<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('multisite-demo.name', 'Demo Preview') }} &mdash; SuryaCMS</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- atau jika pakai CDN --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

    <style>
        :root {
            --c-bg:        #0d0f12;
            --c-surface:   #151820;
            --c-border:    #252933;
            --c-border-hi: #363d4e;
            --c-text:      #e2e6f0;
            --c-muted:     #5a6278;
            --c-accent:    #4f7cff;
            --c-accent-hi: #6e95ff;
            --c-success:   #2ec79a;
            --c-warn:      #f6c94e;
            --c-danger:    #f05a5a;
        }

        *, *::before, *::after { box-sizing: border-box; }

        html, body {
            margin: 0; padding: 0;
            height: 100%;
            background: var(--c-bg);
            color: var(--c-text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--c-border-hi); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--c-muted); }

        /* Livewire loading bar */
        [wire\:loading] { display: none; }
        .nprogress-bar {
            background: var(--c-accent) !important;
        }
    </style>

    @livewireStyles
</head>
<body class="flex flex-col h-screen overflow-hidden">

    {{-- Top Menubar --}}
    <header style="
        height: 44px;
        background: var(--c-surface);
        border-bottom: 1px solid var(--c-border);
        display: flex;
        align-items: center;
        padding: 0 1rem;
        gap: 0.75rem;
        flex-shrink: 0;
        z-index: 50;
    ">
        {{-- Wordmark / Logo --}}
        <div style="display:flex;align-items:center;gap:0.5rem;margin-right:0.5rem;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                <rect width="24" height="24" rx="6" fill="var(--c-accent)" opacity=".15"/>
                <path d="M7 8h10M7 12h6M7 16h8" stroke="var(--c-accent)" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <span style="font-weight:600;font-size:13px;letter-spacing:-.01em;color:var(--c-text);">
                Surya<span style="color:var(--c-accent);">CMS</span>
            </span>
            <span style="
                background: var(--c-border);
                color: var(--c-muted);
                font-size:10px;
                font-family:'DM Mono',monospace;
                padding: 1px 6px;
                border-radius: 4px;
                letter-spacing:.03em;
            ">DEMO</span>
        </div>

        <div style="width:1px;height:20px;background:var(--c-border);"></div>

        {{-- Breadcrumb slot (opsional) --}}
        <div style="flex:1;overflow:hidden;">
            @yield('breadcrumb')
        </div>

        {{-- Kanan: actions global --}}
        <div style="display:flex;align-items:center;gap:0.5rem;">
            @yield('header-actions')

            {{-- Link ke halaman utama --}}
            <a href="{{ url('/') }}" target="_blank" title="Buka situs" style="
                display:flex;align-items:center;justify-content:center;
                width:30px;height:30px;border-radius:6px;
                border:1px solid var(--c-border);
                color:var(--c-muted);
                transition: all .15s;
                text-decoration:none;
            " onmouseover="this.style.borderColor='var(--c-border-hi)';this.style.color='var(--c-text)'"
               onmouseout="this.style.borderColor='var(--c-border)';this.style.color='var(--c-muted)'">
                <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
                    <path d="M6 3H3a1 1 0 00-1 1v9a1 1 0 001 1h9a1 1 0 001-1v-3M10 2h4m0 0v4m0-4L7 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>
    </header>

    {{-- Content area --}}
    <main style="flex:1;overflow:hidden;display:flex;flex-direction:column;">
        {{ $slot }}
    </main>

    @livewireScripts

    <script>
        // Global helper: flash toast dari Livewire event
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('notify', ({ type = 'info', message }) => {
                showToast(type, message);
            });
        });

        function showToast(type, message) {
            const colors = {
                success: 'var(--c-success)',
                error:   'var(--c-danger)',
                warning: 'var(--c-warn)',
                info:    'var(--c-accent)',
            };
            const toast = document.createElement('div');
            toast.style.cssText = `
                position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;
                background:var(--c-surface);border:1px solid ${colors[type] ?? colors.info};
                color:var(--c-text);padding:.625rem 1rem;border-radius:8px;
                font-size:13px;box-shadow:0 8px 24px rgba(0,0,0,.4);
                display:flex;align-items:center;gap:.5rem;
                animation:slideUp .2s ease;
            `;
            const dot = document.createElement('span');
            dot.style.cssText = `width:6px;height:6px;border-radius:50%;background:${colors[type] ?? colors.info};flex-shrink:0;`;
            toast.appendChild(dot);
            toast.appendChild(document.createTextNode(message));
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity .3s';
                setTimeout(() => toast.remove(), 300);
            }, 3200);
        }
    </script>

    <style>
        @keyframes slideUp {
            from { transform: translateY(8px); opacity:0; }
            to   { transform: translateY(0);   opacity:1; }
        }
    </style>
</body>
</html>
