<!DOCTYPE html>
<html lang="en" style="color-scheme: light; background-color: #ffffff;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name ?? 'KhafidzDev' }} - Web Developer</title>
    <meta name="description"
        content="Portfolio of {{ $user->name ?? 'KhafidzDev' }} — {{ $user->tagline ?? 'Senior UI & UX Designer' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            color-scheme: light !important;
        }

        body {
            font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            background-color: #ffffff !important;
            color: #1C212B !important;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        a, button, .project-icon-btn, .social-btn {
            -webkit-tap-highlight-color: transparent;
            outline: none;
            user-select: none;
        }
        
        button:focus, a:focus {
            outline: none;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f5f5f5; 
            border-radius: 0;
        }

        ::-webkit-scrollbar-thumb {
            background: #1C212B; 
            border-radius: 0;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #000000; 
        }

        /* Theme Mode Overrides */
        body.dark-mode {
            background-color: #020617 !important;
            color: #f1f5f9 !important;
        }

        body.dark-mode .watermark-text {
            color: rgba(255, 255, 255, 0.03) !important;
        }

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

        body.dark-mode h1, 
        body.dark-mode h2, 
        body.dark-mode h3, 
        body.dark-mode h4, 
        body.dark-mode h5, 
        body.dark-mode h6,
        body.dark-mode .section-label {
            color: #f1f5f9 !important;
        }

        body.dark-mode p {
            color: #94a3b8;
        }

        body.dark-mode .about-bg::before,
        body.dark-mode .about-bg::after {
            background-image: url('/images/about-me/about-me-bg-dark.svg') !important;
        }

        body.dark-mode [style*="color:#1C212B"], 
        body.dark-mode [style*="color: #1C212B"],
        body.dark-mode [style*="color:#1c212b"], 
        body.dark-mode [style*="color: #1c212b"] { color: #f1f5f9 !important; }
        
        body.dark-mode [style*="color:#677084"],
        body.dark-mode [style*="color: #677084"],
        body.dark-mode [style*="color: #3a3c41ff"] { color: #94a3b8 !important; }

        body.dark-mode [style*="color:#7c3aed"] { color: #a78bfa !important; }
        
        body.dark-mode [style*="background:#f5f5f5"], 
        body.dark-mode [style*="background: #f5f5f5"],
        body.dark-mode [style*="background:#fff"],
        body.dark-mode [style*="background: #fff"],
        body.dark-mode [style*="background-color:#fff"],
        body.dark-mode [style*="background-color: #fff"] { background-color: #0f172a !important; }
        
        body.dark-mode [style*="background:#f3f4f6"],
        body.dark-mode [style*="background: #f3f4f6"] { background-color: #1e293b !important; }

        body.dark-mode [style*="border-bottom"], 
        body.dark-mode [style*="border-top"],
        body.dark-mode [style*="border: 1px"],
        body.dark-mode [style*="border:1px"],
        body.dark-mode [style*="border: 4px solid #fff"],
        body.dark-mode .social-btn,
        body.dark-mode .project-icon-btn,
        body.dark-mode .outline-btn,
        body.dark-mode .pill,
        body.dark-mode .exp-badge,
        body.dark-mode .border-sides,
        body.dark-mode .border-top,
        body.dark-mode .divider-h,
        body.dark-mode .timeline-dot {
            border-color: rgba(255, 255, 255, 0.15) !important;
        }
        
        body.dark-mode .edu-vline {
            background: rgba(255, 255, 255, 0.15) !important;
        }

        body.dark-mode .pill {
            background-color: #0f172a !important;
            color: #f1f5f9 !important;
        }

        body.dark-mode .exp-dot {
            background: rgba(255, 255, 255, 0.25) !important;
        }

        body.dark-mode .exp-dot-active {
            background: #f1f5f9 !important;
        }

        body.dark-mode .exp-date {
            color: #94a3b8 !important;
        }

        body.dark-mode .timeline-dot {
            background: #020617 !important;
        }

        body.dark-mode .timeline-dot-inner {
            background: #f1f5f9 !important;
        }

        body.dark-mode .social-btn::after, 
        body.dark-mode .project-icon-btn::after, 
        body.dark-mode .outline-btn::after {
            background: #020617 !important;
        }

        body.dark-mode .social-btn::before, 
        body.dark-mode .project-icon-btn::before, 
        body.dark-mode .outline-btn::before {
            background: #f1f5f9 !important;
        }

        body.dark-mode .social-btn, 
        body.dark-mode .project-icon-btn, 
        body.dark-mode .outline-btn {
            color: #f1f5f9 !important;
        }

        body.dark-mode .social-btn:hover, 
        body.dark-mode .project-icon-btn:hover, 
        body.dark-mode .outline-btn:hover {
            color: #020617 !important;
        }

        body.dark-mode #themeToggleBtn,
        body.dark-mode #langToggleBtn {
            background: rgba(2, 6, 23, 0.8) !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        body.dark-mode ::-webkit-scrollbar-track { background: #0f172a !important; }
        body.dark-mode ::-webkit-scrollbar-thumb { background: #334155 !important; }
        body.dark-mode ::-webkit-scrollbar-thumb:hover { background: #475569 !important; }
        body.dark-mode footer a:hover { color: #f1f5f9 !important; }

        .about-bg {
            position: relative;
            background-image: none !important;
        }
        .about-bg > .content-wrap {
            position: relative;
            z-index: 1;
        }
        .about-bg::before,
        .about-bg::after {
            content: "";
            position: absolute;
            width: 50%;
            height: 600px;
            pointer-events: none;
            z-index: 0;
        }
        .about-bg::before {
            top: 0;
            right: 0;
            background-image: url('/images/about-me/about-me-bg.svg');
            background-size: 200% auto;
            background-position: right top;
            background-repeat: no-repeat;
        }
        .about-bg::after {
            bottom: 0;
            left: 0;
            background-image: url('/images/about-me/about-me-bg.svg');
            background-size: 200% auto;
            background-position: left bottom;
            background-repeat: no-repeat;
        }

        .project-item {
            transition: background 0.2s;
        }

        .project-item:hover {
            background: #fafafa !important;
        }

        body.dark-mode .project-item:hover {
            background: #0f172a !important;
        }

        /* Layout */
        .tf-container {
            width: 100%;
            max-width: 1134px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (min-width: 640px) {
            .tf-container {
                padding: 0 28px;
            }
        }

        /* Typography */
        h1 {
            font-size: 2rem;
            font-weight: 400;
            color: #1C212B;
            line-height: 1.2;
        }

        h2 {
            font-size: 1.875rem;
            font-weight: 400;
            color: #1C212B;
            line-height: 1.3;
        }

        h4 {
            font-size: 1.125rem;
            font-weight: 500;
            color: #1C212B;
        }

        h5 {
            font-size: 1rem;
            font-weight: 500;
            color: #1C212B;
        }

        p {
            font-size: 1rem;
            font-weight: 400;
            color: #677084;
        }

        @media (min-width: 640px) {
            h1 {
                font-size: 2.25rem;
            }

            h4 {
                font-size: 1.25rem;
            }

            h5 {
                font-size: 1.125rem;
            }
        }

        @media (min-width: 1024px) {
            h1 {
                font-size: 2.5rem;
            }
        }

        /* Borders */
        .border-sides {
            border-left: 1px solid rgba(28, 33, 43, 0.25);
            border-right: 1px solid rgba(28, 33, 43, 0.25);
        }

        .border-top {
            border-top: 1px solid rgba(28, 33, 43, 0.25);
        }

        .divider-h {
            height: 24px;
            border-left: 1px solid rgba(28, 33, 43, 0.25);
            border-right: 1px solid rgba(28, 33, 43, 0.25);
        }

        /* Content Max Width */
        .content-wrap {
            max-width: 48rem;
            margin: 0 auto;
        }

        /* Section label */
        .section-label {
            font-size: 0.75rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-weight: 500;
            color: #1C212B;
        }

        /* Pill badge */
        .pill {
            display: inline-flex;
            padding: 6px 12px;
            border: 1px solid rgba(28, 33, 43, 0.25);
            border-radius: 8px;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #1C212B;
            background: #fff;
        }

        /* Social icon btn */
        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(28, 33, 43, 0.25);
            border-radius: 9999px;
            color: #1C212B;
        }

        @media (min-width: 640px) {
            .social-btn {
                width: 50px;
                height: 50px;
            }
        }

        /* Project icon btn */
        .project-icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 9999px;
            border: 1px solid rgba(28, 33, 43, 0.25);
            background: #fff;
            color: #1C212B;
        }

        /* CTA Button */
        .cta-btn-wrap {
            display: inline-block;
            padding: 2px;
            border-radius: 9999px;
            background: linear-gradient(96.09deg, #9282F8 12.17%, #F3CA4D 90.71%);
            text-decoration: none;
        }

        .cta-btn-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #1C212B;
            color: #fff;
            padding: 10px 20px;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.9375rem;
            transition: background 0.2s;
        }

        .cta-btn-wrap:hover .cta-btn-inner {
            background: linear-gradient(96.09deg, #9282F8 12.17%, #F3CA4D 90.71%);
        }

        /* Outline btn */
        .outline-btn {
            padding: 10px 20px;
            border: 1px solid rgba(28, 33, 43, 0.2);
            border-radius: 8px;
            font-size: 0.9375rem;
            font-weight: 500;
            color: #1C212B;
            background: transparent;
            text-decoration: none;
        }

        /* Hover Animation (Top-Left Fill) */
        .social-btn, .project-icon-btn, .outline-btn {
            position: relative;
            z-index: 1;
            overflow: hidden;
            transition: color 0.4s ease, border-color 0.4s ease;
        }

        /* Set a white background pseudo-element to simulate the actual background, so ::before can go over it */
        .social-btn::after, .project-icon-btn::after, .outline-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: #fff;
            z-index: -2;
            border-radius: inherit;
        }

        .social-btn::before, .project-icon-btn::before, .outline-btn::before {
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

        .social-btn:hover, .project-icon-btn:hover, .outline-btn:hover {
            color: #fff !important;
            border-color: #1C212B;
        }

        .social-btn:hover::before, .project-icon-btn:hover::before, .outline-btn:hover::before {
            -webkit-clip-path: circle(150% at 0% 0%);
            clip-path: circle(150% at 0% 0%);
        }

        /* Experience badge */
        .exp-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border: 1px solid rgba(28, 33, 43, 0.25);
            border-radius: 8px;
            font-size: 0.875rem;
            color: #1C212B;
        }

        .exp-dot {
            width: 16px;
            height: 8px;
            border-radius: 4px;
            background: rgba(28, 33, 43, 0.25);
        }

        .exp-dot-active {
            background: #1C212B;
        }

        .exp-date {
            font-size: 0.9rem;
            color: #3a3c41ff;
        }

        /* Education timeline dot */
        .timeline-dot {
            position: absolute;
            right: -10px;
            top: 4px;
            z-index: 10;
            padding: 6px;
            border: 1px solid rgba(28, 33, 43, 0.12);
            border-radius: 9999px;
            background: #fff;
        }

        .timeline-dot-inner {
            width: 12px;
            height: 12px;
            background: #1C212B;
            border-radius: 9999px;
        }

        /* Project card */
        .project-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .project-card:hover img {
            transform: scale(1.05);
        }

        /* Arrow link */
        .arrow-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .arrow-link img {
            transition: transform 0.3s ease;
        }

        .arrow-link:hover img {
            transform: translate(4px, -4px) rotate(0deg);
        }

        /* Highlight text */
        .highlight-yellow {
            background: linear-gradient(90deg, rgba(243, 202, 77, 0.4) 0%, rgba(243, 202, 77, 0.05) 100%);
        }

        /* Coming Soon badge */
        .coming-soon-badge {
            padding: 4px 12px;
            background: #f3f4f6;
            border-radius: 8px;
            font-size: 0.8125rem;
            color: #9ca3af;
        }

        /* Footer links */
        footer a {
            color: inherit;
            text-decoration: none;
        }

        footer a:hover {
            color: #1C212B;
        }

        /* Prose specific styles */
        .prose img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 2rem 0;
        }
        .prose h1, .prose h2, .prose h3, .prose h4 {
            color: #1C212B;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        .prose p {
            margin-bottom: 1.5rem;
        }
        .prose ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .prose ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .prose li {
            margin-bottom: 0.5rem;
        }
        .prose a {
            color: #0ea5e9;
            text-decoration: underline;
        }
        .prose a:hover {
            color: #38bdf8;
        }
        .prose blockquote {
            border-left: 4px solid #cbd5e1;
            padding-left: 1rem;
            font-style: italic;
            color: #475569;
            margin-bottom: 1.5rem;
            background: #f8fafc;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
        }
        body.dark-mode .prose h1, 
        body.dark-mode .prose h2, 
        body.dark-mode .prose h3, 
        body.dark-mode .prose h4 {
            color: #f1f5f9;
        }
        body.dark-mode .prose blockquote {
            border-left-color: #334155;
            color: #94a3b8;
            background: #0f172a;
        }
        .prose strong {
            font-weight: 600;
            color: inherit;
        }
        /* View Transitions for Theme Toggle */
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }

        ::view-transition-old(root) {
            z-index: 1;
        }

        ::view-transition-new(root) {
            z-index: 9999;
            animation: theme-sweep 1.5s ease-in-out forwards;
        }

        @keyframes theme-sweep {
            from {
                clip-path: circle(0% at 0% 0%);
            }
            to {
                clip-path: circle(200% at 0% 0%);
            }
        }

        @media (max-width: 768px) {
            .about-bg, body.dark-mode .about-bg {
                background-image: none !important;
            }
            .about-bg::before, .about-bg::after {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <!-- Background Watermark -->
    <div class="watermark-text">
        KHAFIDZDEV
    </div>

    <main>
        <!-- ========== HEADER ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <div style="position:relative; display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-start; gap:24px; padding:28px;">
                        
                        <!-- Theme & Language Toggle -->
                        @php
                            $currentLang = session('locale', 'en');
                            $nextLang = $currentLang === 'id' ? 'en' : 'id';
                        @endphp
                        <div style="position:fixed; top:20px; right:20px; z-index:999; display:flex; gap:12px;">
                            <a id="langToggleBtn" href="{{ route('switch.lang', $nextLang) }}" class="project-icon-btn" aria-label="Toggle Language" style="cursor: pointer; padding:0; display:flex; align-items:center; justify-content:center; width: 42px; height: 42px; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px); text-decoration: none; font-weight: 700; font-size: 14px; border-radius: 9999px;">
                                {{ strtoupper($currentLang) }}
                            </a>
                            <button id="themeToggleBtn" class="project-icon-btn" aria-label="Toggle Dark Mode" style="cursor: pointer; padding:0; display:flex; align-items:center; justify-content:center; width: 42px; height: 42px; background: rgba(255,255,255,0.8); backdrop-filter: blur(4px);">
                                <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:block;"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                                <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                            </button>
                        </div>

                        <a href="/" style="display:flex; align-items:center; gap:8px; color:inherit; text-decoration:none; font-weight:600;">
                            <svg style="width:1.25rem; height:1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            {{ session('locale', 'en') === 'en' ? 'Back to Home' : 'Kembali ke Beranda' }}
                        </a>

                    </div>
                </div>
            </div>
        </section>

        <!-- Divider -->
        <div class="tf-container">
            <div class="divider-h"></div>
        </div>

        <!-- ========== PROJECT DETAILS ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="padding: 0; border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <div style="border-top: 1px solid rgba(28, 33, 43, 0.25); border-bottom: 1px solid rgba(28, 33, 43, 0.25); background-color: #fff;">
                        <div class="content-wrap" style="padding: 40px 28px; text-align: left;">
                            <div style="display:flex; flex-direction:column; gap:16px;">
                                <h1 style="font-size:clamp(2rem,5vw,3rem); font-weight:700; line-height:1.2; margin:0;">{{ $project->title }}</h1>
                                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                                    <span class="pill" style="font-weight:600; font-size:0.875rem;">{{ $project->month ?? 'Januari' }} {{ $project->year ?? '2024' }}</span>
                                    
                                    @if($project->link)
                                        <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer" class="project-icon-btn" title="Kunjungi Website">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                        </a>
                                    @endif
                                    @if($project->is_opensource && $project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="project-icon-btn" title="GitHub Repository">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.757-1.333-1.757-1.09-.745.083-.73.083-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.76-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.31.468-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.3 1.23A11.5 11.5 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.29-1.552 3.297-1.23 3.297-1.23.653 1.652.242 2.873.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222 0 1.604-.015 2.898-.015 3.293 0 .322.216.694.825.576C20.565 21.797 24 17.298 24 12c0-6.63-5.37-12-12-12z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="about-bg">
                        <div class="content-wrap" style="padding: 36px 28px;">
                            <!-- Main Image -->
                            @if($project->thumbnail)
                                <div style="width:100%; aspect-ratio:16/9; overflow:hidden; background:#f5f5f5; border: 1px solid rgba(28, 33, 43, 0.25); margin-bottom: 32px;">
                                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="width:100%; height:100%; object-fit:cover;">
                                </div>
                            @endif

                            <!-- Prose -->
                            <div class="prose" style="color:#677084; line-height:1.8; font-size:1.1rem; padding-bottom:48px;">
                                @if($project->blog_content)
                                    {!! is_array($project->blog_content) ? ($project->blog_content[session('locale', 'en')] ?? $project->blog_content['id'] ?? '') : ($project->blog_content ?? '') !!}
                                @else
                                    <p>{{ session('locale', 'en') === 'en' ? 'No detailed description available for this project.' : 'Belum ada deskripsi detail untuk proyek ini.' }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Divider -->
        <div class="tf-container">
            <div class="divider-h"></div>
        </div>
    </main>

    <!-- Footer -->
       <footer style="background:#fff;border-top:1px solid rgba(28, 33, 43, 0.25);margin-top:-1px;">
        <div class="tf-container">
            <div class="border-sides">
                <div class="content-wrap" style="padding:16px 28px 28px;display:flex;flex-direction:column;gap:4px;">
                    <p style="font-size:0.9375rem;color:#677084;">
                        {{ date('Y') }} © KhafidzDev | All rights reserved
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Theme Toggle Script -->
    <script>
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');
        const body = document.body;

        const setDarkMode = (isDark) => {
            if (isDark) {
                body.classList.add('dark-mode');
                sunIcon.style.display = 'block';
                moonIcon.style.display = 'none';
                localStorage.setItem('theme', 'dark');
            } else {
                body.classList.remove('dark-mode');
                sunIcon.style.display = 'none';
                moonIcon.style.display = 'block';
                localStorage.setItem('theme', 'light');
            }
        };

        const currentTheme = localStorage.getItem('theme') ? localStorage.getItem('theme') : null;
        if (currentTheme) {
            setDarkMode(currentTheme === 'dark');
        } else {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            setDarkMode(prefersDark);
        }

        themeToggleBtn.addEventListener('click', () => {
            const toggleTheme = () => {
                const isDark = body.classList.contains('dark-mode');
                setDarkMode(!isDark);
            };

            if (document.startViewTransition) {
                document.startViewTransition(toggleTheme);
            } else {
                toggleTheme();
            }
        });
    </script>
</body>
</html>
