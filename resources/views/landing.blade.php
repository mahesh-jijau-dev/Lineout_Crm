<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Lineout Wala Surveyors – Land Survey & Construction Services</title>
    <meta name="description"
        content="Lineout Wala Surveyors delivers precise land survey, building lineout, plot demarcation and construction survey services across Maharashtra using Total Station instruments." />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        xs: '420px'
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --ink: #0F2136;
            --ink-2: #16324F;
            --orange: #E2572B;
            --orange-dark: #C3441B;
            --paper: #F7F4EC;
            --line: #E4DECF;
            --brass: #AD8A5D;
            --green: #2F8F5B;
            --slate: #4A5A6C;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            color: var(--ink);
            background: #fff;
        }

        h1,
        h2,
        h3,
        .display {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
            letter-spacing: -0.01em;
        }

        .mono {
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.001ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.001ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* ---------- nav ---------- */
        .nav-blur {
            backdrop-filter: blur(14px);
            background: rgba(247, 244, 236, 0.88);
            border-bottom: 1px solid transparent;
            transition: border-color .3s ease, box-shadow .3s ease, background .3s ease;
        }

        .nav-blur.scrolled {
            border-bottom-color: var(--line);
            box-shadow: 0 8px 24px -12px rgba(15, 33, 54, .15);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 0;
            right: 100%;
            bottom: -6px;
            height: 2px;
            background: var(--orange);
            transition: right .28s cubic-bezier(.4, 0, .2, 1);
        }

        .nav-link:hover::after {
            right: 0;
        }

        /* ---------- buttons ---------- */
        .btn-primary {
            background: linear-gradient(135deg, var(--ink) 0%, var(--ink-2) 55%, var(--orange) 160%);
            background-size: 180% 180%;
            background-position: 0% 50%;
            transition: background-position .5s ease, transform .25s ease, box-shadow .25s ease;
        }

        .btn-primary:hover {
            background-position: 100% 50%;
            transform: translateY(-2px);
            box-shadow: 0 16px 30px -12px rgba(226, 87, 43, .45);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-outline {
            transition: all .25s ease;
        }

        .btn-outline:hover {
            border-color: var(--orange);
            color: var(--orange-dark);
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -14px rgba(15, 33, 54, .35);
        }

        .btn-arrow {
            display: inline-block;
            transition: transform .25s ease;
        }

        a:hover .btn-arrow,
        button:hover .btn-arrow {
            transform: translateX(4px);
        }

        /* ---------- blueprint grid backdrop ---------- */
        .blueprint {
            background-color: var(--paper);
            background-image:
                linear-gradient(rgba(15, 33, 54, .055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(15, 33, 54, .055) 1px, transparent 1px);
            background-size: 44px 44px;
            background-position: -1px -1px;
        }

        .blueprint-fade {
            background: radial-gradient(ellipse 80% 60% at 50% 0%, rgba(226, 87, 43, .06), transparent 60%);
        }

        /* ---------- reticle / benchmark mark (signature element) ---------- */
        .reticle {
            display: inline-block;
        }

        .reticle-pulse circle.ring {
            transform-origin: center;
            animation: reticlePulse 2.6s ease-out infinite;
        }

        .reticle-pulse circle.ring2 {
            animation-delay: 1.3s;
        }

        @keyframes reticlePulse {
            0% {
                transform: scale(0.55);
                opacity: .9;
            }

            80% {
                transform: scale(1.5);
                opacity: 0;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        /* corner survey ticks on cards */
        .survey-corners {
            position: relative;
        }

        .survey-corners::before,
        .survey-corners::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            border-top: 2px solid var(--orange);
            border-left: 2px solid var(--orange);
            top: 10px;
            left: 10px;
            opacity: 0;
            transform: translate(4px, 4px);
            transition: opacity .3s ease, transform .3s ease;
        }

        .survey-corners::after {
            top: auto;
            left: auto;
            bottom: 10px;
            right: 10px;
            border-top: none;
            border-left: none;
            border-bottom: 2px solid var(--orange);
            border-right: 2px solid var(--orange);
            transform: translate(-4px, -4px);
        }

        .survey-corners:hover::before,
        .survey-corners:hover::after {
            opacity: 1;
            transform: translate(0, 0);
        }

        /* ---------- cards ---------- */
        .feature-card {
            transition: transform .35s cubic-bezier(.2, .8, .2, 1), box-shadow .35s ease, border-color .35s ease;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 24px 40px -18px rgba(15, 33, 54, .28);
            border-color: rgba(226, 87, 43, .35);
        }

        .icon-box {
            transition: transform .35s cubic-bezier(.2, .8, .2, 1);
        }

        .feature-card:hover .icon-box {
            transform: rotate(-6deg) scale(1.06);
        }

        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #fbfaf6 100%);
        }

        /* ---------- reveal on scroll ---------- */
        .reveal {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity .7s cubic-bezier(.2, .7, .2, 1), transform .7s cubic-bezier(.2, .7, .2, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-stagger>* {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity .6s cubic-bezier(.2, .7, .2, 1), transform .6s cubic-bezier(.2, .7, .2, 1);
        }

        .reveal-stagger.is-visible>* {
            opacity: 1;
            transform: translateY(0);
        }

        /* ---------- mobile menu ---------- */
        #mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s cubic-bezier(.4, 0, .2, 1);
        }

        #mobile-menu.open {
            max-height: 480px;
        }

        .hamburger span {
            transition: transform .3s ease, opacity .3s ease;
            transform-origin: center;
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        /* ---------- form focus ---------- */
        input:focus-visible,
        textarea:focus-visible,
        select:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 2px solid var(--orange);
            outline-offset: 2px;
        }

        .chip {
            transition: transform .25s ease, box-shadow .25s ease, background .25s ease;
        }

        .chip:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 18px -10px rgba(15, 33, 54, .3);
        }

        .step-num {
            position: relative;
        }

        .step-line {
            background: repeating-linear-gradient(90deg, var(--line) 0 8px, transparent 8px 16px);
        }
    </style>
</head>

<body class="text-slate-800 antialiased bg-white">

    {{-- reusable reticle svg used as bullet / eyebrow mark --}}
    @php
        $reticle =
            '<svg viewBox="0 0 24 24" class="w-full h-full" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><circle cx="12" cy="12" r="2.2" fill="currentColor"/><path d="M12 1v4M12 19v4M1 12h4M19 12h4" stroke="currentColor" stroke-width="1.4"/></svg>';
    @endphp

    {{-- NAVBAR --}}
    <header id="site-header" class="fixed top-0 left-0 right-0 z-50 nav-blur">
        <div
            class="max-w-7xl mx-auto px-3 xs:px-4 sm:px-6 flex items-center justify-between flex-nowrap gap-2 h-16 sm:h-20">
            <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0 flex-1 lg:flex-none">
                <img src="{{ asset('logo.png') }}" alt="Lineout Wala Surveyors Logo"
                    class="w-9 h-9 sm:w-14 sm:h-14 object-contain flex-shrink-0 transition-transform duration-300 group-hover:scale-105" />
                <div class="min-w-0">
                    <span
                        class="text-[#0F2136] font-bold text-sm sm:text-xl block leading-tight display truncate">Lineout
                        Wala
                        Surveyors</span>
                    <span
                        class="hidden sm:block text-slate-500 text-sm font-semibold mono tracking-wide whitespace-nowrap">Perfect
                        Lineout · Perfect
                        Construction</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-9">
                <a href="#home"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">Home</a>
                <a href="#services"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">Services</a>
                <a href="#features"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">Features</a>
                <a href="#how-it-works"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">How
                    It
                    Works</a>
                <a href="#about"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">About</a>
                <a href="#contact"
                    class="nav-link text-slate-700 hover:text-[#0F2136] text-base font-semibold transition-colors">Contact</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-4 flex-shrink-0">
                <a href="{{ route('login') }}"
                    class="btn-primary text-white text-xs sm:text-base font-bold px-3 sm:px-8 py-2 sm:py-3 rounded-lg sm:rounded-2xl shadow-lg whitespace-nowrap flex items-center gap-1">
                    Login <span class="btn-arrow hidden xs:inline">→</span>
                </a>
                <button id="menu-toggle" aria-label="Toggle menu" aria-expanded="false"
                    class="hamburger lg:hidden flex flex-col justify-center gap-[5px] w-8 h-8 sm:w-9 sm:h-9 items-center flex-shrink-0">
                    <span class="block w-5 sm:w-6 h-0.5 bg-[#0F2136] rounded-full"></span>
                    <span class="block w-5 sm:w-6 h-0.5 bg-[#0F2136] rounded-full"></span>
                    <span class="block w-5 sm:w-6 h-0.5 bg-[#0F2136] rounded-full"></span>
                </button>
            </div>
        </div>

        {{-- mobile menu panel --}}
        <div id="mobile-menu" class="lg:hidden border-t border-[#E4DECF] bg-[#F7F4EC]/98">
            <nav class="flex flex-col px-4 sm:px-6 py-4 gap-1">
                <a href="#home"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">Home</a>
                <a href="#services"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">Services</a>
                <a href="#features"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">Features</a>
                <a href="#how-it-works"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">How
                    It Works</a>
                <a href="#about"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">About</a>
                <a href="#contact"
                    class="mobile-link px-3 py-3 rounded-xl text-slate-800 font-semibold text-base hover:bg-white transition-colors">Contact</a>
            </nav>
        </div>
    </header>

    {{-- HERO --}}
    <section id="home"
        class="blueprint blueprint-fade min-h-screen flex items-center pt-24 px-4 relative overflow-hidden">
        <div class="max-w-7xl mx-auto w-full py-14 sm:py-24 lg:py-28 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="reveal">
                    <span
                        class="inline-flex items-center gap-2 sm:gap-3 bg-white border border-[#E4DECF] text-[#0F2136] text-[10px] sm:text-xs font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-full mb-6 sm:mb-8 shadow-sm">
                        <span class="w-4 h-4 text-[#E2572B] reticle reticle-pulse relative">
                            <svg viewBox="0 0 24 24" class="w-4 h-4 relative z-10" fill="none">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6" />
                                <circle cx="12" cy="12" r="2" fill="currentColor" />
                                <path d="M12 1v4M12 19v4M1 12h4M19 12h4" stroke="currentColor" stroke-width="1.6" />
                            </svg>
                        </span>
                        Trusted Land Survey & Construction Services
                    </span>
                    <h1
                        class="text-4xl sm:text-5xl lg:text-6xl xl:text-6xl font-bold text-[#0F2136] leading-[1.05] tracking-tight mb-5 sm:mb-6 display">
                        Perfect Lineout,
                        <span class="block text-[#E2572B]">Perfect Construction</span>
                    </h1>
                    <p
                        class="text-slate-600 text-base sm:text-lg lg:text-xl max-w-xl mb-8 sm:mb-10 leading-relaxed font-medium">
                        Lineout Wala Surveyors uses Total Station and modern survey instruments to deliver precise
                        land surveys, building lineout, plot demarcation and construction survey — so every
                        foundation starts on the correct line and every boundary sits exactly where it should.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-10 sm:mb-16">
                        <a href="#contact"
                            class="inline-flex items-center justify-center btn-primary text-white font-bold px-6 sm:px-10 py-4 sm:py-5 rounded-2xl shadow-xl text-base sm:text-lg">
                            Get Started Today <span class="btn-arrow ml-1">→</span>
                        </a>
                        <a href="#features"
                            class="btn-outline inline-flex items-center justify-center bg-white text-[#0F2136] font-bold px-6 sm:px-10 py-4 sm:py-5 rounded-2xl border-2 border-[#E4DECF] shadow-sm text-base sm:text-lg">
                            Explore Features
                        </a>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 pt-8 sm:pt-10 border-t border-[#E4DECF]">
                        <div class="space-y-1">
                            <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0F2136] display"><span
                                    data-count="20">0</span>+</div>
                            <div class="text-slate-600 text-xs sm:text-sm font-semibold">Completed Projects</div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0F2136] display"><span
                                    data-count="15">0</span>+</div>
                            <div class="text-slate-600 text-xs sm:text-sm font-semibold">Survey Experts</div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0F2136] display"><span
                                    data-count="4">0</span></div>
                            <div class="text-slate-600 text-xs sm:text-sm font-semibold">Core Survey Services</div>
                        </div>
                        <div class="space-y-1">
                            <div class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0F2136] display">24/7</div>
                            <div class="text-slate-600 text-xs sm:text-sm font-semibold">Field Support</div>
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block reveal" style="transition-delay:.12s">
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <svg viewBox="0 0 200 200" class="w-[420px] h-[420px] text-[#0F2136]/[0.06]">
                            <circle cx="100" cy="100" r="90" fill="none" stroke="currentColor"
                                stroke-width="1" />
                            <circle cx="100" cy="100" r="60" fill="none" stroke="currentColor"
                                stroke-width="1" />
                            <path d="M100 2v196M2 100h196" stroke="currentColor" stroke-width="1" />
                        </svg>
                    </div>
                    <div class="relative bg-white rounded-3xl shadow-2xl border border-[#E4DECF] p-6 lg:p-8">
                        <div
                            class="flex items-center gap-3 lg:gap-4 mb-4 lg:mb-6 pb-3 lg:pb-4 border-b border-[#E4DECF]">
                            <div
                                class="w-10 h-10 lg:w-12 lg:h-12 bg-gradient-to-br from-[#0F2136] to-[#E2572B] rounded-xl flex items-center justify-center text-white flex-shrink-0">
                                <svg class="w-5 h-5 lg:w-6 lg:h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9" stroke-width="1.8" />
                                    <circle cx="12" cy="12" r="2" fill="currentColor"
                                        stroke="none" />
                                    <path stroke-width="1.8" d="M12 3v4M12 17v4M3 12h4M17 12h4" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-slate-900 text-sm lg:text-base mono">TS-2024-001</p>
                                <p class="text-xs lg:text-sm text-slate-500">Residential Plot Survey</p>
                            </div>
                            <span
                                class="px-2.5 py-1 bg-[#2F8F5B]/10 text-[#2F8F5B] text-[10px] lg:text-xs font-bold rounded-full flex-shrink-0">In
                                Progress</span>
                        </div>
                        <div class="space-y-3 lg:space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs lg:text-sm text-slate-500 font-medium">Assigned To</span>
                                <span class="font-semibold text-slate-900 text-sm lg:text-base">Rajesh Surveyor</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs lg:text-sm text-slate-500 font-medium">Coordinates</span>
                                <span class="font-semibold text-slate-900 text-sm lg:text-base mono">19.99°N
                                    73.78°E</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs lg:text-sm text-slate-500 font-medium">Due Date</span>
                                <span class="font-semibold text-slate-900 text-sm lg:text-base">15 Jul 2024</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5 lg:h-3 overflow-hidden">
                                <div class="bg-gradient-to-r from-[#0F2136] to-[#E2572B] h-full rounded-full transition-all duration-1000"
                                    style="width: 65%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SERVICES --}}
    <section id="services" class="py-16 sm:py-24 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-20 max-w-3xl mx-auto reveal">
                <p
                    class="text-[#E2572B] text-xs sm:text-sm font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-4 mono">
                    ⊕ Core Survey Services</p>
                <h2
                    class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#0F2136] tracking-tight mb-4 sm:mb-6 display">
                    Professional Services by Lineout Wala
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                    Trusted survey solutions for land planning, construction layout, and plot demarcation projects.
                    We deliver precision, compliance, and clear field instructions for every site.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 reveal-stagger">
                <div
                    class="feature-card survey-corners stat-card rounded-3xl p-6 sm:p-8 border border-[#E4DECF] shadow-sm">
                    <div
                        class="icon-box w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#0F2136] to-[#16324F] rounded-2xl flex items-center justify-center mb-5 sm:mb-6 shadow-lg">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 2l3 8h8l-6.5 4.7L19 22l-7-5-7 5 2.5-7.3L1 10h8l3-8z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg sm:text-xl mb-2 sm:mb-3 display">Land Survey</h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Accurate land boundary surveys, topographic mapping, and site planning for residential and
                        commercial projects.
                    </p>
                </div>

                <div
                    class="feature-card survey-corners stat-card rounded-3xl p-6 sm:p-8 border border-[#E4DECF] shadow-sm">
                    <div
                        class="icon-box w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#E2572B] to-[#C3441B] rounded-2xl flex items-center justify-center mb-5 sm:mb-6 shadow-lg">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 21h16M12 17V3m-4 14V7m8 10V7" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg sm:text-xl mb-2 sm:mb-3 display">Building Lineout</h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Precision building lineout services for foundations, structural grids, and layout control on
                        construction sites.
                    </p>
                </div>

                <div
                    class="feature-card survey-corners stat-card rounded-3xl p-6 sm:p-8 border border-[#E4DECF] shadow-sm">
                    <div
                        class="icon-box w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#AD8A5D] to-[#8C6D45] rounded-2xl flex items-center justify-center mb-5 sm:mb-6 shadow-lg">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg sm:text-xl mb-2 sm:mb-3 display">Plot Demarcation</h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Reliable plot boundary marking, corner staking and legal demarcation for land subdivision and
                        site delivery.
                    </p>
                </div>

                <div
                    class="feature-card survey-corners stat-card rounded-3xl p-6 sm:p-8 border border-[#E4DECF] shadow-sm">
                    <div
                        class="icon-box w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-[#2F8F5B] to-[#20714A] rounded-2xl flex items-center justify-center mb-5 sm:mb-6 shadow-lg">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 3v18M3 12h18" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-slate-900 text-lg sm:text-xl mb-2 sm:mb-3 display">Construction Survey
                    </h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Comprehensive construction surveying for site layout, quality control, and project milestone
                        verification.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES --}}
    <section id="features" class="py-16 sm:py-24 px-4 blueprint">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-20 max-w-3xl mx-auto reveal">
                <p
                    class="text-[#E2572B] text-xs sm:text-sm font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-4 mono">
                    ⊕ Why Choose Us</p>
                <h2
                    class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#0F2136] tracking-tight mb-4 sm:mb-6 display">
                    Precision You Can Rely On
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                    From the first site visit to the final handover, Lineout Wala Surveyors keeps every survey
                    accurate, documented, and delivered on time.
                </p>
            </div>
            @php
                $features = [
                    [
                        'icon' =>
                            '<circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4"/>',
                        'color' => 'from-[#0F2136] to-[#16324F]',
                        'title' => 'Dedicated Field Teams',
                        'desc' =>
                            'Experienced surveyors assigned to your site with clear timelines, so every visit is planned and every deadline is met.',
                    ],
                    [
                        'icon' =>
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
                        'color' => 'from-[#E2572B] to-[#C3441B]',
                        'title' => 'Digital Survey Reports',
                        'desc' =>
                            'Every survey is documented with location-tagged, project-ready reports you can download and keep on record.',
                    ],
                    [
                        'icon' =>
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                        'color' => 'from-[#AD8A5D] to-[#8C6D45]',
                        'title' => 'Verified Site Confirmation',
                        'desc' =>
                            'Every lineout and demarcation is signed off on site and confirmed with the client before we move to the next step.',
                    ],
                    [
                        'icon' =>
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
                        'color' => 'from-[#2F8F5B] to-[#20714A]',
                        'title' => 'Transparent Pricing',
                        'desc' =>
                            'Clear, upfront quotes for every service with no hidden charges, so you always know what you are paying for.',
                    ],
                    [
                        'icon' =>
                            '<circle cx="12" cy="12" r="9" stroke-width="1.8"/><path stroke-width="1.8" d="M12 3v4M12 17v4M3 12h4M17 12h4"/>',
                        'color' => 'from-[#16324F] to-[#0F2136]',
                        'title' => 'Multi-Site Coverage',
                        'desc' =>
                            'From single plots to multi-site projects across branches, our teams are equipped to handle jobs of any scale.',
                    ],
                    [
                        'icon' =>
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                        'color' => 'from-[#C3441B] to-[#E2572B]',
                        'title' => 'Real-Time Project Updates',
                        'desc' =>
                            'Get notified as your survey moves from assigned to in-progress to completed — no need to chase for status.',
                    ],
                    [
                        'icon' =>
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
                        'color' => 'from-[#8C6D45] to-[#AD8A5D]',
                        'title' => 'Experienced Surveyors',
                        'desc' =>
                            'A trained, well-equipped survey team using modern instruments to deliver accuracy on every job, every time.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 reveal-stagger">
                @foreach ($features as $f)
                    <div
                        class="feature-card survey-corners bg-white rounded-3xl p-6 sm:p-8 border border-[#E4DECF] shadow-sm">
                        <div
                            class="icon-box w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br {{ $f['color'] }} rounded-2xl flex items-center justify-center mb-5 sm:mb-6 shadow-lg">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                {!! $f['icon'] !!}
                            </svg>
                        </div>
                        <h3 class="font-bold text-slate-900 text-lg sm:text-xl mb-2 sm:mb-3 display">
                            {{ $f['title'] }}</h3>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">{{ $f['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section id="how-it-works" class="py-16 sm:py-24 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-20 max-w-3xl mx-auto reveal">
                <p
                    class="text-[#E2572B] text-xs sm:text-sm font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-4 mono">
                    ⊕ Simple & Effective</p>
                <h2
                    class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#0F2136] tracking-tight mb-4 sm:mb-6 display">
                    How It Works
                </h2>
                <p class="text-slate-600 text-base sm:text-lg leading-relaxed">
                    From your first call to a signed-off site, here's how we take your project from inquiry to
                    accurate, on-ground results.
                </p>
            </div>

            <div class="relative grid grid-cols-1 md:grid-cols-3 gap-10 sm:gap-8 reveal-stagger">
                <div class="hidden md:block absolute top-8 sm:top-10 left-[16.5%] right-[16.5%] h-0.5 step-line"></div>

                <div class="text-center relative">
                    <div
                        class="step-num w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-[#0F2136] to-[#16324F] rounded-3xl flex items-center justify-center mx-auto mb-5 sm:mb-6 text-white text-3xl sm:text-4xl font-bold shadow-xl display">
                        1
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mb-3 sm:mb-4 display">Share Your
                        Requirement</h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xs mx-auto">
                        Tell us your plot location and the service you need — land survey, lineout, demarcation or
                        construction survey — and we schedule a site visit.
                    </p>
                </div>

                <div class="text-center relative">
                    <div
                        class="step-num w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-[#E2572B] to-[#C3441B] rounded-3xl flex items-center justify-center mx-auto mb-5 sm:mb-6 text-white text-3xl sm:text-4xl font-bold shadow-xl display">
                        2
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mb-3 sm:mb-4 display">On-Site Survey</h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xs mx-auto">
                        Our surveyors carry out the fieldwork with Total Station and modern instruments, marking
                        accurate lines, corners and boundaries on the ground.
                    </p>
                </div>

                <div class="text-center relative">
                    <div
                        class="step-num w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-[#2F8F5B] to-[#20714A] rounded-3xl flex items-center justify-center mx-auto mb-5 sm:mb-6 text-white text-3xl sm:text-4xl font-bold shadow-xl display">
                        3
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mb-3 sm:mb-4 display">Report & Handover
                    </h3>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed max-w-xs mx-auto">
                        We share a signed-off survey report and confirm the work with you on site, so you can move
                        ahead with full confidence.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="py-16 sm:py-24 px-4 blueprint">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-12 lg:gap-16 items-center">

                <div class="order-2 lg:order-1 reveal">
                    <p
                        class="text-[#E2572B] text-xs sm:text-sm font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-4 mono">
                        ⊕ About Lineout Wala</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#0F2136] tracking-tight mb-4 sm:mb-6 display">
                        Built for
                        <span class="text-[#E2572B]">Survey Precision</span>
                    </h2>
                    <p class="text-slate-700 text-base sm:text-lg leading-relaxed mb-4 sm:mb-6 font-medium">
                        <strong class="text-[#0F2136]">Lineout Wala Surveyors</strong> delivers professional land
                        survey and construction layout services with precision, speed, and field-ready documentation.
                        Our team specializes in building lineout, plot demarcation, boundary marking and construction
                        survey work.
                    </p>
                    <p class="text-slate-700 text-base sm:text-lg leading-relaxed mb-6 sm:mb-8 font-medium">
                        We combine experienced survey teams, modern Total Station equipment, and reliable field
                        workflows to support site preparation, layout accuracy, and construction readiness across
                        every project — that's what "Perfect Lineout, Perfect Construction" means to us.
                    </p>
                    <ul class="space-y-3 sm:space-y-4">
                        @php
                            $points = [
                                'Total Station based precision survey equipment',
                                'Experienced, trained field survey teams',
                                'On-site confirmation & sign-off for every job',
                                'Detailed, project-ready survey reports',
                                'Support for residential, commercial & multi-branch projects',
                                'Timely, reliable field visits with clear communication',
                            ];
                        @endphp
                        @foreach ($points as $point)
                            <li
                                class="flex items-center gap-3 sm:gap-4 text-slate-700 text-sm sm:text-base font-semibold group">
                                <span
                                    class="w-6 h-6 sm:w-7 sm:h-7 bg-gradient-to-br from-[#0F2136] to-[#E2572B] text-white rounded-full flex items-center justify-center flex-shrink-0 shadow-md transition-transform duration-300 group-hover:scale-110 p-1.5">
                                    {!! $reticle !!}
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="order-1 lg:order-2 reveal" style="transition-delay:.1s">
                    <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl border border-[#E4DECF]">
                        <p
                            class="text-slate-500 text-[10px] sm:text-xs font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-2 sm:mb-3 mono">
                            Our Track Record</p>
                        <div class="text-5xl sm:text-7xl font-bold text-[#0F2136] leading-none mb-2 sm:mb-3 display">
                            <span data-count="20">0</span>+</div>
                        <p class="text-slate-600 text-sm sm:text-lg mb-6 sm:mb-10 font-semibold">Land & construction
                            survey projects completed
                        </p>

                        <div class="grid grid-cols-3 gap-3 sm:gap-4 mb-6 sm:mb-10">
                            <div
                                class="chip bg-[#0F2136]/[0.04] rounded-2xl p-4 sm:p-6 text-center border border-[#E4DECF]">
                                <div class="text-2xl sm:text-4xl font-bold text-[#0F2136] display"><span
                                        data-count="15">0</span>+</div>
                                <div class="text-slate-600 text-xs sm:text-sm mt-2 sm:mt-3 font-bold">Survey Experts
                                </div>
                            </div>
                            <div
                                class="chip bg-[#E2572B]/[0.06] rounded-2xl p-4 sm:p-6 text-center border border-[#E4DECF]">
                                <div class="text-2xl sm:text-4xl font-bold text-[#0F2136] display"><span
                                        data-count="4">0</span></div>
                                <div class="text-slate-600 text-xs sm:text-sm mt-2 sm:mt-3 font-bold">Core Services
                                </div>
                            </div>
                            <div
                                class="chip bg-[#2F8F5B]/[0.06] rounded-2xl p-4 sm:p-6 text-center border border-[#E4DECF]">
                                <div class="text-2xl sm:text-4xl font-bold text-[#0F2136] display">24/7</div>
                                <div class="text-slate-600 text-xs sm:text-sm mt-2 sm:mt-3 font-bold">Field Support
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-[#E4DECF] pt-6 sm:pt-8">
                            <p
                                class="text-slate-500 text-[10px] sm:text-xs font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-5 mono">
                                What We Cover</p>
                            <div class="flex flex-wrap gap-2 sm:gap-3">
                                @foreach (['Land Survey', 'Building Lineout', 'Plot Demarcation', 'Construction Survey', 'Total Station Equipment'] as $service)
                                    <span
                                        class="chip bg-[#0F2136]/[0.04] text-[#0F2136] text-xs sm:text-sm px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-xl font-bold border border-[#E4DECF]">{{ $service }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="py-16 sm:py-24 px-4 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 sm:gap-12 lg:gap-16 items-start">

                <div class="reveal">
                    <p
                        class="text-[#E2572B] text-xs sm:text-sm font-black uppercase tracking-[0.15em] sm:tracking-[0.2em] mb-3 sm:mb-4 mono">
                        ⊕ Get in Touch</p>
                    <h2
                        class="text-3xl sm:text-4xl lg:text-5xl font-bold text-[#0F2136] tracking-tight mb-4 sm:mb-6 display">
                        Contact Lineout Wala
                    </h2>
                    <p class="text-slate-700 text-base sm:text-lg leading-relaxed mb-8 sm:mb-12 font-medium">
                        Have questions about Lineout Wala Surveyors? Reach out to our team and we will assist you with
                        your survey, lineout, or demarcation requirements.
                        Please share your project location and scope for quick support.
                    </p>
                    <div class="space-y-6 sm:space-y-8">
                        <div class="flex items-start gap-4 sm:gap-5 group">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-[#25D366]/[0.12] rounded-2xl flex items-center justify-center flex-shrink-0 border border-[#E4DECF] transition-transform duration-300 group-hover:-translate-y-1">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#25D366]" viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.39 1.26 4.81L2 22l5.42-1.36c1.38.74 2.95 1.16 4.62 1.16h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.86 13.72c-.25.7-1.24 1.29-1.99 1.44-.53.11-1.22.2-3.54-.75-2.97-1.23-4.89-4.19-5.04-4.39-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.17 1.03-2.47.27-.3.6-.37.8-.37.2 0 .4.002.57.01.18.008.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.66-.15.27.1 1.72.81 2.02.96.3.15.5.22.57.35.07.13.07.75-.18 1.45z" />
                                </svg>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] sm:text-xs font-black text-slate-500 uppercase tracking-wider mb-2 mono">
                                    Call / WhatsApp</p>
                                <a href="tel:+918600702712"
                                    class="text-slate-900 font-bold text-lg sm:text-xl hover:text-[#E2572B] transition-colors block">+91
                                    86007 02712</a>
                                <a href="https://wa.me/918600702712" target="_blank" rel="noopener"
                                    class="text-slate-600 text-sm sm:text-base hover:text-[#25D366] transition-colors">Chat
                                    with us on WhatsApp</a>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 sm:gap-5 group">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-[#0F2136]/[0.04] rounded-2xl flex items-center justify-center flex-shrink-0 border border-[#E4DECF] transition-transform duration-300 group-hover:-translate-y-1">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#0F2136]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] sm:text-xs font-black text-slate-500 uppercase tracking-wider mb-2 mono">
                                    Organization</p>
                                <p class="text-slate-900 font-bold text-lg sm:text-xl">Lineout Wala</p>
                                <p class="text-slate-600 text-sm sm:text-base">Land Survey & Mapping Solutions</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 sm:gap-5 group">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-[#E2572B]/[0.06] rounded-2xl flex items-center justify-center flex-shrink-0 border border-[#E4DECF] transition-transform duration-300 group-hover:-translate-y-1">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#E2572B]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] sm:text-xs font-black text-slate-500 uppercase tracking-wider mb-2 mono">
                                    Location</p>
                                <p class="text-slate-900 font-bold text-lg sm:text-xl">Maharashtra, India</p>
                                <p class="text-slate-600 text-sm sm:text-base">Multi-office support available</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 sm:gap-5 group">
                            <div
                                class="w-12 h-12 sm:w-14 sm:h-14 bg-[#2F8F5B]/[0.06] rounded-2xl flex items-center justify-center flex-shrink-0 border border-[#E4DECF] transition-transform duration-300 group-hover:-translate-y-1">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-[#2F8F5B]" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <p
                                    class="text-[10px] sm:text-xs font-black text-slate-500 uppercase tracking-wider mb-2 mono">
                                    Support</p>
                                <p class="text-slate-900 font-bold text-lg sm:text-xl">24/7 Available</p>
                                <p class="text-slate-600 text-sm sm:text-base">Include logs, screenshots & details</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 sm:p-10 border border-[#E4DECF] shadow-xl reveal"
                    style="transition-delay:.1s">
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-6 sm:mb-8 display">Send a Message</h3>

                    @if (session('success'))
                        <div
                            class="mb-6 sm:mb-8 bg-[#2F8F5B]/10 border border-[#2F8F5B]/30 text-[#1F6B41] text-sm sm:text-base rounded-2xl px-4 sm:px-6 py-3 sm:py-4 font-bold flex items-center gap-2 sm:gap-3">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="contactForm" action="" method="POST" class="space-y-5 sm:space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label
                                    class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">First
                                    Name</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}"
                                    placeholder="Rajesh"
                                    class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B] @error('first_name') border-red-400 focus:ring-red-100 @enderror" />
                                @error('first_name')
                                    <p class="text-red-600 text-[10px] sm:text-xs mt-1 sm:mt-2 font-semibold">
                                        {{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">Last
                                    Name</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}"
                                    placeholder="Sharma"
                                    class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B] @error('last_name') border-red-400 focus:ring-red-100 @enderror" />
                                @error('last_name')
                                    <p class="text-red-600 text-[10px] sm:text-xs mt-1 sm:mt-2 font-semibold">
                                        {{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label
                                    class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="rajesh@company.com"
                                    class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B] @error('email') border-red-400 focus:ring-red-100 @enderror" />
                                @error('email')
                                    <p class="text-red-600 text-[10px] sm:text-xs mt-1 sm:mt-2 font-semibold">
                                        {{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label
                                    class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">Mobile
                                    Number</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                    inputmode="numeric" pattern="[0-9+ ]{7,15}" placeholder="98765 43210"
                                    class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B] @error('phone') border-red-400 focus:ring-red-100 @enderror" />
                                @error('phone')
                                    <p class="text-red-600 text-[10px] sm:text-xs mt-1 sm:mt-2 font-semibold">
                                        {{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">Subject</label>
                            <select name="subject"
                                class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm appearance-none cursor-pointer focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B]">
                                <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General
                                    Inquiry</option>
                                <option value="support" {{ old('subject') == 'support' ? 'selected' : '' }}>Technical
                                    Support</option>
                                <option value="feature" {{ old('subject') == 'feature' ? 'selected' : '' }}>Feature
                                    Request</option>
                                <option value="bug" {{ old('subject') == 'bug' ? 'selected' : '' }}>Bug Report
                                </option>
                            </select>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] sm:text-xs font-black text-slate-700 mb-2 sm:mb-3 uppercase tracking-wider">Message</label>
                            <textarea name="message" rows="5" placeholder="Tell us how we can help you..."
                                class="w-full border border-[#E4DECF] rounded-2xl px-4 sm:px-5 py-3 sm:py-4 text-sm sm:text-base bg-white transition-all shadow-sm resize-none focus:ring-4 focus:ring-[#E2572B]/10 focus:border-[#E2572B] @error('message') border-red-400 focus:ring-red-100 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-600 text-[10px] sm:text-xs mt-1 sm:mt-2 font-semibold">
                                    {{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" id="contactSubmit"
                            class="w-full btn-primary text-white font-bold py-4 sm:py-5 rounded-2xl text-base sm:text-lg shadow-xl inline-flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.39 1.26 4.81L2 22l5.42-1.36c1.38.74 2.95 1.16 4.62 1.16h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.86 13.72c-.25.7-1.24 1.29-1.99 1.44-.53.11-1.22.2-3.54-.75-2.97-1.23-4.89-4.19-5.04-4.39-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.17 1.03-2.47.27-.3.6-.37.8-.37.2 0 .4.002.57.01.18.008.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.66-.15.27.1 1.72.81 2.02.96.3.15.5.22.57.35.07.13.07.75-.18 1.45z" />
                            </svg>
                            Send via WhatsApp
                        </button>
                        <p class="text-center text-xs sm:text-sm text-slate-500">Tapping send opens WhatsApp with your
                            message pre-filled to <span class="mono font-semibold text-slate-700">+91 86007
                                02712</span>.</p>
                    </form>
                </div>

            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-[#0F2136] text-slate-400 py-12 sm:py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-12 mb-8 sm:mb-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center flex-shrink-0 p-1.5 shadow-xl">
                            <img src="{{ asset('logo.png') }}" alt="Lineout Wala Surveyors Logo"
                                class="w-full h-full object-contain" />
                        </div>
                        <div>
                            <span class="text-white font-bold text-xl block display">Lineout Wala Surveyors</span>
                            <span class="text-slate-500 text-sm font-semibold mono">Perfect Lineout · Perfect
                                Construction</span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-base leading-relaxed mb-6">
                        Trusted survey services for land, construction, plot demarcation and site layout projects.
                        Lineout Wala delivers accurate field surveys and survey-ready reports for builders and
                        developers.
                    </p>
                    <a href="https://wa.me/918600702712" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2.5 text-white font-semibold text-base hover:text-[#25D366] transition-colors">
                        <svg class="w-5 h-5 text-[#25D366] flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.39 1.26 4.81L2 22l5.42-1.36c1.38.74 2.95 1.16 4.62 1.16h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.86 13.72c-.25.7-1.24 1.29-1.99 1.44-.53.11-1.22.2-3.54-.75-2.97-1.23-4.89-4.19-5.04-4.39-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.17 1.03-2.47.27-.3.6-.37.8-.37.2 0 .4.002.57.01.18.008.43-.07.67.51.25.6.85 2.07.92 2.22.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.75-.87.95-1.17.2-.3.4-.25.66-.15.27.1 1.72.81 2.02.96.3.15.5.22.57.35.07.13.07.75-.18 1.45z" />
                        </svg>
                        +91 86007 02712
                    </a>
                </div>

                <div>
                    <h4 class="text-white font-bold text-lg mb-6 display">Quick Links</h4>
                    <ul class="space-y-4">
                        <li><a href="#home"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Home</a>
                        </li>
                        <li><a href="#features"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Features</a>
                        </li>
                        <li><a href="#how-it-works"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">How
                                It Works</a></li>
                        <li><a href="#contact"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Contact</a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-bold text-lg mb-6 display">Legal</h4>
                    <ul class="space-y-4">
                        <li><a href="{{ route('privacy-policy') }}"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Privacy
                                Policy</a></li>
                        <li><a href="{{ route('delete-account') }}"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Delete
                                Account</a></li>
                        <li><a href="{{ route('login') }}"
                                class="text-slate-400 hover:text-white hover:pl-1.5 transition-all text-base font-medium">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 pt-8 text-center text-sm sm:text-base text-slate-500 font-medium">
                <p class="mb-2">© {{ date('Y') }} Lineout Wala Surveyors. All rights reserved.</p>
                <p class="text-slate-600">Designed and Developed by Jijau Softwares</p>
            </div>
        </div>
    </footer>

    <script>
        // contact form -> WhatsApp
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(contactForm);
                const firstName = (fd.get('first_name') || '').trim();
                const lastName = (fd.get('last_name') || '').trim();
                const email = (fd.get('email') || '').trim();
                const phone = (fd.get('phone') || '').trim();
                const subjectMap = {
                    general: 'General Inquiry',
                    support: 'Technical Support',
                    feature: 'Feature Request',
                    bug: 'Bug Report'
                };
                const subject = subjectMap[fd.get('subject')] || 'General Inquiry';
                const message = (fd.get('message') || '').trim();

                let text = `Hello Lineout Wala Surveyors,%0A%0A`;
                text += `*Name:* ${encodeURIComponent(firstName + ' ' + lastName)}%0A`;
                if (email) text += `*Email:* ${encodeURIComponent(email)}%0A`;
                if (phone) text += `*Mobile:* ${encodeURIComponent(phone)}%0A`;
                text += `*Subject:* ${encodeURIComponent(subject)}%0A`;
                text += `*Message:* ${encodeURIComponent(message)}`;

                window.open(`https://wa.me/918600702712?text=${text}`, '_blank');
            });
        }

        // nav shadow on scroll
        const header = document.getElementById('site-header');
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
        onScroll();
        window.addEventListener('scroll', onScroll, {
            passive: true
        });

        // mobile menu toggle
        const menuToggle = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        menuToggle.addEventListener('click', () => {
            const isOpen = mobileMenu.classList.toggle('open');
            menuToggle.classList.toggle('open', isOpen);
            menuToggle.setAttribute('aria-expanded', isOpen);
        });
        document.querySelectorAll('.mobile-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('open');
                menuToggle.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // scroll reveal
        const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });
            revealEls.forEach(el => io.observe(el));

            // stagger children delays
            document.querySelectorAll('.reveal-stagger').forEach(group => {
                [...group.children].forEach((child, i) => {
                    child.style.transitionDelay = (i * 0.08) + 's';
                });
            });
        } else {
            revealEls.forEach(el => el.classList.add('is-visible'));
        }

        // animated stat counters
        const counters = document.querySelectorAll('[data-count]');
        const animateCount = (el) => {
            const target = parseInt(el.getAttribute('data-count'), 10);
            const duration = 1200;
            const start = performance.now();
            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(eased * target);
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };
        if ('IntersectionObserver' in window) {
            const countIo = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCount(entry.target);
                        countIo.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.5
            });
            counters.forEach(el => countIo.observe(el));
        } else {
            counters.forEach(el => {
                el.textContent = el.getAttribute('data-count');
            });
        }
    </script>

</body>

</html>
