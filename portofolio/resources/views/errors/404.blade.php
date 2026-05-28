<!DOCTYPE html>
<html lang="{{ session('locale', 'en') }}" style="color-scheme: light; background-color: #ffffff;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - {{ session('locale', 'en') === 'en' ? 'Page Not Found' : 'Halaman Tidak Ditemukan' }}</title>
    <meta name="description" content="Page not found - the requested resource does not exist.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html { color-scheme: light !important; }
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #ffffff !important;
            color: #1C212B !important;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        h1 { font-size: 4rem; margin-bottom: 1rem; }
        p { font-size: 1.25rem; color: #64748b; margin-bottom: 2rem; }
        a, button {
            -webkit-tap-highlight-color: transparent;
            outline: none;
            user-select: none;
        }

        /* ===== ANIMASI HOVER TOGGLE (Top-Left Fill) ===== */
        .project-icon-btn {
            position: relative;
            z-index: 1;
            overflow: hidden;
            color: #1C212B;
            border: 1px solid rgba(28, 33, 43, 0.25);
            transition: color 0.4s ease, border-color 0.4s ease;
        }

        /* Lapisan background dasar */
        .project-icon-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(4px);
            z-index: -2;
            border-radius: inherit;
        }

        /* Lapisan yang mengisi saat di-hover */
        .project-icon-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #1C212B;
            z-index: -1;
            border-radius: inherit;
            -webkit-clip-path: circle(0% at 0% 0%);
            clip-path: circle(0% at 0% 0%);
            transition: -webkit-clip-path 0.5s ease-out, clip-path 0.5s ease-out;
        }

        .project-icon-btn:hover {
            color: #fff !important;
            border-color: #1C212B;
        }

        .project-icon-btn:hover::before {
            -webkit-clip-path: circle(150% at 0% 0%);
            clip-path: circle(150% at 0% 0%);
        }

        /* ===== WATERMARK ===== */
        .watermark-text {
            position: fixed;
            bottom: -2vw;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 15vw;
            font-weight: 900;
            color: rgba(28, 33, 43, 0.03);
            line-height: 1;
            letter-spacing: -0.01em;
            pointer-events: none;
            z-index: 0;
            user-select: none;
            white-space: nowrap;
        }

        /* ===== DARK MODE OVERRIDES ===== */
        body.dark-mode {
            background-color: #020617 !important;
            color: #f1f5f9 !important;
        }
        body.dark-mode h1,
        body.dark-mode p {
            color: #f1f5f9 !important;
        }
        body.dark-mode .watermark-text {
            color: rgba(255, 255, 255, 0.03) !important;
        }

        /* Override Hover Fill untuk Dark Mode */
        body.dark-mode .project-icon-btn {
            color: #f1f5f9 !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }
        body.dark-mode .project-icon-btn::after {
            background: rgba(2, 6, 23, 0.8) !important;
        }
        body.dark-mode .project-icon-btn::before {
            background: #f1f5f9 !important; /* Mengisi dengan warna putih/terang */
        }
        body.dark-mode .project-icon-btn:hover {
            color: #020617 !important; /* Teks/Icon jadi gelap saat di-hover */
            border-color: #f1f5f9 !important;
        }

        /* View Transitions untuk Theme Toggle */
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }
        ::view-transition-old(root) { z-index: 1; }
        ::view-transition-new(root) {
            z-index: 9999;
            animation: theme-sweep 1.4s ease-in-out forwards;
        }
        @keyframes theme-sweep {
            from { clip-path: circle(0% at 0% 0%); }
            to { clip-path: circle(200% at 0% 0%); }
        }
    </style>
</head>
<body>
    @php
        $currentLang = session('locale', 'en');
        $nextLang = $currentLang === 'id' ? 'en' : 'id';
    @endphp
    
    <!-- Tombol Navigasi Bahasa & Tema dengan Efek Hover Animasi -->
    <div style="position:fixed; top:20px; right:20px; z-index:999; display:flex; gap:12px;">
        <a id="langToggleBtn" href="{{ route('switch.lang', $nextLang) }}" class="project-icon-btn" aria-label="Toggle Language"
           style="cursor: pointer; padding:0; display:flex; align-items:center; justify-content:center; width:42px; height:42px; text-decoration:none; font-weight:700; font-size:14px; border-radius:9999px;">
            {{ strtoupper($currentLang) }}
        </a>
        <button id="themeToggleBtn" class="project-icon-btn" aria-label="Toggle Dark Mode"
                style="cursor: pointer; padding:0; display:flex; align-items:center; justify-content:center; width:42px; height:42px; border-radius:9999px; background:transparent;">
            <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                <circle cx="12" cy="12" r="5"/>
                <line x1="12" y1="1" x2="12" y2="3"/>
                <line x1="12" y1="21" x2="12" y2="23"/>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                <line x1="1" y1="12" x2="3" y2="12"/>
                <line x1="21" y1="12" x2="23" y2="12"/>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
            </svg>
        </button>
    </div>

    <!-- Background Watermark -->
    <div class="watermark-text">
        KHAFIDZDEV
    </div>

    <!-- Konten Utama (404) -->
    <h1>404</h1>
    <p>{{ session('locale', 'en') === 'en' ? 'Page not found.' : 'Halaman tidak ditemukan.' }}</p>
    
    <a href="/" style="display:flex; align-items:center; gap:8px; color:inherit; text-decoration:none; font-weight:600; z-index:10;">
        <svg style="width:1.25rem; height:1.25rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
        </svg>
        {{ session('locale', 'en') === 'en' ? 'Back to Home' : 'Kembali ke Beranda' }}
    </a>

    <!-- Script Dark Mode -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            
            const savedTheme = localStorage.getItem('theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
                document.body.classList.add('dark-mode');
                if(moonIcon && sunIcon) {
                    moonIcon.style.display = 'none';
                    sunIcon.style.display = 'block';
                }
            }

            if (themeToggleBtn) {
                themeToggleBtn.addEventListener('click', () => {
                    const toggleTheme = () => {
                        document.body.classList.toggle('dark-mode');
                        const isDark = document.body.classList.contains('dark-mode');
                        
                        if (isDark) {
                            localStorage.setItem('theme', 'dark');
                            if(moonIcon && sunIcon) {
                                moonIcon.style.display = 'none';
                                sunIcon.style.display = 'block';
                            }
                        } else {
                            localStorage.setItem('theme', 'light');
                            if(moonIcon && sunIcon) {
                                moonIcon.style.display = 'block';
                                sunIcon.style.display = 'none';
                            }
                        }
                    };

                    if (document.startViewTransition) {
                        document.startViewTransition(toggleTheme);
                    } else {
                        toggleTheme();
                    }
                });
            }
        });
    </script>
</body>
</html>