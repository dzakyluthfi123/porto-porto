<!DOCTYPE html>
<html lang="en" style="color-scheme: light; background-color: #ffffff;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name ?? 'KhafidzDev' }} - Web Developer</title>
    <meta name="description"
        content="Portfolio of {{ $user->name ?? 'KhafidzDev' }} — {{ $user->tagline ?? 'Web Developer' }}">
    <link rel="icon" href="{{ asset('icon_dark.png') }}" type="image/png">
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
            background: #1e293b !important;
        }

        .project-arrow-link {
            color: #1C212B;
            display: inline-flex;
            flex-shrink: 0;
            text-decoration: none;
            transform: translate(0, 6px);
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .project-arrow-link:hover {
            transform: translate(0, 6px) rotate(-45deg);
        }

        body.dark-mode .project-arrow-link {
            color: #f1f5f9;
        }

        /* Hero Banner Animated Themes */
        .hero-banner-container {
            position: relative;
            width: 100%;
            height: 18rem;
            overflow: hidden;
            background: #f5f5f5;
        }

        /* Light Mode Image Background */
        .light-bg-wrapper {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            transition: opacity 0.5s ease;
            pointer-events: none;
            overflow: hidden;
            z-index: 0;
        }
        body.dark-mode .light-bg-wrapper {
            opacity: 0;
        }
        .light-bg-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Stars Animation for Dark Mode */
        .stars-wrapper {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            transition: opacity 0.5s ease;
            pointer-events: none;
            background: linear-gradient(135deg, #020617 0%, #0f172a 100%);
            opacity: 0;
            overflow: hidden;
            z-index: 0;
        }
        body.dark-mode .stars-wrapper {
            opacity: 1;
        }

        .static-star {
            position: absolute;
            background: #ffffff;
            border-radius: 50%;
            animation: twinkle infinite ease-in-out;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.1; transform: scale(0.8); }
            50% { opacity: 1; transform: scale(1.2); box-shadow: 0 0 4px 1px rgba(255,255,255,0.4); }
        }

        .shooting-star {
            position: absolute;
            width: 120px;
            height: 2px;
            background: linear-gradient(90deg, rgba(255,255,255,0), rgba(255,255,255,1));
            opacity: 0;
            border-radius: 2px;
        }

        .shooting-star::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 3px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 0 8px 2px rgba(255,255,255,0.9);
        }

        @keyframes shoot {
            0% {
                transform: rotate(35deg) translateX(-200px);
                opacity: 0;
            }
            5% { opacity: 1; }
            15% {
                transform: rotate(35deg) translateX(1200px);
                opacity: 0;
            }
            100% {
                transform: rotate(35deg) translateX(1200px);
                opacity: 0;
            }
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
        <!-- ========== HERO ========== -->
        <section>
            <div class="tf-container">
                <!-- Banner Image (Animated Day/Night) -->
                <div class="hero-banner-container" style="width:100%; height:18rem; overflow:hidden;">
                    <!-- Light Mode Image Background -->
                    <div class="light-bg-wrapper">
                        <img src="/images/hero-sec/banner-bg-img.png" alt="Background Light Mode">
                    </div>

                    <!-- Dark Mode Stars -->
                    <div class="stars-wrapper">
                        <!-- Static Stars -->
                        @for($i = 0; $i < 40; $i++)
                            <div class="static-star" style="
                                top: {{ rand(5, 95) }}%; 
                                left: {{ rand(5, 95) }}%; 
                                width: {{ rand(1, 3) }}px; 
                                height: {{ rand(1, 3) }}px; 
                                animation-delay: {{ rand(0, 50) / 10 }}s;
                                animation-duration: {{ rand(30, 70) / 10 }}s;
                            "></div>
                        @endfor

                        <!-- Shooting Stars -->
                        @for($i = 0; $i < 25; $i++)
                            <div class="shooting-star" style="
                                top: {{ rand(-20, 50) }}%; 
                                left: {{ rand(-20, 60) }}%; 
                                animation: shoot {{ rand(30, 90) / 10 }}s linear infinite;
                                animation-delay: {{ rand(0, 150) / 10 }}s;
                            "></div>
                        @endfor
                    </div>
                </div>
                <!-- Profile Info -->
                <div class="border-sides" style="border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <div class="content-wrap"
                        style="position:relative; display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:24px; padding:88px 28px 48px;">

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

                        <!-- Avatar -->
                        <div style="position:absolute; top:0; left:28px; transform:translateY(-50%); z-index: 10;">
                            <div style="position:relative; display:inline-block;">
                                @if($profile && $profile->avatar)
                                    <img src="{{ asset('storage/' . $profile->avatar) }}"
                                        alt="{{ $profile->full_name ?? 'Profile' }}"
                                        style="width:145px;height:145px;border-radius:9999px;object-fit:cover;background:#f3f4f6;" />
                                @else
                                    <img src="/images/hero-sec/user-img.png" alt="Profile"
                                        style="width:145px;height:145px;border-radius:9999px;object-fit:cover;background:#f3f4f6;" />
                                @endif
                            </div>
                        </div>

                        <!-- Name / Role / Location -->
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            <h1>{{ $profile->full_name ?? 'Elena Marsh' }}</h1>
                            <p style="color:#7c3aed;font-weight:400;font-size:1rem;">
                                {{ $profile->job_title ?? 'Senior UI & UX Designer' }}
                            </p>
                            <div style="display:flex;align-items:center;gap:6px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1C212B;">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                <p style="color:#1C212B;font-size:0.9375rem;">{{ $profile->city ?? 'Brooklyn, NYC' }}
                                </p>
                            </div>
                        </div>

                        <!-- Socials + CTA -->
                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:16px;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                @php
                                    $githubUrl  = $profile->github ?? '#';
                                    $igUrl      = $profile->instagram ?? '#';
                                    $twitterUrl = $profile->twitter ?? '#';
                                    $linkedinUrl= $profile->linkedin ?? '#';
                                @endphp
                                <a href="{{ $githubUrl }}" class="social-btn" title="GitHub" @if($githubUrl !== '#') target="_blank" @endif>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.757-1.333-1.757-1.09-.745.083-.73.083-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.76-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.31.468-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.3 1.23A11.5 11.5 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.29-1.552 3.297-1.23 3.297-1.23.653 1.652.242 2.873.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222 0 1.604-.015 2.898-.015 3.293 0 .322.216.694.825.576C20.565 21.797 24 17.298 24 12c0-6.63-5.37-12-12-12z"/></svg>
                                </a>
                                <a href="{{ $igUrl }}" class="social-btn" title="Instagram" @if($igUrl !== '#') target="_blank" @endif>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg>
                                </a>
                                <a href="{{ $twitterUrl }}" class="social-btn" title="Twitter / X" @if($twitterUrl !== '#') target="_blank" @endif>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                </a>
                                <a href="{{ $linkedinUrl }}" class="social-btn" title="LinkedIn" @if($linkedinUrl !== '#') target="_blank" @endif>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                </a>
                            </div>
                            <!-- <a href="#contact" class="cta-btn-wrap">
                                <span class="cta-btn-inner">
                                    <img src="/images/icon/spark-icon.svg" alt="" width="14" height="14" />
                                    Get in touch
                                </span>
                            </a> -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Divider -->
        <div class="tf-container">
            <div class="divider-h"></div>
        </div>

        <!-- ========== ABOUT ME ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="padding: 0; border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <div class="about-bg">
                        <div class="content-wrap"
                            style="display:flex;flex-direction:column;gap:36px;padding:44px 28px;">

                            <div style="display:flex;flex-direction:column;gap:16px;">
                                <p class="section-label">{{ session('locale', 'en') === 'en' ? 'About Me' : 'Tentang Saya' }}</p>
                                <h2 style="font-size:clamp(1rem, 1.6vw, 1.4rem);line-height:1.5;font-weight:500;">
                                    {{ is_array($profile->description) ? ($profile->description[session('locale', 'en')] ?? $profile->description['id'] ?? '') : ($profile->description ?? 'Previously at Oak Studio, and creator of DesignKit and MentalWell.') }}
                                </h2>
                            </div>

                            <div style="display:flex;flex-direction:column;gap:14px;">
                                <p class="section-label">{{ session('locale', 'en') === 'en' ? 'Skills' : 'Keahlian' }}</p>
                                <div style="display:flex;flex-wrap:wrap;gap:8px;">
                                    @forelse($skills as $skill)
                                        <span class="pill">{{ $skill->title }}</span>
                                    @empty
                                        @foreach(['Graphic Design', 'User Experience', 'Mobile App Design', 'Brand Identity', 'Responsive Design', 'Prototyping', 'Illustration', 'Motion Graphics', 'Print Design', 'UI Development'] as $svc)
                                            <span class="pill">{{ $svc }}</span>
                                        @endforeach
                                    @endforelse
                                </div>
                                @if($cv_exists)
                                    <a href="{{ asset('storage/' . $profile->cv_path) }}" download="khafidz_rizziq_alhuda.pdf"
                                        class="outline-btn" style="margin-top: 24px; width: fit-content; margin-left: auto;">{{ session('locale', 'en') === 'en' ? 'Download CV' : 'Unduh CV' }}</a>
                                @else
                                    <a href="#" class="outline-btn" style="margin-top: 24px; width: fit-content; margin-left: auto;">{{ session('locale', 'en') === 'en' ? 'Download CV' : 'Unduh CV' }}</a>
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

        <!-- ========== FEATURED WORK ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="padding: 0;">
                    <!-- Header Box -->
                    <div
                        style="border-top: 1px solid rgba(28, 33, 43, 0.25); border-bottom: 1px solid rgba(28, 33, 43, 0.25); background-color: #fff;">
                        <div class="content-wrap" style="padding:40px 28px;">
                            <div
                                style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                                <p class="section-label"
                                    style="margin: 0; letter-spacing: 3px; text-transform: uppercase; font-size: 14px; color: #1c212b;">
                                    {{ session('locale', 'en') === 'en' ? 'Featured work' : 'Proyek Unggulan' }}</p>
                               
                            </div>
                        </div>
                    </div>

                    <!-- Responsive Grid -->
                    <div class="featured-grid" style="display:grid;">
                        @forelse($projects as $i => $project)
                            <div class="project-item" style="display:flex;flex-direction:column;gap:14px;padding:14px 20px 24px;overflow:hidden;border-bottom:1px solid rgba(28, 33, 43, 0.25);">
                                <div class="project-card" style="overflow:hidden;background:#f5f5f5;aspect-ratio:490/300;">
                                    <img src="{{ $project->thumbnail ? asset('storage/' . $project->thumbnail) : '/images/featured-work/img-' . (($i % 2) + 1) . '.jpg' }}"
                                         alt="{{ $project->title }}"
                                         style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.3s ease;" />
                                </div>
                                <div style="padding:0 4px;display:flex;flex-direction:column;gap:6px;">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                        <h5 style="font-size:1.3rem;font-weight:600;color:#1C212B;line-height:1.4;margin:0;">{{ $project->title }}</h5>
                                        <div style="display:flex;align-items:center;gap:6px;flex-shrink:0;">
                                            @if($project->is_opensource && $project->github_link)
                                                <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer"
                                                   class="project-icon-btn"
                                                   title="GitHub Repository">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.3 3.438 9.8 8.205 11.387.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.387-1.333-1.757-1.333-1.757-1.09-.745.083-.73.083-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.76-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.31.468-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.3 1.23A11.5 11.5 0 0 1 12 5.803c1.02.005 2.047.138 3.006.404 2.29-1.552 3.297-1.23 3.297-1.23.653 1.652.242 2.873.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222 0 1.604-.015 2.898-.015 3.293 0 .322.216.694.825.576C20.565 21.797 24 17.298 24 12c0-6.63-5.37-12-12-12z"/></svg>
                                                </a>
                                            @endif
                                            @if($project->link)
                                                <a href="{{ $project->link }}" target="_blank" rel="noopener noreferrer"
                                                   class="project-icon-btn"
                                                   title="Kunjungi Website">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:8px;">
                                        <p style="font-size:0.90rem;color:#677084;margin:0;">{{ \Illuminate\Support\Str::limit(is_array($project->short_description) ? ($project->short_description[session('locale', 'en')] ?? $project->short_description['id'] ?? '') : ($project->short_description ?? ''), 75, '...') }}</p>
                                        <a href="/project/{{ $project->slug }}" 
                                           class="project-arrow-link"
                                           title="Detail Project">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20M15 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div style="grid-column:span 2;padding:28px;color:#677084;">{{ session('locale', 'en') === 'en' ? 'No projects yet.' : 'Belum ada proyek.' }}</div>
                        @endforelse
                </div>
            </div>
            </div>
        </section>

        <!-- Divider -->
        <div class="tf-container">
            <div class="divider-h"></div>
        </div>

        <!-- ========== EXPERIENCE ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="padding: 0; border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <div
                        style="border-top: 1px solid rgba(28, 33, 43, 0.25); border-bottom: 1px solid rgba(28, 33, 43, 0.25); background-color: #fff;">
                        <div class="content-wrap" style="padding: 40px 28px; text-align: left;">
                            <p class="section-label"
                                style="margin: 0; letter-spacing: 3px; text-transform: uppercase;  font-size: 14px; color: #1c212b;">
                                {{ session('locale', 'en') === 'en' ? 'Experience' : 'Pengalaman' }}
                            </p>
                        </div>
                    </div>

                    <div class="content-wrap" style="padding: 36px 28px;">
                        @forelse($experiences as $experience)
                            <div
                                style="display:flex; flex-direction:column; gap:16px; padding-bottom:32px; margin-bottom:32px; border-bottom:1px dashed rgba(28,33,43,0.25);">
                                <div
                                    style="display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:space-between;">
                                    <div style="display:flex; align-items:center; gap:16px;">
                                        @if($experience->company_logo)
                                            <img src="{{ asset('storage/' . $experience->company_logo) }}"
                                                alt="{{ $experience->company }}"
                                                style="width:100px; height:100px; object-fit:contain;" />
                                        @endif
                                        <div>
                                            <h5 style="margin: 0; font-weight: 700; color: #1C212B;">
                                                {{ $experience->position }}
                                            </h5>
                                            @if($experience->company)
                                                <p style="margin: 0; color: #677084; font-size: 0.95rem;">
                                                    {{ $experience->company }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="exp-badge">
                                        <div class="exp-dot {{ !$experience->end_date ? 'exp-dot-active' : '' }}"></div>
                                        <span class="exp-date">{{ $experience->start_date }} – {{ empty($experience->end_date) || in_array(strtolower(trim($experience->end_date)), ['now', 'present', 'sekarang']) ? (session('locale', 'en') === 'en' ? 'Now' : 'Sekarang') : $experience->end_date }}</span>
                                    </div>
                                </div>

                                @if($experience->description)
                                    <ul style="list-style:none; padding: 0; margin: 0;">
                                        <li style="display:flex; gap:8px; color:#677084; font-size:1rem; line-height: 1.6;">
                                            <span style="font-weight: bold;">•</span> {{ is_array($experience->description) ? ($experience->description[session('locale', 'en')] ?? $experience->description['id'] ?? '') : ($experience->description ?? '') }}
                                        </li>
                                    </ul>
                                @endif
                            </div>
                        @empty
                            <p style="text-align: center; color: #677084; padding: 20px;">{{ session('locale', 'en') === 'en' ? 'No Experience Yet' : 'Belum Ada Pengalaman' }}</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </section>

        <div class="tf-container">
            <div class="divider-h"></div>
        </div>

        <!-- ========== EDUCATION ========== -->
        <section>
            <div class="tf-container">
                <div class="border-sides" style="padding: 0; border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                    <!-- Header Box -->
                    <div
                        style="border-top: 1px solid rgba(28, 33, 43, 0.25); border-bottom: 1px solid rgba(28, 33, 43, 0.25); background-color: #fff;">
                        <div class="content-wrap" style="padding: 40px 28px; text-align: left;">
                            <p class="section-label"
                                style="margin: 0; letter-spacing: 3px; text-transform: uppercase; font-size: 14px; color: #1c212b;">
                                {{ session('locale', 'en') === 'en' ? 'Education' : 'Pendidikan' }}
                            </p>
                        </div>
                    </div>

                    <div class="edu-section-wrap" style="position:relative; padding:40px 0;">
                        <!-- Vertical line (desktop only) -->
                        <div class="edu-vline"
                            style="position:absolute;left:254px;top:0;bottom:0;width:1px;background:rgba(28,33,43,0.25);">
                        </div>

                        @forelse($education as $edu)
                            <div class="edu-row {{ !$loop->last ? 'edu-row-gap' : '' }}">
                                <!-- Date column (desktop timeline) -->
                                <div class="edu-date">
                                    <p style="color:#1C212B;font-size:1rem;line-height:1.6;margin:0;">
                                        {{ $edu->start_year }} - {{ empty($edu->graduation_year) || in_array(strtolower(trim($edu->graduation_year)), ['now', 'present', 'sekarang']) ? (session('locale', 'en') === 'en' ? 'Now' : 'Sekarang') : $edu->graduation_year }}
                                    </p>
                                    <div class="timeline-dot">
                                        <div class="timeline-dot-inner"></div>
                                    </div>
                                </div>
                                <!-- Info / Content -->
                                <div class="edu-content">
                                    <!-- Mobile badge (date) -->
                                    <div class="edu-badge-mobile">
                                        <div
                                            style="width:16px;height:8px;border-radius:4px;background:{{ !$edu->graduation_year ? '#1C212B' : 'rgba(28,33,43,0.25)' }};">
                                        </div>
                                        <span style="font-size:0.9rem;color:#3a3c41ff;">{{ $edu->start_year }} –
                                            {{ empty($edu->graduation_year) || in_array(strtolower(trim($edu->graduation_year)), ['now', 'present', 'sekarang']) ? (session('locale', 'en') === 'en' ? 'Now' : 'Sekarang') : $edu->graduation_year }}</span>
                                    </div>
                                    <!-- Logo + info (both modes) -->
                                    <div class="edu-main">
                                        @if($edu->institution_logo)
                                            <img src="{{ asset('storage/' . $edu->institution_logo) }}"
                                                alt="{{ $edu->institution }}"
                                                style="width:100px; height:100px; object-fit:contain; flex-shrink:0;" />
                                        @endif
                                        <div>
                                            @php
                                                $translatedMajor = $edu->major;
                                                $translatedInstitution = $edu->institution;
                                                if (session('locale', 'en') === 'en') {
                                                    // Translate Majors
                                                    if (strtolower($edu->major) === 'rekayasa perangkat lunak') {
                                                        $translatedMajor = 'Software Engineering';
                                                    } elseif (strtolower($edu->major) === 'teknik informatika') {
                                                        $translatedMajor = 'Informatics Engineering';
                                                    }
                                                    
                                                    // Translate Institutions
                                                    if (strtolower($edu->institution) === 'universitas harkat negeri') {
                                                        $translatedInstitution = 'HARKAT NEGERI UNIVERSITY';
                                                    } else {
                                                        $translatedInstitution = str_ireplace('Universitas', 'University', $edu->institution);
                                                    }
                                                }
                                            @endphp
                                            <h5 style="margin:0; font-weight:700; color:#1C212B;">
                                                {{ $translatedInstitution ?? $edu->institution }}
                                            </h5>
                                            <p style="margin:0; color:#677084; font-size:0.95rem;">
                                                {{ $edu->degree }}{{ $edu->degree && $edu->major ? ' - ' : '' }}{{ $translatedMajor }}
                                            </p>
                                            @if($edu->gpa)
                                                <p style="margin:0; font-size:0.85rem; color:#677084;">{{ session('locale', 'en') === 'en' ? 'GPA' : 'IPK' }}: {{ $edu->gpa }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="text-align:center; color:#677084; padding:20px;">{{ session('locale', 'en') === 'en' ? 'No Education Yet' : 'Belum Ada Riwayat Pendidikan' }}</p>
                        @endforelse
                    </div>

                </div>
            </div>
        </section>
        <div class="tf-container">
            <div class="divider-h"></div>
        </div>

        <!-- ========== CERTIFICATES ========== -->
        <section id="certificates">
            <div class="tf-container">
                <div class="border-sides" style="padding: 0;">
                    <!-- Header Box -->
                    <div
                        style="border-top: 1px solid rgba(28, 33, 43, 0.25); border-bottom: 1px solid rgba(28, 33, 43, 0.25); background-color: #fff;">
                        <div class="content-wrap" style="padding: 40px 28px; text-align: left;">
                            <p class="section-label"
                                style="margin: 0; letter-spacing: 3px; text-transform: uppercase; font-size: 14px; color: #1c212b;">
                                {{ session('locale', 'en') === 'en' ? 'Certificates' : 'Sertifikat' }}
                            </p>
                        </div>
                    </div>

                    <!-- Responsive Grid -->
                    <div class="featured-grid" style="display:grid;">
                        @forelse($certificates as $i => $cert)
                            <div class="project-item"
                                style="display:flex;flex-direction:column;gap:14px;padding:14px 20px 24px;overflow:hidden; border-bottom: 1px solid rgba(28, 33, 43, 0.25);">
                                <div class="project-card" style="overflow:hidden;background:#f5f5f5;aspect-ratio:490/300;">
                                    @if($cert->certificate_image)
                                        <img src="{{ asset('storage/' . $cert->certificate_image) }}" alt="{{ $cert->title }}"
                                            style="width:100%;height:100%;object-fit:cover;display:block;transition:transform 0.3s ease;" />
                                    @else
                                        <div
                                            style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:#677084;">
                                            No image</div>
                                    @endif
                                </div>
                                <div style="padding:0 4px;display:flex;flex-direction:column;gap:4px;">
                                    <h6 style="font-size:1.0625rem;font-weight:600;color:#1C212B;line-height:1.4;">
                                        {{ $cert->title }}
                                    </h6>
                                    <p style="font-size:0.875rem;color:#677084;margin-top:2px;">{{ $cert->issuer }}</p>
                                </div>
                            </div>
                        @empty
                            <div style="grid-column:span 2;padding:28px;color:#677084;">Not Have Certificate</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ========== FOOTER ========== -->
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

    <style>
        .featured-grid {
            grid-template-columns: repeat(1, 1fr);
        }

        /* ===== EDUCATION: MOBILE (timeline di kiri) ===== */
        .edu-vline {
            display: block;
            left: 40px !important;
        }

        .edu-date {
            display: block;
            position: absolute;
            left: 28px;
            top: 4px;
            width: auto;
            padding: 0;
            text-align: left;
        }

        /* Pada mobile, dot tetap pakai .timeline-dot tapi override posisinya */
        .edu-date .timeline-dot {
            position: relative;
            right: auto;
            top: auto;
            left: 0;
        }

        /* Sembunyikan teks tahun di kolom kiri (sudah ada di badge kanan) */
        .edu-date>p {
            display: none;
        }

        .edu-badge-mobile {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Sembunyikan pill warna di mobile, cukup tampilkan teks tahun saja */
        .edu-badge-mobile>div {
            display: none;
        }

        .edu-row {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 0 0 32px 72px;
            margin-bottom: 32px;
        }

        .edu-content {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .edu-main {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* ===== EDUCATION: DESKTOP (Timeline-style) ===== */
        @media (min-width: 768px) {
            .featured-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .featured-grid .project-item:nth-child(even) {
                border-left: 1px solid rgba(28, 33, 43, 0.25);
            }

            .project-card-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .edu-vline {
                display: block;
                left: 254px !important;
            }

            .edu-date {
                display: block;
                position: relative;
                left: auto;
                top: auto;
                width: 256px;
                text-align: right;
                padding-right: 64px;
                flex-shrink: 0;
            }

            .edu-date>p {
                display: block;
            }

            .edu-date .timeline-dot {
                position: absolute;
                right: -10px;
                top: 4px;
                left: auto;
            }

            .edu-badge-mobile {
                display: none;
            }

            .edu-row {
                position: static;
                display: flex;
                flex-direction: row;
                flex-wrap: nowrap;
                align-items: flex-start;
                gap: 16px;
                padding: 0;
                border-bottom: none;
            }

            .edu-row-gap {
                margin-bottom: 64px;
            }

            .edu-content {
                flex: 1;
                padding-left: 64px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                justify-content: flex-start;
                gap: 0;
            }

            .edu-main {
                display: flex;
                align-items: center;
                gap: 20px;
            }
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
            animation: theme-sweep 1.4s ease-in-out forwards;
        }

        @keyframes theme-sweep {
            from {
                clip-path: circle(0% at 0% 0%);
            }
            to {
                clip-path: circle(200% at 0% 0%);
            }
        }
    </style>
    <script>
        // Apply 2-col grid on desktop for featured work
        document.addEventListener('DOMContentLoaded', function () {
            if (window.innerWidth >= 768) {
                const grid = document.querySelector('.featured-grid');
                if (grid) grid.style.gridTemplateColumns = 'repeat(2, 1fr)';
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggleBtn = document.getElementById('themeToggleBtn');
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            
            // Check for saved theme preference or use system preference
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