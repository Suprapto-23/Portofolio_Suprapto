<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Suprapto, S.Kom. | Portfolio')</title>
    <meta name="description" content="Portfolio Suprapto, lulusan S1 Teknologi Informasi. Dokumentasi proyek, pengalaman, kompetensi, dan sertifikasi di bidang pengembangan web dan sistem informasi.">
    <meta name="theme-color" content="#F7FAFF">
    <meta name="color-scheme" content="light">

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('favicon/favicon.png') }}" rel="icon" type="image/png">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
        :root {
            --pra-blue: #1677FF;
            --pra-blue-dark: #0B1B3A;
            --pra-muted: #64748B;
            --pra-line: rgba(211, 225, 244, .78);
            --pra-ease: cubic-bezier(.22, 1, .36, 1);
        }

        html { scroll-behavior: smooth; scrollbar-gutter: stable; }
        body {
            position: relative;
            isolation: isolate;
            font-family: 'Poppins', sans-serif;
            background: #F7FAFF;
            color: var(--pra-blue-dark);
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }
        p, .font-inter { font-family: 'Inter', sans-serif; }
        ::selection { background: #1677FF; color: #fff; }
        :focus-visible { outline: 3px solid rgba(22, 119, 255, .5); outline-offset: 3px; }

        /* Ambient background: memberi kedalaman tanpa mengganggu konten. */
        .pra-ambient {
            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 12% 8%, rgba(22,119,255,.055), transparent 32%),
                radial-gradient(ellipse at 90% 34%, rgba(112,72,255,.045), transparent 30%),
                #F7FAFF;
        }
        .pra-ambient::before,
        .pra-ambient::after {
            content: '';
            position: absolute;
            width: 22rem;
            height: 22rem;
            border-radius: 9999px;
            filter: blur(90px);
            opacity: .42;
            animation: praAmbientDrift 18s ease-in-out infinite alternate;
        }
        .pra-ambient::before { top: 12%; left: -13rem; background: rgba(58,145,255,.16); }
        .pra-ambient::after { top: 52%; right: -14rem; background: rgba(126,102,255,.13); animation-delay: -8s; }
        @keyframes praAmbientDrift {
            from { transform: translate3d(0,0,0) scale(.94); }
            to { transform: translate3d(30px,24px,0) scale(1.08); }
        }

        /* Skip link dan progress baca. */
        .skip-link {
            position: fixed; top: 10px; left: 12px; z-index: 100;
            transform: translateY(-160%); border-radius: 12px;
            background: #0B1B3A; color: white; padding: 11px 16px;
            font-size: 13px; font-weight: 600; transition: transform .2s ease;
        }
        .skip-link:focus { transform: translateY(0); }
        #siteProgress {
            position: fixed; inset: 0 auto auto 0; height: 3px; width: 0;
            z-index: 70; pointer-events: none;
            background: linear-gradient(90deg, #1677FF 0%, #27B4FF 55%, #795BFF 100%);
            box-shadow: 0 0 12px rgba(22,119,255,.35);
            transition: width .08s linear;
        }

        /* Glass navbar. */
        .glass-nav {
            background: rgba(255,255,255,.84);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(221,231,245,.72);
            transition: background .3s ease, box-shadow .3s ease, height .3s ease;
        }
        .glass-nav.is-scrolled {
            background: rgba(255,255,255,.94);
            box-shadow: 0 12px 34px -24px rgba(11,27,58,.34);
        }
        .brand-mark {
            position: relative; isolation: isolate;
            box-shadow: 0 8px 22px -10px rgba(22,119,255,.65);
            transition: transform .35s var(--pra-ease), box-shadow .35s ease;
        }
        .brand-link:hover .brand-mark { transform: rotate(-5deg) translateY(-2px); box-shadow: 0 12px 25px -9px rgba(22,119,255,.55); }
        .nav-link {
            position: relative; color: #526078;
            transition: color .25s ease, background .25s ease, transform .25s var(--pra-ease);
        }
        .nav-link::after {
            content: ''; position: absolute; left: 20px; right: 20px; bottom: 5px;
            height: 2px; border-radius: 99px; background: linear-gradient(90deg,#1677FF,#6B69FF);
            transform: scaleX(0); transform-origin: center; transition: transform .3s var(--pra-ease);
        }
        .nav-link:hover { color: #1677FF; background: #F1F6FF; transform: translateY(-1px); }
        .nav-link.active { color: #1677FF; background: #EEF5FF; font-weight: 600; }
        .nav-link.active::after { transform: scaleX(1); }
        .nav-cta { box-shadow: 0 8px 22px -12px rgba(22,119,255,.8); transition: transform .25s var(--pra-ease), box-shadow .25s ease; }
        .nav-cta:hover { transform: translateY(-2px); box-shadow: 0 12px 25px -10px rgba(22,119,255,.65); }

        /* Mobile navigation. */
        #mobile-menu-backdrop {
            position: fixed; inset: 0; z-index: 48;
            background: rgba(11,27,58,.22); backdrop-filter: blur(3px);
            opacity: 0; visibility: hidden; transition: opacity .25s ease, visibility .25s ease;
        }
        #mobile-menu-backdrop.is-visible { opacity: 1; visibility: visible; }
        #mobile-menu {
            z-index: 51; border: 1px solid rgba(220,231,245,.9);
            box-shadow: 0 24px 65px -25px rgba(11,27,58,.32);
            transition: opacity .26s var(--pra-ease), transform .26s var(--pra-ease), visibility .26s ease;
            visibility: hidden;
        }
        #mobile-menu.is-open { opacity: 1; transform: translateY(0) scale(1); visibility: visible; }
        .mobile-link { transition: background .2s ease, color .2s ease, transform .2s var(--pra-ease); }
        .mobile-link:active { transform: scale(.985); }

        /* Footer & interactive social buttons. */
        .social-icon { transition: transform .3s var(--pra-ease), color .25s ease, background .25s ease, border-color .25s ease, box-shadow .3s ease; }
        .social-icon:hover { transform: translateY(-4px) scale(1.04); color: #fff; }
        .social-linkedin:hover { background-color: #0A66C2; border-color: #0A66C2; box-shadow: 0 10px 20px -8px rgba(10,102,194,.6); }
        .social-github:hover { background-color: #24292e; border-color: #24292e; box-shadow: 0 10px 20px -8px rgba(36,41,46,.6); }
        .social-whatsapp:hover { background-color: #25D366; border-color: #25D366; box-shadow: 0 10px 20px -8px rgba(37,211,102,.6); }
        .social-instagram:hover { background: linear-gradient(45deg,#f58529,#dd2a7b,#8134af,#515bd4); border-color: transparent; box-shadow: 0 10px 20px -8px rgba(221,42,123,.6); }
        .footer-link { transition: color .2s ease, transform .2s var(--pra-ease); }
        .footer-link:hover { color: white; transform: translateX(4px); }

        /* Process strip: ringkasan alur kerja yang mudah dipahami pengunjung. */
        .process-step { transition: transform .3s var(--pra-ease), border-color .3s ease, box-shadow .3s ease; }
        .process-step:hover { transform: translateY(-4px); border-color: rgba(22,119,255,.35); box-shadow: 0 16px 32px -24px rgba(22,119,255,.45); }
        .process-number { background: linear-gradient(135deg,#1677FF,#6D5BFF); box-shadow: 0 7px 18px -8px rgba(22,119,255,.7); }

        @media (max-width: 767px) {
            .glass-nav { height: 76px !important; }
            #mobile-menu { top: 84px; left: 14px; right: 14px; }
            main { padding-top: 76px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body class="text-[#0B1B3A] bg-[#F7FAFF] antialiased overflow-x-hidden">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
    <div id="siteProgress" aria-hidden="true"></div>
    <div class="pra-ambient" aria-hidden="true"></div>

    <!-- ================= NAVBAR PERSONAL PORTOFOLIO ================= -->
    <header id="navbar" class="fixed top-0 left-0 w-full z-50 glass-nav h-[84px] flex items-center">
        <div class="max-w-[1180px] w-full mx-auto px-6 flex justify-between items-center">

            <!-- Personal Logo / Name Brand -->
            <a href="{{ route('home') }}" class="brand-link flex-shrink-0 flex items-center gap-3 transition-transform duration-300">
                <div class="brand-mark w-10 h-10 rounded-xl bg-gradient-to-br from-[#1677FF] to-[#7048FF] flex items-center justify-center text-white font-extrabold text-lg">
                    S
                </div>
                <div>
                    <span class="block font-extrabold text-[#0B1B3A] text-base leading-tight">Suprapto, S.Kom.</span>
                    <span class="block text-[11px] font-semibold text-[#1677FF] tracking-wide">Junior Web Programmer</span>
                </div>
            </a>

            <!-- Desktop Navigation Menu (Disesuaikan untuk Portofolio Pribadi) -->
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }} px-4 lg:px-5 py-2.5 text-[14.5px] font-medium rounded-full">Beranda</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }} px-4 lg:px-5 py-2.5 text-[14.5px] font-medium rounded-full">Profil</a>
                <a href="{{ route('skills') }}" class="nav-link {{ request()->routeIs('skills') ? 'active' : '' }} px-4 lg:px-5 py-2.5 text-[14.5px] font-medium rounded-full">Skill</a>
                <a href="{{ route('projects') }}" class="nav-link {{ request()->routeIs('projects', 'projects.show') ? 'active' : '' }} px-4 lg:px-5 py-2.5 text-[14.5px] font-medium rounded-full">Project</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }} px-4 lg:px-5 py-2.5 text-[14.5px] font-medium rounded-full">Hubungi</a>
            </nav>

            <!-- Mobile menu trigger -->
            <div class="flex md:hidden items-center">
                <button id="mobile-menu-btn" type="button" aria-label="Buka navigasi" aria-controls="mobile-menu" aria-expanded="false" class="rounded-xl border border-[#E1EAF6] bg-white/80 p-2.5 text-[#0B1B3A] shadow-sm transition hover:border-[#BBD5FF] hover:bg-[#F1F6FF] focus-visible:outline-none">
                    <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" /></svg>
                    <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="hidden h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" /></svg>
                </button>
            </div>

        <!-- Compact mobile navigation panel -->
        <nav id="mobile-menu" aria-label="Navigasi mobile" aria-hidden="true" class="absolute top-[92px] left-4 right-4 hidden flex-col gap-1 rounded-[22px] bg-white/95 p-3 opacity-0 translate-y-3 scale-[.98] md:hidden">
            <div class="px-3 pb-2 pt-1">
                <p class="text-[11px] font-bold uppercase tracking-[.16em] text-[#1677FF]">Jelajahi portfolio</p>
                <p class="mt-1 text-xs text-[#8190A5]">Profil, kompetensi, dan karya Suprapto.</p>
            </div>
            <a href="{{ route('home') }}" class="mobile-link {{ request()->routeIs('home') ? 'bg-[#EEF5FF] text-[#1677FF] font-semibold' : 'text-[#0B1B3A] font-medium hover:bg-[#F4F8FF]' }} rounded-xl px-4 py-3 text-sm">Beranda <span class="float-right text-[#9AAAC0]">01</span></a>
            <a href="{{ route('about') }}" class="mobile-link {{ request()->routeIs('about') ? 'bg-[#EEF5FF] text-[#1677FF] font-semibold' : 'text-[#0B1B3A] font-medium hover:bg-[#F4F8FF]' }} rounded-xl px-4 py-3 text-sm">Profil <span class="float-right text-[#9AAAC0]">02</span></a>
            <a href="{{ route('skills') }}" class="mobile-link {{ request()->routeIs('skills') ? 'bg-[#EEF5FF] text-[#1677FF] font-semibold' : 'text-[#0B1B3A] font-medium hover:bg-[#F4F8FF]' }} rounded-xl px-4 py-3 text-sm">Keahlian <span class="float-right text-[#9AAAC0]">03</span></a>
            <a href="{{ route('projects') }}" class="mobile-link {{ request()->routeIs('projects', 'projects.show') ? 'bg-[#EEF5FF] text-[#1677FF] font-semibold' : 'text-[#0B1B3A] font-medium hover:bg-[#F4F8FF]' }} rounded-xl px-4 py-3 text-sm">Portofolio <span class="float-right text-[#9AAAC0]">04</span></a>
            <a href="{{ route('contact') }}" class="mobile-link {{ request()->routeIs('contact') ? 'bg-[#EEF5FF] text-[#1677FF] font-semibold' : 'text-[#0B1B3A] font-medium hover:bg-[#F4F8FF]' }} rounded-xl px-4 py-3 text-sm">Hubungi <span class="float-right text-[#9AAAC0]">05</span></a>
            <div class="mt-2 border-t border-[#EDF2F8] px-3 pt-3 text-[11px] text-[#8A98AB]">Navigasi cepat ke seluruh bagian portfolio.</div>
        </nav>
        </div>
    </header>
    <div id="mobile-menu-backdrop" aria-hidden="true" class="md:hidden"></div>

    <!-- ================= MAIN CONTENT ================= -->
    <main id="main-content" class="pt-[84px]">
        @yield('content')
    </main>

    @if(request()->routeIs('home'))
<!-- ================= RINGKASAN ALUR KERJA ================= -->
<section aria-labelledby="process-heading" class="relative overflow-hidden border-y border-[#E4ECF7] bg-white/75 py-10 sm:py-12">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[.18em] text-[#1677FF]">Pendekatan kerja</span>
                <h2 id="process-heading" class="mt-1 text-xl font-bold tracking-tight text-[#0B1B3A] sm:text-2xl">Dari kebutuhan menjadi solusi</h2>
            </div>
            <p class="max-w-md text-sm leading-relaxed text-[#728198]">Alur sederhana yang membantu memastikan sistem dibangun sesuai kebutuhan dan dapat digunakan.</p>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
            <article class="process-step flex items-start gap-4 rounded-2xl border border-[#E3ECF8] bg-[#FBFDFF] p-4 sm:p-5">
                <span class="process-number flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-bold text-white">01</span>
                <div><h3 class="text-sm font-bold text-[#142544]">Pahami kebutuhan</h3><p class="mt-1 text-xs leading-relaxed text-[#75839A]">Mengidentifikasi masalah, pengguna, dan alur kerja.</p></div>
            </article>
            <article class="process-step flex items-start gap-4 rounded-2xl border border-[#E3ECF8] bg-[#FBFDFF] p-4 sm:p-5">
                <span class="process-number flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-bold text-white">02</span>
                <div><h3 class="text-sm font-bold text-[#142544]">Rancang dan bangun</h3><p class="mt-1 text-xs leading-relaxed text-[#75839A]">Menyusun struktur data, antarmuka, dan fitur sistem.</p></div>
            </article>
            <article class="process-step flex items-start gap-4 rounded-2xl border border-[#E3ECF8] bg-[#FBFDFF] p-4 sm:p-5">
                <span class="process-number flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-bold text-white">03</span>
                <div><h3 class="text-sm font-bold text-[#142544]">Uji dan evaluasi</h3><p class="mt-1 text-xs leading-relaxed text-[#75839A]">Memeriksa fungsi dan mengevaluasi hasil bersama pengguna.</p></div>
            </article>
        </div>
    </div>
</section>
@endif

<!-- ================= FOOTER PORTOFOLIO ================= -->
<footer class="relative overflow-hidden bg-[#071329] pt-12 text-white sm:pt-16 lg:pt-20">
    <!-- Abstract Glowing Ornaments -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-[#1677FF]/20 rounded-full blur-[110px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-[500px] h-[500px] bg-[#7048FF]/20 rounded-full blur-[130px] pointer-events-none"></div>
    <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

    <div class="relative z-10 mx-auto max-w-[1180px] px-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 sm:gap-10 lg:gap-16 pb-8 sm:pb-10 lg:pb-14 border-b border-white/10">

            <!-- Kolom 1: Personal Branding -->
            <div class="md:col-span-5 flex flex-col gap-3 sm:gap-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-[#1677FF] to-[#7048FF] flex items-center justify-center text-white font-extrabold text-xl shadow-lg">
                        S
                    </div>
                    <div>
                        <span class="block font-extrabold text-white text-lg leading-tight">Suprapto, S.Kom.</span>
                        <span class="block text-xs font-medium text-blue-400">Junior Web Programmer</span>
                    </div>
                </a>
                <p class="font-inter text-[#94A3B8] text-[13px] sm:text-[14.5px] leading-[1.6] sm:leading-[1.8] max-w-[400px]">
                    Portofolio Suprapto, lulusan S1 Teknologi Informasi yang membangun sistem informasi berbasis Laravel, PHP, dan MySQL, lengkap dengan proyek nyata, Hak Cipta, dan publikasi ilmiah.
                </p>
            </div>

            <!-- Kolom 2: Navigasi Menu -->
            <div class="md:col-span-3 flex flex-col gap-2 sm:gap-3.5">
                <h4 class="text-white font-bold text-[12.5px] sm:text-[14px] tracking-wider mb-1 sm:mb-2 uppercase relative inline-block after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-6 sm:after:w-8 after:h-[2px] after:bg-[#1677FF]">Navigasi</h4>
                <a href="{{ route('home') }}" class="footer-link text-[#94A3B8] hover:text-white hover:translate-x-1 transition-all duration-300 w-fit text-[13px] sm:text-[14.5px] mt-1 sm:mt-2">Beranda</a>
                <a href="{{ route('about') }}" class="footer-link text-[#94A3B8] hover:text-white hover:translate-x-1 transition-all duration-300 w-fit text-[13px] sm:text-[14.5px]">Profil Saya</a>
                <a href="{{ route('skills') }}" class="footer-link text-[#94A3B8] hover:text-white hover:translate-x-1 transition-all duration-300 w-fit text-[13px] sm:text-[14.5px]">Keahlian</a>
                <a href="{{ route('projects') }}" class="footer-link text-[#94A3B8] hover:text-white hover:translate-x-1 transition-all duration-300 w-fit text-[13px] sm:text-[14.5px]">Portofolio</a>
            </div>

            <!-- Kolom 3: Kontak & Social Media Interaktif -->
            <div class="md:col-span-4 flex flex-col gap-2.5 sm:gap-4">
                <h4 class="text-white font-bold text-[12.5px] sm:text-[14px] tracking-wider mb-1 sm:mb-2 uppercase relative inline-block after:content-[''] after:absolute after:-bottom-1.5 after:left-0 after:w-6 sm:after:w-8 after:h-[2px] after:bg-[#1677FF]">Terhubung</h4>
                <p class="font-inter text-[#94A3B8] text-[12.5px] sm:text-[14.0px] mt-1 sm:mt-2 mb-0.5 sm:mb-1">Terbuka untuk posisi Junior Web Programmer dan kolaborasi proyek.</p>

                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 mt-0.5 sm:mt-1">
                    <a href="https://linkedin.com/in/supraptokulo" target="_blank" rel="noopener" aria-label="LinkedIn" class="social-icon social-linkedin w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#94A3B8]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://github.com/Suprapto-23" target="_blank" rel="noopener" aria-label="GitHub" class="social-icon social-github w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#94A3B8]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    <a href="https://wa.me/6281229952175" target="_blank" rel="noopener" aria-label="WhatsApp" class="social-icon social-whatsapp w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#94A3B8]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.39 0 0 5.39 0 12.031c0 2.124.553 4.195 1.604 6.012L.35 24l6.096-1.601A11.966 11.966 0 0012.031 24c6.64 0 12.03-5.39 12.03-12.03S18.671 0 12.031 0zm0 22.009a9.92 9.92 0 01-5.074-1.39l-.364-.216-3.774.99 1-3.68-.237-.377a9.96 9.96 0 01-1.522-5.305c0-5.497 4.475-9.972 9.971-9.972 5.498 0 9.972 4.475 9.972 9.972s-4.474 9.972-9.972 9.972zm5.472-7.48c-.3-.15-1.774-.876-2.049-.977-.275-.1-.475-.15-.675.15-.2.3-.775.976-.95 1.176-.175.2-.35.226-.65.076a8.212 8.212 0 01-2.42-1.496 9.102 9.102 0 01-1.677-2.076c-.175-.3-.018-.464.132-.614.135-.135.3-.3.45-.45.15-.15.2-.263.3-.438.1-.176.05-.338-.025-.488-.075-.15-.675-1.626-.925-2.226-.244-.588-.492-.508-.675-.518-.175-.01-.375-.01-.575-.01-.2 0-.525.075-.8.375-.275.3-1.05 1.026-1.05 2.502 0 1.476 1.075 2.902 1.225 3.102.15.2 2.115 3.228 5.12 4.528.715.31 1.272.494 1.708.632.716.227 1.368.195 1.884.118.577-.086 1.774-.726 2.024-1.426.25-.7.25-1.302.175-1.426-.075-.126-.275-.202-.575-.352z"/></svg>
                    </a>
                    <a href="https://instagram.com/kulo_prapto" target="_blank" rel="noopener" aria-label="Instagram" class="social-icon social-instagram w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-[#94A3B8]">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="pt-4 sm:pt-6 lg:pt-8 flex flex-col sm:flex-row justify-center sm:justify-between items-center gap-2 sm:gap-4 text-center">
            <p class="font-inter text-[#91A0B5] text-[11.5px] sm:text-[13.5px]">&copy; {{ date('Y') }} <span class="text-white font-medium">SUPRAPTO</span>. All rights reserved.</p>
            <p class="font-inter text-[#91A0B5] text-[11.5px] sm:text-[13.5px]">
                Built with Laravel &amp; Tailwind CSS
            </p>
        </div>
    </div>
</footer>

    <!-- AOS: reveal yang ringan dan konsisten -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (window.AOS) {
                AOS.init({
                    duration: reduceMotion ? 0 : 680,
                    easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                    once: true,
                    offset: 72,
                    delay: 0,
                    disable: reduceMotion
                });
            }

            const header = document.getElementById('navbar');
            const progress = document.getElementById('siteProgress');
            let ticking = false;

            const updateScrollUI = () => {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const scrollable = document.documentElement.scrollHeight - window.innerHeight;
                const percent = scrollable > 0 ? (scrollTop / scrollable) * 100 : 0;
                if (progress) progress.style.width = `${Math.min(100, Math.max(0, percent))}%`;
                if (header) header.classList.toggle('is-scrolled', scrollTop > 12);
                ticking = false;
            };

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateScrollUI);
                    ticking = true;
                }
            }, { passive: true });
            window.addEventListener('resize', updateScrollUI, { passive: true });
            updateScrollUI();

            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const backdrop = document.getElementById('mobile-menu-backdrop');
            const iconMenu = document.getElementById('menu-icon');
            const iconClose = document.getElementById('close-icon');
            let closeTimer = null;

            const openMenu = () => {
                if (!btn || !menu || !backdrop) return;
                window.clearTimeout(closeTimer);
                menu.classList.remove('hidden');
                menu.classList.add('flex');
                backdrop.classList.add('is-visible');
                document.body.style.overflow = 'hidden';
                window.requestAnimationFrame(() => menu.classList.add('is-open'));
                btn.setAttribute('aria-expanded', 'true');
                btn.setAttribute('aria-label', 'Tutup navigasi');
                menu.setAttribute('aria-hidden', 'false');
                iconMenu?.classList.add('hidden');
                iconClose?.classList.remove('hidden');
            };

            const closeMenu = () => {
                if (!btn || !menu || !backdrop) return;
                menu.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                document.body.style.overflow = '';
                btn.setAttribute('aria-expanded', 'false');
                btn.setAttribute('aria-label', 'Buka navigasi');
                menu.setAttribute('aria-hidden', 'true');
                iconClose?.classList.add('hidden');
                iconMenu?.classList.remove('hidden');
                window.clearTimeout(closeTimer);
                closeTimer = window.setTimeout(() => { menu.classList.add('hidden'); menu.classList.remove('flex'); }, 280);
            };

            btn?.addEventListener('click', () => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                expanded ? closeMenu() : openMenu();
            });
            backdrop?.addEventListener('click', closeMenu);
            menu?.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && btn?.getAttribute('aria-expanded') === 'true') {
                    closeMenu();
                    btn.focus();
                }
            });
            window.matchMedia('(min-width: 768px)').addEventListener?.('change', event => {
                if (event.matches) closeMenu();
            });
        });
    </script>
</body>
</html>