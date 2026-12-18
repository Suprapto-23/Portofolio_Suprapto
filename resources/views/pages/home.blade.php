{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $P = config('portfolio', []);
    $S = config('portfolio_site', []);

    $stats    = $P['stats'] ?? [];
    $edu      = $P['education'] ?? [];
    $exps     = collect($P['experiences'] ?? []);
    $acts     = collect($P['activities'] ?? []);
    $ips      = collect($P['ip'] ?? []);
    $certs    = collect($P['certificates'] ?? [])->values();
    $projects = collect($P['projects'] ?? []);
    $hard     = collect($S['skills'] ?? [])->reject(fn ($g) => str_contains($g['title'] ?? '', 'Kolaborasi'));
    $thesis   = $S['thesis'] ?? [];
    $links    = $S['links'] ?? [];
    $cvFile   = $S['cv']['file'] ?? null;
    $cvUrl    = ($cvFile && file_exists(public_path($cvFile))) ? asset($cvFile) : null;
    $driveUrl = $P['drive_url'] ?? null;

    $heroPhoto  = \App\Support\Img::url('profile');
    $aboutPhoto = \App\Support\Img::url('about_photo');

    $dev = fn ($s, $v = 'original') => "https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/{$s}/{$s}-{$v}.svg";

    // Surat pencatatan Hak Cipta (taruh di public/documents/hak-cipta/)
    $ipFiles = [
        'posyandu' => 'documents/hak-cipta/hak-cipta-posyandu.pdf',
        'tiket'    => 'documents/hak-cipta/hak-cipta-tiket-lolong.pdf',
    ];
    $ipFileFor = function (string $title) use ($ipFiles) {
        foreach ($ipFiles as $kw => $path) {
            if (str_contains(strtolower($title), $kw) && file_exists(public_path($path))) {
                return asset($path);
            }
        }
        return null;
    };

    // Soft skill & pengetahuan
    $soft = [
        ['Teliti dan rapi', 'Black Box Testing valid di semua skenario; terbiasa mengecek ulang data dan rekap sebelum diserahkan.'],
        ['Analitis', 'Memahami kebutuhan pengguna lebih dulu sebelum merancang alur sistem dan struktur basis data.'],
        ['Komunikasi dan koordinasi', 'Humas KKN Desa Winduaji: menjembatani tim, perangkat desa, dan warga, sekaligus terbiasa berkoordinasi dengan mitra.'],
        ['Mandiri dan bisa kerja tim', 'Skripsi dikerjakan mandiri, sementara sistem tiket wisata dibangun bareng tim dua orang.'],
        ['Bertanggung jawab', 'Mengawal sistem sampai dipakai transaksi nyata dan mendampingi sesi pelatihan pengguna.'],
        ['Cepat beradaptasi', 'Terbiasa belajar hal baru sesuai proyek: Laravel, sistem pakar, pengolahan CSV/Excel, sampai integrasi WhatsApp Blast API.'],
    ];
    $knowledge = [
        'Sistem informasi', 'Administrasi & pengolahan data', 'Analisis & perancangan sistem', 'Perancangan basis data',
        'Rekayasa aplikasi web', 'Pengujian perangkat lunak', 'Sistem pakar', 'Keamanan siber (dasar)',
        'AI & machine learning (dasar)', 'UI/UX & desain grafis (dasar)', 'Kewirausahaan teknologi',
    ];

    // Poin profil Tentang Saya — lugas, jujur, tidak berlebihan
    
$more = [
    'Program Hibah PKM 2025: Terlibat dalam program hibah DPPM Kemdiktisaintek dengan memperoleh nilai A dan lolos evaluasi langsung di lokasi mitra.',

    'Pelatihan Mitra: Memandu pelatihan penggunaan sistem kepada 20 anggota mitra. Seluruh peserta menilai materi sesuai kebutuhan (56% sangat setuju, 44% setuju).',

    'Sertifikasi Kompetensi: Memiliki sertifikat BNSP Junior Web Programmer (2026–2029) serta menyelesaikan pelatihan Basic Graphic Design di BBPVP Semarang (80 JP, 5 unit kompetensi).',

    'Pengembangan Sistem Posyandu: Mengembangkan Sistem Informasi Manajemen Posyandu sebagai proyek skripsi yang lulus pengujian Black Box Testing dan memperoleh skor UAT 84,28% (kategori Sangat Layak).',

    'Pengolahan Data: Terampil menggunakan Microsoft Excel (SUM, IF, VLOOKUP, HLOOKUP) serta melakukan impor dan ekspor data CSV.',
];


    // Chip fokus singkat di bawah narasi Tentang Saya
    $aboutHighlights = [
        ['Sistem Informasi', '<path d="M4 6h16M4 12h16M4 18h10"/>'],
        ['Pengolahan Data', '<path d="M18 20V10M12 20V4M6 20v-6"/>'],
        ['Rapi & Kooperatif', '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
    ];

    // Ikon SVG ringan untuk dipakai ulang
    $arrow = '<svg class="pra-arrow" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>';
    $eye   = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    $checkSvg = '<svg class="pra-check-svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path class="pra-check-path" d="m5 12 5 5L20 7"/></svg>';

    // Helper ikon untuk kotak squircle kartu statistik
    $statIconFor = function (string $label, int $idx) {
        $l = strtolower($label);
        if (str_contains($l, 'ipk') || str_contains($l, 's1')) {
            return ['blue', '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>'];
        }
        if (str_contains($l, 'cipta') || str_contains($l, 'karya')) {
            return ['indigo', '<circle cx="12" cy="12" r="9"/><path d="M14.5 9.5a3.5 3.5 0 1 0 0 5"/>'];
        }
        if (str_contains($l, 'uat') || str_contains($l, 'kelayakan') || str_contains($l, '%')) {
            return ['cyan', '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>'];
        }
        if (str_contains($l, 'jurnal') || str_contains($l, 'publikasi')) {
            return ['sky', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>'];
        }
        return match ($idx % 4) {
            0 => ['blue', '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>'],
            1 => ['indigo', '<circle cx="12" cy="12" r="9"/><path d="M14.5 9.5a3.5 3.5 0 1 0 0 5"/>'],
            2 => ['cyan', '<path d="m5 12 5 5L20 7"/>'],
            default => ['sky', '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>'],
        };
    };

    // Siapkan sertifikat dengan pengecekan file aman
    $certData = [];
    $certsPrepared = $certs->map(function ($c) use (&$certData) {
        $imgRel = $c['image'] ?? '';
        $hasImg = $imgRel !== '' && file_exists(public_path($imgRel));
        $modalIdx = null;
        if ($hasImg) {
            $modalIdx = count($certData);
            $certData[] = [
                'src'    => asset($imgRel),
                'title'  => $c['title'] ?? '',
                'issuer' => $c['issuer'] ?? '',
                'date'   => $c['date'] ?? '',
                'note'   => $c['note'] ?? '',
                'desc'   => $c['desc'] ?? '',
                'url'    => $c['url'] ?? '',
            ];
        }
        return array_merge($c, [
            '_has_img'   => $hasImg,
            '_modal_idx' => $modalIdx,
        ]);
    });

    $bnspCert  = $certsPrepared->first(fn ($c) => str_contains(strtolower($c['title'] ?? ''), 'junior web programmer'));
    $bbpvpCert = $certsPrepared->first(fn ($c) => str_contains(strtolower($c['title'] ?? ''), 'basic graphic design'));
    $credCount = 1 + ($bnspCert ? 1 : 0) + ($bbpvpCert ? 1 : 0);
@endphp

<style>
    /* Transisi lintas halaman halus (Chrome/Edge modern) */
    @view-transition { navigation: auto; }
    ::view-transition-old(root) { animation: praPageOut 0.18s ease both; }
    ::view-transition-new(root) { animation: praPageIn 0.26s cubic-bezier(0.22, 1, 0.36, 1) both; }
    @keyframes praPageOut { from { opacity: 1; } to { opacity: 0; } }
    @keyframes praPageIn  { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }

    html { scrollbar-gutter: stable; }

    /* Container & helper layout murni CSS (aman walau tanpa npm run build) */
    .pra-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .pra-section {
        position: relative;
        padding: 84px 0;
        overflow-x: clip;
        scroll-margin-top: 86px;
    }
    .pra-section-tint {
        background: linear-gradient(180deg, #f6faff 0%, #fafcff 100%);
        border-top: 1px solid rgba(214, 229, 248, 0.72);
        border-bottom: 1px solid rgba(214, 229, 248, 0.72);
    }
    .pra-section-white { background: #ffffff; }

    @media (max-width: 768px) {
        .pra-section { padding: 62px 0; }
    }

    /* Tipografi konsisten */
    .pra-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #1677ff;
    }
    .pra-eyebrow::before {
        content: '';
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: linear-gradient(135deg, #0a6cff, #5f4fee);
        box-shadow: 0 0 0 4px rgba(22, 119, 255, 0.14);
    }
    .pra-h2 {
        font-size: clamp(28px, 3.6vw, 38px);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: #0b1b3a;
        margin: 0;
    }
    .pra-lead {
        margin: 12px 0 0;
        font-size: 15.5px;
        line-height: 1.75;
        color: #64748b;
    }
    .pra-head {
        max-width: 660px;
        margin-bottom: 44px;
    }
    .pra-head-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 44px;
    }
    .pra-sub-h3 {
        font-size: 18px;
        font-weight: 700;
        color: #0b1b3a;
        margin: 52px 0 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pra-sub-h3.first { margin-top: 0; }
    .pra-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 600;
        color: #1677ff;
        text-decoration: none;
        background: none;
        border: 0;
        padding: 0;
        cursor: pointer;
        transition: color 0.22s ease;
    }
    .pra-link:hover { color: #0a52cc; }
    .pra-link-lg { font-size: 14.5px; }
    .pra-arrow { transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1); }
    .pra-link:hover .pra-arrow, .pra-card:hover .pra-arrow { transform: translate(2px, -2px); }

    /* ================== HERO ================== */
    .pra-hero {
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 88% 18%, rgba(37, 174, 255, 0.14) 0%, rgba(255, 255, 255, 0) 46%),
                    radial-gradient(circle at 8% 82%, rgba(95, 79, 238, 0.08) 0%, rgba(255, 255, 255, 0) 40%),
                    #ffffff;
        padding: 46px 0 84px;
        scroll-margin-top: 86px;
    }
    @media (max-width: 768px) {
        .pra-hero { padding: 32px 0 64px; }
    }
    .pra-blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(72px);
        pointer-events: none;
        z-index: 0;
        will-change: transform;
    }
    .pra-blob-1 {
        top: -80px; right: -90px; width: 420px; height: 420px;
        background: rgba(22, 119, 255, 0.14);
        animation: praDrift 12s ease-in-out infinite alternate;
    }
    .pra-blob-2 {
        bottom: -90px; left: -110px; width: 340px; height: 340px;
        background: rgba(95, 79, 238, 0.1);
        animation: praDrift 15s ease-in-out infinite alternate-reverse;
    }
    @keyframes praDrift {
        0% { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(-18px, 22px, 0) scale(1.06); }
    }

    .pra-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr;
        gap: 44px;
        align-items: center;
    }
    @media (min-width: 960px) {
        .pra-hero-grid {
            grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.92fr);
            gap: 58px;
        }
    }
    .pra-hero-text { text-align: center; }
    @media (min-width: 960px) { .pra-hero-text { text-align: left; } }

    .pra-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 16px;
        margin-bottom: 22px;
        border-radius: 999px;
        border: 1px solid #d4e5fb;
        background: rgba(240, 247, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #1677ff;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 8px 20px -14px rgba(22, 119, 255, 0.4), inset 0 1px 0 rgba(255,255,255,0.9);
    }
    .pra-live-dot {
        position: relative;
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #16a34a;
        flex-shrink: 0;
    }
    .pra-live-dot::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 999px;
        background: rgba(22, 163, 74, 0.34);
        animation: praPulseRing 2.1s cubic-bezier(0, 0, 0.2, 1) infinite;
    }
    @keyframes praPulseRing {
        0% { transform: scale(0.8); opacity: 0.9; }
        85%, 100% { transform: scale(2); opacity: 0; }
    }

    .pra-hero-title {
        margin: 0;
        font-size: clamp(34px, 4.6vw, 52px);
        font-weight: 800;
        line-height: 1.09;
        letter-spacing: -0.025em;
        color: #0b1b3a;
    }
    .pra-grad-text {
        display: block;
        margin-top: 6px;
        font-size: clamp(24px, 3vw, 35px);
        background: linear-gradient(95deg, #0a6cff 0%, #22adff 52%, #5f4fee 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: praGradShift 7s ease-in-out infinite alternate;
    }
    @keyframes praGradShift {
        0% { background-position: 0% 50%; }
        100% { background-position: 100% 50%; }
    }
    .pra-hero-sub {
        margin: 14px 0 0;
        font-size: 16.5px;
        font-weight: 600;
        color: #0b1b3a;
    }
    .pra-hero-desc {
        margin: 14px auto 0;
        max-width: 570px;
        font-size: 15.5px;
        line-height: 1.8;
        color: #64748b;
    }
    @media (min-width: 960px) { .pra-hero-desc { margin-left: 0; margin-right: 0; } }

    .pra-hero-actions {
        margin-top: 30px;
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        justify-content: center;
    }
    @media (min-width: 960px) { .pra-hero-actions { justify-content: flex-start; } }

    /* Tombol interaktif dengan shimmer + klik ripple */
    .pra-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        height: 50px;
        padding: 0 28px;
        border-radius: 999px;
        font-size: 14.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, background-color 0.24s ease, border-color 0.24s ease;
    }
    .pra-btn:active { transform: scale(0.97); }
    .pra-btn-primary {
        color: #ffffff;
        background: linear-gradient(95deg, #0a72ff 0%, #5f4fee 100%);
        box-shadow: 0 12px 26px -10px rgba(22, 100, 255, 0.56);
    }
    .pra-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -10px rgba(22, 100, 255, 0.68);
    }
    .pra-btn-primary::after {
        content: '';
        position: absolute;
        top: 0; left: -120%;
        width: 55%; height: 100%;
        background: linear-gradient(115deg, transparent 0%, rgba(255,255,255,0.34) 50%, transparent 100%);
        transform: skewX(-20deg);
        transition: left 0.65s ease;
        pointer-events: none;
    }
    .pra-btn-primary:hover::after { left: 145%; }
    .pra-btn-outline {
        color: #1677ff;
        background: #ffffff;
        border: 1.5px solid #cde0ff;
    }
    .pra-btn-outline:hover {
        transform: translateY(-2px);
        border-color: #1677ff;
        background: #f2f8ff;
    }
    .pra-btn-white {
        color: #0b1b3a;
        background: #ffffff;
        height: 52px;
        padding: 0 32px;
        font-weight: 700;
        box-shadow: 0 14px 28px -12px rgba(6, 59, 145, 0.35);
    }
    .pra-btn-white:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 34px -12px rgba(6, 59, 145, 0.48);
    }

    /* Efek klik ripple */
    .pra-ripple {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        background: rgba(255, 255, 255, 0.42);
        animation: praRippleAnim 0.58s ease-out;
        pointer-events: none;
    }
    .pra-ripple-blue { background: rgba(22, 119, 255, 0.18); }
    @keyframes praRippleAnim {
        to { transform: scale(4); opacity: 0; }
    }

    .pra-socials {
        margin-top: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }
    @media (min-width: 960px) { .pra-socials { justify-content: flex-start; } }
    .pra-social-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        border: 1px solid #dce7f5;
        background: #ffffff;
        color: #1677ff;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .pra-social-btn:hover {
        transform: translateY(-3px);
        border-color: #1677ff;
        box-shadow: 0 10px 20px -12px rgba(22, 119, 255, 0.45);
    }

    /* Bingkai foto Hero + widget kaca melayang (gaya referensi 18 & 19) */
    .pra-hero-visual {
        position: relative;
        max-width: 390px;
        width: 100%;
        margin: 0 auto;
    }
    @media (min-width: 960px) { .pra-hero-visual { max-width: 420px; margin-left: auto; margin-right: 0; } }
    .pra-hero-backdrop {
        position: absolute;
        inset: -14px -12px 18px 18px;
        border-radius: 34px;
        background: linear-gradient(145deg, rgba(22, 119, 255, 0.14) 0%, rgba(120, 96, 255, 0.12) 100%);
        border: 1px solid rgba(255, 255, 255, 0.8);
        transform: rotate(3.5deg);
        z-index: 0;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .pra-hero-visual:hover .pra-hero-backdrop { transform: rotate(1.5deg) scale(1.015); }
    .pra-hero-frame {
        position: relative;
        z-index: 1;
        width: 100%;
        aspect-ratio: 4 / 4.65;
        overflow: hidden;
        border-radius: 28px;
        border: 1px solid #d9e7fa;
        background: linear-gradient(135deg, #eaf3ff, #dde6ff);
        box-shadow: 0 26px 52px -26px rgba(18, 107, 255, 0.36);
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .pra-hero-visual:hover .pra-hero-frame { transform: translateY(-4px); }
    .pra-hero-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.7s ease;
    }
    .pra-hero-visual:hover .pra-hero-frame img { transform: scale(1.025); }

    .pra-float-widget {
        position: absolute;
        z-index: 3;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.82);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.95);
        box-shadow: 0 14px 32px -12px rgba(22, 119, 255, 0.28), inset 0 1px 0 rgba(255, 255, 255, 1);
        color: #1677ff;
    }
    .pra-float-top {
        top: 26px;
        right: -18px;
        animation: praFloatY 4.6s ease-in-out infinite alternate;
    }
    .pra-float-bottom {
        bottom: 34px;
        left: -18px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        color: #5f4fee;
        animation: praFloatY 5.4s ease-in-out infinite alternate-reverse;
    }
    @keyframes praFloatY {
        0% { transform: translate3d(0, 0, 0) rotate(-2deg); }
        100% { transform: translate3d(0, -10px, 0) rotate(3deg); }
    }
    @media (max-width: 600px) {
        .pra-float-top { right: 8px; top: 14px; width: 46px; height: 46px; }
        .pra-float-bottom { left: 8px; bottom: 16px; width: 44px; height: 44px; }
    }

    /* ================== FLOATING STATS BAR (INSPIRASI REF 18 & 19) ================== */
    .pra-stats-wrap {
        position: relative;
        z-index: 4;
        background: linear-gradient(180deg, transparent 0%, transparent 46%, #ffffff 46%, #ffffff 100%);
        margin-top: -38px;
        padding-bottom: 14px;
    }
    @media (max-width: 768px) {
        .pra-stats-wrap { margin-top: -22px; }
    }
    .pra-stats-card {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 16px;
        padding: 24px 22px;
        border-radius: 26px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid #e1ecfb;
        box-shadow: 0 22px 52px -28px rgba(18, 107, 255, 0.28), 0 4px 14px -6px rgba(11, 27, 58, 0.06);
    }
    @media (min-width: 860px) {
        .pra-stats-card {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
            padding: 26px 12px;
        }
        .pra-stat-item + .pra-stat-item {
            border-left: 1px solid #e7effa;
        }
    }
    .pra-stat-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 4px 14px;
        transition: transform 0.28s ease;
    }
    .pra-stat-item:hover { transform: translateY(-2px); }
    .pra-stat-item:hover .pra-squircle { transform: scale(1.08) rotate(-3deg); }
    .pra-stat-num {
        margin: 0;
        font-size: clamp(22px, 2.3vw, 27px);
        font-weight: 800;
        line-height: 1.1;
        color: #0b1b3a;
        font-variant-numeric: tabular-nums;
    }
    .pra-stat-label {
        margin: 4px 0 0;
        font-size: 12.5px;
        line-height: 1.35;
        font-weight: 500;
        color: #64748b;
    }

    /* Kotak ikon squircle berwarna lembut */
    .pra-squircle {
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.9), 0 6px 14px -8px rgba(22, 119, 255, 0.28);
    }
    .pra-sq-blue   { background: linear-gradient(135deg, #eaf4ff, #d6eaff); color: #1677ff; }
    .pra-sq-indigo { background: linear-gradient(135deg, #f1f1ff, #e0e2ff); color: #5f4fee; }
    .pra-sq-cyan   { background: linear-gradient(135deg, #e7f8ff, #d1f0ff); color: #0284c7; }
    .pra-sq-sky    { background: linear-gradient(135deg, #eef6ff, #dbeafe); color: #2563eb; }

    /* ================== KARTU UMUM + SPOTLIGHT HOVER ================== */
    .pra-card {
        position: relative;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dce7f5;
        border-radius: 22px;
        box-shadow: 0 3px 12px -6px rgba(11, 27, 58, 0.06), 0 12px 28px -20px rgba(22, 119, 255, 0.16);
        transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                    border-color 0.28s ease;
    }
    .pra-card::before {
        content: '';
        position: absolute;
        inset: 0;
        opacity: 0;
        pointer-events: none;
        background: radial-gradient(360px circle at var(--mx, 50%) var(--my, 50%), rgba(22, 119, 255, 0.075), transparent 65%);
        transition: opacity 0.3s ease;
        z-index: 0;
    }
    .pra-card > * { position: relative; z-index: 1; }
    .pra-card:hover {
        transform: translateY(-5px);
        border-color: rgba(22, 119, 255, 0.38);
        box-shadow: 0 22px 42px -22px rgba(22, 119, 255, 0.28), 0 6px 14px -8px rgba(11, 27, 58, 0.07);
    }
    .pra-card:hover::before { opacity: 1; }

    /* Animasi garis centang SVG tergambar saat masuk viewport */
    .pra-check-svg { flex-shrink: 0; color: #1677ff; margin-top: 2px; }
    .pra-check-path {
        stroke-dasharray: 28;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-aos]:not(.aos-animate) .pra-check-path {
        stroke-dashoffset: 28;
    }

    /* ================== TENTANG SAYA ================== */
    .pra-about-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        align-items: center;
    }
    @media (min-width: 960px) {
        .pra-about-grid.has-photo {
            grid-template-columns: minmax(0, 1.32fr) minmax(0, 0.92fr);
            gap: 54px;
        }
    }
    .pra-about-p {
        margin: 0 0 16px;
        font-size: 15.5px;
        line-height: 1.82;
        color: #5b6b82;
    }
    .pra-pill-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 22px 0 26px;
    }
    .pra-focus-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 999px;
        background: #f2f7ff;
        border: 1px solid #d9e8fc;
        font-size: 13px;
        font-weight: 600;
        color: #0b1b3a;
        transition: transform 0.24s ease, border-color 0.24s ease, background-color 0.24s ease;
    }
    .pra-focus-pill svg { color: #1677ff; }
    .pra-focus-pill:hover { transform: translateY(-2px); background: #ffffff; border-color: #1677ff; }

    .pra-check-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }
    .pra-check-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 14.5px;
        line-height: 1.65;
        color: #172542;
    }

    .pra-about-photo {
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid #dce7f5;
        background: #f4f9ff;
        box-shadow: 0 18px 42px -24px rgba(18, 107, 255, 0.28);
        transition: transform 0.42s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.42s ease;
    }
    .pra-about-photo:hover { transform: translateY(-4px); box-shadow: 0 26px 50px -22px rgba(18, 107, 255, 0.34); }
    .pra-about-photo img {
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.65s ease;
    }
    .pra-about-photo:hover img { transform: scale(1.03); }

    /* Baris bawah 3 kartu kredensial: Pendidikan/Skripsi, BNSP, BBPVP (tanpa garis biru atas!) */
    .pra-cred-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        margin-top: 48px;
        align-items: stretch;
    }
    @media (min-width: 720px) {
        .pra-cred-grid.cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .pra-cred-grid.cols-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .pra-cred-grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    .pra-cred-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 26px;
        background: linear-gradient(180deg, #ffffff 0%, #f9fcff 100%);
    }
    .pra-cred-top {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .pra-cred-tag {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #1677ff;
    }
    .pra-cred-tag.indigo { color: #5f4fee; }
    .pra-cred-tag.cyan   { color: #0284c7; }
    .pra-cred-title {
        margin: 3px 0 0;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        color: #0b1b3a;
    }
    .pra-cred-org {
        margin: 4px 0 0;
        font-size: 13.5px;
        line-height: 1.4;
        color: #64748b;
    }
    .pra-cred-meta {
        margin: 18px 0 0;
        padding: 9px 14px;
        border-radius: 12px;
        border: 1px solid #e3edf9;
        background: #ffffff;
        font-size: 13px;
        font-weight: 600;
        color: #0b1b3a;
    }
    .pra-cred-body {
        margin: 16px 0 22px;
        font-size: 13.5px;
        line-height: 1.68;
        color: #64748b;
    }
    .pra-cred-body strong { display: block; color: #0b1b3a; margin-bottom: 4px; font-weight: 600; }
    .pra-card-footer {
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid #e7eff9;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px 22px;
    }

    /* ================== TIMELINE PERJALANAN KULIAH ================== */
    .pra-timeline {
        list-style: none;
        padding: 0 0 0 34px;
        margin: 0;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 26px;
    }
    .pra-timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 26px;
        bottom: 26px;
        width: 2px;
        border-radius: 2px;
        background: linear-gradient(180deg, #1677ff 0%, #8ebdff 60%, #dce7f5 100%);
    }
    .pra-timeline-item { position: relative; }
    .pra-dot {
        position: absolute;
        left: -34px;
        top: 28px;
        width: 16px;
        height: 16px;
        border-radius: 999px;
        background: #1677ff;
        border: 3px solid #f7fbff;
        box-shadow: 0 0 0 4px rgba(22, 119, 255, 0.14);
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }
    .pra-timeline-item:hover .pra-dot {
        transform: scale(1.18);
        box-shadow: 0 0 0 7px rgba(22, 119, 255, 0.2);
    }
    .pra-exp-card { padding: 26px 28px; }
    .pra-exp-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }
    .pra-exp-period {
        padding: 6px 14px;
        border-radius: 999px;
        background: #f0f6ff;
        border: 1px solid #d9e8fc;
        font-size: 12.5px;
        font-weight: 600;
        color: #0b1b3a;
        white-space: nowrap;
    }
    .pra-exp-points {
        list-style: none;
        padding: 0;
        margin: 18px 0 0;
        display: flex;
        flex-direction: column;
        gap: 9px;
        font-size: 14.5px;
        line-height: 1.68;
        color: #475569;
    }
    .pra-exp-points li { display: flex; align-items: flex-start; gap: 11px; }
    .pra-exp-bullet { width: 6px; height: 6px; border-radius: 999px; background: #1677ff; margin-top: 9px; flex-shrink: 0; }
    .pra-tag-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
    .pra-tag {
        padding: 5px 12px;
        border-radius: 8px;
        background: #eef6ff;
        border: 1px solid #dcedff;
        font-size: 12px;
        font-weight: 600;
        color: #1677ff;
    }

    /* ================== GRID UMUM ================== */
    .pra-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        align-items: stretch;
    }
    @media (min-width: 760px) { .pra-grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

    .pra-grid-3 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 22px;
        align-items: stretch;
    }
    @media (min-width: 680px) { .pra-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (min-width: 1024px) { .pra-grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); } }

    /* ================== SKILL CHIP + DEKORASI KACA ================== */
    .pra-skills-header-art {
        display: none;
        align-items: center;
        gap: 10px;
    }
    @media (min-width: 860px) { .pra-skills-header-art { display: flex; } }
    .pra-mini-float {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid #d9e8fc;
        box-shadow: 0 10px 24px -12px rgba(22, 119, 255, 0.25);
        color: #1677ff;
        animation: praFloatY 4.5s ease-in-out infinite alternate;
    }
    .pra-mini-float:nth-child(2) { color: #5f4fee; animation-delay: -1.8s; animation-duration: 5.2s; }
    .pra-mini-float:nth-child(3) { color: #0284c7; animation-delay: -3s; animation-duration: 4.8s; }

    .pra-chip {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 8px 15px 8px 12px;
        border-radius: 999px;
        border: 1px solid #dce8f8;
        background: #f5f9ff;
        font-size: 13.5px;
        font-weight: 600;
        color: #0b1b3a;
        transition: transform 0.24s ease, border-color 0.24s ease, background-color 0.24s ease, box-shadow 0.24s ease;
    }
    .pra-chip:hover {
        transform: translateY(-2px);
        background: #ffffff;
        border-color: rgba(22, 119, 255, 0.48);
        box-shadow: 0 8px 18px -12px rgba(22, 119, 255, 0.36);
    }
    .pra-chip-plain { padding: 8px 16px; background: #ffffff; }

    /* ================== PROYEK ================== */
    .pra-project-card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .pra-project-thumb {
        position: relative;
        aspect-ratio: 16 / 9.4;
        overflow: hidden;
        background: #f2f7ff;
        border-bottom: 1px solid #e7effa;
    }
    .pra-project-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .pra-project-card:hover .pra-project-thumb img { transform: scale(1.05); }
    .pra-project-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 26px;
    }
    .pra-arrow-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 1px solid #d5e5fb;
        background: #f5f9ff;
        color: #1677ff;
        text-decoration: none;
        transition: transform 0.28s ease, background-color 0.24s ease, color 0.24s ease, border-color 0.24s ease;
    }
    .pra-arrow-circle:hover {
        transform: translateX(3px);
        background: #1677ff;
        border-color: #1677ff;
        color: #ffffff;
    }

    /* ================== SERTIFIKAT GRID ================== */
    .pra-cert-card {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .pra-cert-btn-img {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        padding: 0;
        border: 0;
        border-bottom: 1px solid #ecf2fa;
        background: #f4f9ff;
        overflow: hidden;
        cursor: zoom-in;
    }
    .pra-cert-btn-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
        transition: transform 0.6s ease;
    }
    .pra-cert-card:hover .pra-cert-btn-img img { transform: scale(1.04); }
    .pra-cert-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 22px;
    }

    /* ================== CTA BANNER (INSPIRASI REF 18 & 19) ================== */
    .pra-cta-box {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        padding: 46px 42px;
        background: linear-gradient(125deg, #063b91 0%, #1672ff 54%, #6847f5 100%);
        box-shadow: 0 26px 52px -22px rgba(18, 107, 255, 0.45);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
    }
    @media (max-width: 720px) { .pra-cta-box { padding: 34px 26px; } }
    .pra-cta-glow-1 {
        position: absolute; top: -80px; right: -60px; width: 320px; height: 320px;
        border-radius: 50%; background: rgba(255, 255, 255, 0.12); filter: blur(44px); pointer-events: none;
    }
    .pra-cta-glow-2 {
        position: absolute; bottom: -90px; left: 22%; width: 280px; height: 280px;
        border-radius: 50%; background: rgba(37, 174, 255, 0.24); filter: blur(50px); pointer-events: none;
    }
    .pra-cta-left {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        gap: 22px;
        max-width: 600px;
    }
    .pra-plane-box {
        display: none;
        width: 64px;
        height: 64px;
        flex-shrink: 0;
        border-radius: 20px;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.34);
        color: #ffffff;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }
    @media (min-width: 640px) { .pra-plane-box { display: flex; } }
    .pra-plane-box svg { animation: praPlaneFloat 3.8s ease-in-out infinite alternate; }
    .pra-cta-box:hover .pra-plane-box { transform: translate(6px, -6px) rotate(-6deg); }
    @keyframes praPlaneFloat {
        0% { transform: translate3d(-2px, 2px, 0); }
        100% { transform: translate3d(3px, -4px, 0); }
    }

    /* ================== AOS FADE-IN & FADE-OUT SMOOTH ================== */
    [data-aos="pra-fade"] {
        opacity: 0;
        transform: translate3d(0, 18px, 0);
        transition-property: opacity, transform;
        transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
    }
    [data-aos="pra-fade"].aos-animate { opacity: 1; transform: translate3d(0, 0, 0); }

    [data-aos="pra-cert-fade"] {
        opacity: 0;
        transform: translate3d(0, 12px, 0);
        transition-property: opacity, transform;
        transition-timing-function: cubic-bezier(0.25, 0.85, 0.35, 1);
    }
    [data-aos="pra-cert-fade"].aos-animate { opacity: 1; transform: translate3d(0, 0, 0); }

    /* ================== MODAL SERTIFIKAT (UKURAN PASTI RAPI + SLIDE SAMPING) ================== */
    #certModal {
        margin: auto;
        padding: 0;
        border: 1px solid #dce7f5;
        border-radius: 22px;
        background: #ffffff;
        width: min(92vw, 900px);
        max-width: 900px;
        max-height: 86vh;
        overflow: hidden;
        box-shadow: 0 28px 64px -20px rgba(11, 27, 58, 0.45);
    }
    #certModal[open] {
        display: block;
        animation: praModalPop 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }
    #certModal::backdrop {
        background: rgba(11, 27, 58, 0.62);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }
    @keyframes praModalPop {
        from { opacity: 0; transform: translate3d(0, 14px, 0) scale(0.96); }
        to   { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
    }
    .pra-modal-grid {
        display: grid;
        grid-template-columns: 1fr;
        max-height: 86vh;
        overflow-y: auto;
    }
    @media (min-width: 820px) {
        .pra-modal-grid {
            grid-template-columns: minmax(0, 1.48fr) minmax(0, 1fr);
            height: min(74vh, 520px);
            overflow: hidden;
        }
    }
    .pra-modal-stage {
        position: relative;
        background: #0b1b3a;
        height: 290px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 18px 52px;
    }
    @media (min-width: 820px) {
        .pra-modal-stage { height: 100%; padding: 24px 56px; }
    }
    .pra-slide-viewport {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 10px;
    }
    .pra-slide-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        pointer-events: none;
        will-change: transform, opacity;
        user-select: none;
    }
    .pra-nav-circle {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.92);
        color: #0b1b3a;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 8px 20px -8px rgba(0, 0, 0, 0.45);
        transition: transform 0.22s ease, background-color 0.22s ease;
    }
    .pra-nav-circle:hover { background: #ffffff; transform: translateY(-50%) scale(1.08); }
    .pra-nav-prev { left: 10px; }
    .pra-nav-next { right: 10px; }

    .pra-modal-side {
        display: flex;
        flex-direction: column;
        padding: 24px 26px;
        overflow-y: auto;
        background: #ffffff;
    }
    .pra-modal-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e6eef8;
    }
    .pra-modal-count {
        padding: 4px 12px;
        border-radius: 999px;
        background: #eaf4ff;
        color: #1677ff;
        font-size: 12px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .pra-modal-close {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        border: 1px solid #dce7f5;
        background: #ffffff;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: color 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
    }
    .pra-modal-close:hover { color: #1677ff; border-color: #1677ff; background: #f4f9ff; }
    #certMetaWrap {
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.22s ease;
    }

    /* ================== TOMBOL BACK TO TOP ================== */
    #praBackTop {
        position: fixed;
        right: 22px;
        bottom: 24px;
        z-index: 45;
        width: 46px;
        height: 46px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid #dce7f5;
        color: #1677ff;
        box-shadow: 0 12px 28px -10px rgba(11, 27, 58, 0.2);
        opacity: 0;
        transform: translate3d(0, 14px, 0) scale(0.92);
        pointer-events: none;
        cursor: pointer;
        transition: opacity 0.28s ease, transform 0.3s ease;
    }
    #praBackTop.is-visible { opacity: 1; transform: translate3d(0, 0, 0) scale(1); pointer-events: auto; }
    #praBackTop:hover { transform: translate3d(0, -3px, 0) scale(1.05); background: #ffffff; }
    #praBackTop svg.pra-ring-svg { position: absolute; inset: 0; transform: rotate(-90deg); }

    @media (prefers-reduced-motion: reduce) {
        .pra-blob, .pra-grad-text, .pra-live-dot::after, .pra-float-top, .pra-float-bottom, .pra-mini-float, .pra-plane-box svg, #certModal[open] {
            animation: none !important;
        }
        [data-aos], .pra-card, .pra-check-path {
            transition: none !important;
            opacity: 1 !important;
            transform: none !important;
            stroke-dashoffset: 0 !important;
        }
    }
</style>

{{-- ======================= HERO ======================= --}}
<section id="home" class="pra-hero">
    <div class="pra-blob pra-blob-1" data-parallax="0.06"></div>
    <div class="pra-blob pra-blob-2" data-parallax="-0.05"></div>

    <div class="pra-container">
        <div class="pra-hero-grid">
            <div class="pra-hero-text" data-aos="pra-fade" data-aos-duration="620">
                <div class="pra-badge-pill">
                    <span class="pra-live-dot" aria-hidden="true"></span>
                    <span>Lulusan S1 Teknologi Informasi 2026</span>
                </div>

                <h1 class="pra-hero-title">
                    Halo, saya Suprapto.
                    <span class="pra-grad-text">Information Technology</span>
                </h1>
                <p class="pra-hero-sub">ITSNU Pekalongan, IPK 3,76</p>

                <p class="pra-hero-desc">
                    Lulusan S1 Teknologi Informasi ITSNU Pekalongan dengan IPK 3,76. Berfokus pada pengembangan sistem informasi berbasis web, pengelolaan basis data, dan solusi digital yang fungsional.
                </p>

                <div class="pra-hero-actions">
                    <a href="#journey" class="pra-btn pra-btn-primary" data-ripple>
                        <span>Lihat perjalanan kuliah</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m6 13 6 6 6-6"/></svg>
                    </a>
                    @if($cvUrl)
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="pra-btn pra-btn-outline" data-ripple="blue">{{ $S['cv']['label'] ?? 'Unduh CV' }}</a>
                    @else
                        <a href="{{ route('contact') }}" class="pra-btn pra-btn-outline" data-ripple="blue">Hubungi saya</a>
                    @endif
                </div>

                <div class="pra-socials">
                    <a href="{{ $links['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="pra-social-btn" data-ripple="blue"><img src="{{ $dev('github') }}" alt="" width="20" height="20"></a>
                    <a href="{{ $links['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="pra-social-btn" data-ripple="blue"><img src="{{ $dev('linkedin', 'plain') }}" alt="" width="19" height="19"></a>
                    <a href="mailto:{{ $links['email'] ?? '' }}" aria-label="Email" class="pra-social-btn" data-ripple="blue"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a>
                </div>
            </div>

            <div class="pra-hero-visual" data-aos="pra-fade" data-aos-delay="100" data-aos-duration="680">
                <div class="pra-hero-backdrop" aria-hidden="true"></div>
                <div class="pra-hero-frame">
                    @if($heroPhoto)
                        <img src="{{ $heroPhoto }}" alt="Foto Suprapto">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0a6cff,#5f4fee);color:#fff;font-size:108px;font-weight:800;">S</div>
                    @endif
                </div>

                {{-- Widget kaca melayang (terinspirasi referensi, ringan & tidak menutupi foto) --}}
                <div class="pra-float-widget pra-float-top" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                </div>
                <div class="pra-float-widget pra-float-bottom" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======================= FLOATING STATS CARD ======================= --}}
@if(count($stats))
<div class="pra-stats-wrap">
    <div class="pra-container">
        <div class="pra-stats-card" data-aos="pra-fade" data-aos-duration="600">
            @foreach($stats as [$value, $label])
                @php [$tone, $iconPath] = $statIconFor($label, $loop->index); @endphp
                <div class="pra-stat-item">
                    <div class="pra-squircle pra-sq-{{ $tone }}" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">{!! $iconPath !!}</svg>
                    </div>
                    <div>
                        <p class="pra-stat-num" data-target="{{ $value }}">{{ $value }}</p>
                        <p class="pra-stat-label">{{ $label }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ======================= TENTANG SAYA ======================= --}}
<section id="about" class="pra-section pra-section-white">
    <div class="pra-container">
        <div class="pra-head" data-aos="pra-fade" data-aos-duration="580">
            <span class="pra-eyebrow">Profil</span>
            <h2 class="pra-h2">Tentang Saya</h2>
        </div>

        <div class="pra-about-grid {{ $aboutPhoto ? 'has-photo' : '' }}">
            <div data-aos="pra-fade" data-aos-duration="620">
                <p class="pra-about-p">Saya Suprapto, lulusan S1 Teknologi Informasi ITSNU Pekalongan (2022–2026) asal Kabupaten Pekalongan. Saya berfokus pada pengembangan sistem informasi berbasis web, perancangan basis data, dan pengelolaan data yang terstruktur.Melalui pengalaman proyek, magang, pengabdian masyarakat, dan berbagai kegiatan akademik, saya terbiasa menerjemahkan kebutuhan menjadi solusi digital yang fungsional dan mudah digunakan. Beberapa proyek yang saya kembangkan, termasuk sistem tiket wisata dan sistem informasi manajemen Posyandu, telah memperoleh Hak Cipta Program Komputer.</p>
                <p class="pra-about-p">Di luar kegiatan akademik, saya aktif mengembangkan pengalaman melalui program pengabdian kepada masyarakat berbasis hibah, magang, KKN di Desa Winduaji, Kecamatan Paninggaran, kepanitiaan, serta berbagai pelatihan teknis. Pengalaman tersebut memberikan kesempatan bagi saya untuk terlibat langsung dalam pengembangan solusi digital yang digunakan di lapangan, di antaranya sistem tiket wisata dan Sistem Informasi Manajemen Posyandu yang dikembangkan sebagai proyek skripsi. Kedua proyek tersebut telah memperoleh pencatatan Hak Cipta Program Komputer.</p>

                <div class="pra-pill-row">
                    @foreach($aboutHighlights as [$pillLabel, $pillIcon])
                        <span class="pra-focus-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">{!! $pillIcon !!}</svg>
                            {{ $pillLabel }}
                        </span>
                    @endforeach
                </div>

                <ul class="pra-check-list">
                    @foreach($more as $point)
                        <li data-aos="pra-fade" data-aos-delay="{{ $loop->index * 45 }}" data-aos-duration="520">
                            {!! $checkSvg !!}
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($aboutPhoto)
                <div data-aos="pra-fade" data-aos-delay="90" data-aos-duration="650">
                    <div class="pra-about-photo">
                        <img src="{{ $aboutPhoto }}" alt="Suprapto" loading="lazy" decoding="async">
                    </div>
                </div>
            @endif
        </div>

        {{-- Baris bawah: Pendidikan & Skripsi, BNSP, dan BBPVP berjejer sejajar tanpa garis biru atas --}}
        <div class="pra-cred-grid cols-{{ $credCount }}">
            <div data-aos="pra-fade" data-aos-delay="0" data-aos-duration="560" style="height:100%;">
                <article class="pra-card pra-cred-card" data-spotlight>
                    <div class="pra-cred-top">
                        <div class="pra-squircle pra-sq-blue" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div>
                            <span class="pra-cred-tag">Pendidikan</span>
                            <h3 class="pra-cred-title">{{ $edu['degree'] ?? 'S1 Teknologi Informasi' }}</h3>
                            <p class="pra-cred-org">{{ $edu['school'] ?? 'ITSNU Pekalongan' }}</p>
                        </div>
                    </div>

                    <p class="pra-cred-meta">{{ $edu['period'] ?? '2022 – 2026' }} · {{ $edu['gpa'] ?? 'IPK 3,76' }}</p>

                    @if(!empty($thesis['title']))
                        <div class="pra-cred-body">
                            <strong>Skripsi ({{ $thesis['year'] ?? '2026' }})</strong>
                            “{{ $thesis['title'] }}@if(!empty($thesis['case'])) ({{ $thesis['case'] }})@endif”
                        </div>
                    @endif

                    <div class="pra-card-footer">
                        @if(!empty($thesis['live']))
                            <a href="{{ $thesis['live'] }}" target="_blank" rel="noopener noreferrer" class="pra-link">Buka sistem {!! $arrow !!}</a>
                        @endif
                        <a href="{{ route('about') }}" class="pra-link">Selengkapnya</a>
                    </div>
                </article>
            </div>

            @if($bnspCert)
                <div data-aos="pra-fade" data-aos-delay="65" data-aos-duration="560" style="height:100%;">
                    <article class="pra-card pra-cred-card" data-spotlight>
                        <div class="pra-cred-top">
                            <div class="pra-squircle pra-sq-indigo" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/></svg>
                            </div>
                            <div>
                                <span class="pra-cred-tag indigo">Sertifikasi Nasional</span>
                                <h3 class="pra-cred-title">Sertifikat Kompetensi BNSP</h3>
                                <p class="pra-cred-org">Junior Web Programmer · LSP LPK TIKOM</p>
                            </div>
                        </div>

                        <p class="pra-cred-meta">{{ $bnspCert['date'] ?? 'Terbit 18 September 2026' }}</p>

                        <p class="pra-cred-body">
                            {{ $bnspCert['note'] ?? 'Berlaku hingga 18 September 2029 pada kualifikasi Pemrogram Web Muda (TIK).' }}
                        </p>

                        <div class="pra-card-footer">
                            @if($bnspCert['_modal_idx'] !== null)
                                <button type="button" data-index="{{ $bnspCert['_modal_idx'] }}" class="cert-open pra-link" data-ripple="blue">{!! $eye !!} Lihat sertifikat</button>
                            @elseif($driveUrl)
                                <a href="{{ $driveUrl }}" target="_blank" rel="noopener noreferrer" class="pra-link">Lihat di Google Drive {!! $arrow !!}</a>
                            @endif
                        </div>
                    </article>
                </div>
            @endif

            @if($bbpvpCert)
                <div data-aos="pra-fade" data-aos-delay="130" data-aos-duration="560" style="height:100%;">
                    <article class="pra-card pra-cred-card" data-spotlight>
                        <div class="pra-cred-top">
                            <div class="pra-squircle pra-sq-cyan" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/></svg>
                            </div>
                            <div>
                                <span class="pra-cred-tag cyan">Pelatihan Vokasi</span>
                                <h3 class="pra-cred-title">Basic Graphic Design (80 JP)</h3>
                                <p class="pra-cred-org">{{ $bbpvpCert['issuer'] ?? 'BBPVP Semarang (Kemnaker RI)' }}</p>
                            </div>
                        </div>

                        <p class="pra-cred-meta">{{ $bbpvpCert['date'] ?? '8–17 Oktober 2026 · 80 JP' }}</p>

                        <p class="pra-cred-body">
                            {{ $bbpvpCert['note'] ?? 'Lulus 5 unit kompetensi desain grafis, komunikasi visual, dan penyusunan design brief.' }}
                        </p>

                        <div class="pra-card-footer">
                            @if($bbpvpCert['_modal_idx'] !== null)
                                <button type="button" data-index="{{ $bbpvpCert['_modal_idx'] }}" class="cert-open pra-link" data-ripple="blue">{!! $eye !!} Lihat sertifikat</button>
                            @elseif($driveUrl)
                                <a href="{{ $driveUrl }}" target="_blank" rel="noopener noreferrer" class="pra-link">Lihat di Google Drive {!! $arrow !!}</a>
                            @endif
                        </div>
                    </article>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ======================= PERJALANAN KULIAH ======================= --}}
<section id="journey" class="pra-section pra-section-tint">
    <div class="pra-container">
        <div class="pra-head" data-aos="pra-fade" data-aos-duration="580">
            <span class="pra-eyebrow">Selama menjadi mahasiswa</span>
            <h2 class="pra-h2">Perjalanan Kuliah</h2>
            <p class="pra-lead">Magang, program pengabdian, KKN, dan kegiatan kampus yang saya jalani, lengkap dengan peran serta hasilnya.</p>
        </div>

        @if($exps->isNotEmpty())
            <ol class="pra-timeline">
                @foreach($exps as $e)
                    <li class="pra-timeline-item" data-aos="pra-fade" data-aos-delay="{{ $loop->index * 55 }}" data-aos-duration="580">
                        <span class="pra-dot" aria-hidden="true"></span>
                        <article class="pra-card pra-exp-card" data-spotlight>
                            <div class="pra-exp-head">
                                <div>
                                    <h3 style="margin:0;font-size:18px;font-weight:700;color:#0b1b3a;">{{ $e['role'] ?? '' }}</h3>
                                    <p style="margin:4px 0 0;font-size:14.5px;font-weight:600;color:#1677ff;">{{ $e['org'] ?? '' }}</p>
                                </div>
                                <span class="pra-exp-period">{{ $e['period'] ?? '' }}</span>
                            </div>

                            <ul class="pra-exp-points">
                                @foreach($e['points'] ?? [] as $b)
                                    <li><span class="pra-exp-bullet"></span><span>{{ $b }}</span></li>
                                @endforeach
                            </ul>

                            @if(!empty($e['tags']))
                                <div class="pra-tag-list">
                                    @foreach($e['tags'] as $t)<span class="pra-tag">{{ $t }}</span>@endforeach
                                </div>
                            @endif

                            <div class="pra-card-footer" style="margin-top:22px;">
                                @foreach($e['links'] ?? [] as [$label, $url])
                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="pra-link">{{ $label }} {!! $arrow !!}</a>
                                @endforeach
                                <a href="{{ route('about') }}#pengalaman-{{ $loop->iteration }}" class="pra-link">Detail dan dokumentasi</a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ol>
        @endif

        @if($acts->isNotEmpty())
            <h3 class="pra-sub-h3" data-aos="pra-fade" data-aos-duration="560">Organisasi dan kegiatan kampus</h3>
            <div class="pra-grid-2">
                @foreach($acts as [$title, $org, $time, $desc])
                    <div data-aos="pra-fade" data-aos-delay="{{ ($loop->index % 2) * 55 }}" data-aos-duration="560" style="height:100%;">
                        <div class="pra-card" data-spotlight style="height:100%;padding:24px;display:flex;flex-direction:column;">
                            <p style="margin:0;font-size:12.5px;font-weight:700;color:#1677ff;letter-spacing:0.03em;text-transform:uppercase;">{{ $time }}</p>
                            <h4 style="margin:6px 0 0;font-size:15.5px;font-weight:700;color:#0b1b3a;line-height:1.35;">{{ $title }}</h4>
                            <p style="margin:5px 0 0;font-size:13.5px;font-weight:500;color:#64748b;">{{ $org }}</p>
                            <p style="margin:10px 0 0;font-size:13.5px;line-height:1.65;color:#64748b;">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ======================= PRESTASI & PUBLIKASI ======================= --}}
<section id="achievements" class="pra-section pra-section-white">
    <div class="pra-container">
        <div class="pra-head" data-aos="pra-fade" data-aos-duration="580">
            <span class="pra-eyebrow">Pengakuan karya</span>
            <h2 class="pra-h2">Prestasi dan Publikasi</h2>
        </div>

        <div class="pra-grid-3">
            @foreach($ips as [$type, $title, $meta, $note, $url])
                @php $file = str_contains(strtolower($type), 'hak cipta') ? $ipFileFor($title) : null; @endphp
                <div data-aos="pra-fade" data-aos-delay="{{ $loop->index * 55 }}" data-aos-duration="560" style="height:100%;">
                    <article class="pra-card" data-spotlight style="height:100%;padding:26px;display:flex;flex-direction:column;">
                        <span class="pra-tag" style="align-self:flex-start;margin-bottom:14px;">{{ $type }}</span>
                        <h3 style="margin:0 0 10px;font-size:16.5px;font-weight:700;line-height:1.38;color:#0b1b3a;">{{ $title }}</h3>
                        <p style="margin:0 0 6px;font-size:13.5px;font-weight:600;color:#0b1b3a;">{{ $meta }}</p>
                        <p style="margin:0 0 22px;font-size:13.5px;line-height:1.65;color:#64748b;">{{ $note }}</p>
                        @if($file)
                            <div class="pra-card-footer">
                                <a href="{{ $file }}" target="_blank" rel="noopener noreferrer" class="pra-link">{!! $eye !!} Lihat surat pencatatan</a>
                            </div>
                        @elseif($url)
                            <div class="pra-card-footer">
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="pra-link">Buka artikel {!! $arrow !!}</a>
                            </div>
                        @endif
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= KEAHLIAN & PENGETAHUAN ======================= --}}
<section id="skills" class="pra-section pra-section-tint">
    <div class="pra-container">
        <div class="pra-head-row" data-aos="pra-fade" data-aos-duration="580">
            <div style="max-width:600px;">
                <span class="pra-eyebrow">Kompetensi</span>
                <h2 class="pra-h2">Keahlian dan Pengetahuan</h2>
                <p class="pra-lead">Kemampuan teknis, sikap kerja, dan bidang ilmu yang saya bawa dari studi serta pengalaman.</p>
            </div>

            <div style="display:flex;align-items:center;gap:24px;">
                <div class="pra-skills-header-art" aria-hidden="true">
                    <div class="pra-mini-float"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></div>
                    <div class="pra-mini-float"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div>
                    <div class="pra-mini-float"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20V10M18 20V4M6 20v-4"/></svg></div>
                </div>
                <a href="{{ route('skills') }}" class="pra-link pra-link-lg">Lihat bukti penerapan {!! $arrow !!}</a>
            </div>
        </div>

        <h3 class="pra-sub-h3 first" data-aos="pra-fade" data-aos-duration="540">Hard skill</h3>
        <div class="pra-grid-3">
            @foreach($hard as $g)
                <div data-aos="pra-fade" data-aos-delay="{{ ($loop->index % 3) * 50 }}" data-aos-duration="560" style="height:100%;">
                    <div class="pra-card" data-spotlight style="height:100%;padding:26px;">
                        <h4 style="margin:0 0 18px;font-size:15.5px;font-weight:700;color:#0b1b3a;">{{ $g['title'] }}</h4>
                        <div style="display:flex;flex-wrap:wrap;gap:9px;">
                            @foreach($g['items'] ?? [] as $it)
                                <span class="pra-chip" data-ripple="blue">
                                    @if(!empty($it['dev']))
                                        <img src="{{ $dev($it['dev']) }}" alt="" loading="lazy" decoding="async" width="19" height="19" style="object-fit:contain;" onerror="this.style.display='none'">
                                    @elseif(!empty($it['office']))
                                        <svg width="19" height="19" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="5" fill="{{ $it['office'][1] }}"/><text x="12" y="17" text-anchor="middle" font-family="Arial,sans-serif" font-size="14" font-weight="700" fill="#fff">{{ $it['office'][0] }}</text></svg>
                                    @endif
                                    {{ $it['name'] }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <h3 class="pra-sub-h3" data-aos="pra-fade" data-aos-duration="540">Soft skill</h3>
        <div class="pra-grid-3">
            @foreach($soft as [$name, $proof])
                <div data-aos="pra-fade" data-aos-delay="{{ ($loop->index % 3) * 45 }}" data-aos-duration="540" style="height:100%;">
                    <div class="pra-card" data-spotlight style="height:100%;padding:24px;">
                        <h4 style="margin:0;display:flex;align-items:flex-start;gap:10px;font-size:15px;font-weight:700;color:#0b1b3a;line-height:1.35;">{!! $checkSvg !!}<span>{{ $name }}</span></h4>
                        <p style="margin:10px 0 0 26px;font-size:13.5px;line-height:1.65;color:#64748b;">{{ $proof }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <h3 class="pra-sub-h3" data-aos="pra-fade" data-aos-duration="540">Bidang pengetahuan</h3>
        <div style="display:flex;flex-wrap:wrap;gap:10px;" data-aos="pra-fade" data-aos-delay="40" data-aos-duration="540">
            @foreach($knowledge as $k)
                <span class="pra-chip pra-chip-plain" data-ripple="blue">{{ $k }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= PROYEK ======================= --}}
<section id="projects" class="pra-section pra-section-white">
    <div class="pra-container">
        <div class="pra-head-row" data-aos="pra-fade" data-aos-duration="580">
            <div style="max-width:600px;">
                <span class="pra-eyebrow">Portofolio</span>
                <h2 class="pra-h2">Proyek yang Telah Dikerjakan</h2>
            </div>
            <a href="{{ route('projects') }}" class="pra-link pra-link-lg">Lihat semua proyek {!! $arrow !!}</a>
        </div>

        <div class="pra-grid-2" style="gap:28px;">
            @foreach($projects as $p)
                <div data-aos="pra-fade" data-aos-delay="{{ ($loop->index % 2) * 60 }}" data-aos-duration="580" style="height:100%;">
                    <article class="pra-card pra-project-card" data-spotlight>
                        <div class="pra-project-thumb">
                            <img src="{{ asset($p['cover']) }}" alt="{{ $p['title'] }}" loading="lazy" decoding="async">
                        </div>
                        <div class="pra-project-body">
                            <span class="pra-tag" style="align-self:flex-start;margin-bottom:14px;">{{ $p['category'] }}</span>
                            <h3 style="margin:0 0 10px;font-size:19.5px;font-weight:700;line-height:1.32;color:#0b1b3a;">{{ $p['title'] }}</h3>
                            <p style="margin:0 0 22px;font-size:14.5px;line-height:1.7;color:#64748b;">{{ $p['summary'] }}</p>
                            <div class="pra-card-footer" style="justify-content:space-between;">
                                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:14px 18px;">
                                    <a href="{{ route('projects.show', $p['slug']) }}" style="font-size:14px;font-weight:700;color:#0b1b3a;text-decoration:none;">Detail dan dokumentasi</a>
                                    @if(!empty($p['live']))
                                        <a href="{{ $p['live'] }}" target="_blank" rel="noopener noreferrer" class="pra-link">Buka website</a>
                                    @endif
                                </div>
                                <a href="{{ route('projects.show', $p['slug']) }}" aria-label="Buka {{ $p['title'] }}" class="pra-arrow-circle" data-ripple>
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= SERTIFIKASI & PELATIHAN ======================= --}}
<section id="certificates" class="pra-section pra-section-tint">
    <div class="pra-container">
        <div class="pra-head" data-aos="pra-fade" data-aos-duration="580">
            <span class="pra-eyebrow">Validasi kompetensi</span>
            <h2 class="pra-h2">Sertifikasi dan Pelatihan</h2>
            <p class="pra-lead">Klik sertifikat untuk melihat tampilan penuh beserta keterangannya.
                @if($driveUrl)<a href="{{ $driveUrl }}" target="_blank" rel="noopener noreferrer" class="pra-link" style="font-size:15.5px;">Seluruh arsip ada di Google Drive.</a>@endif
            </p>
        </div>

        <div class="pra-grid-3">
            @foreach($certsPrepared as $c)
                <div data-aos="pra-cert-fade" data-aos-delay="{{ ($loop->index % 3) * 40 }}" data-aos-duration="500" style="height:100%;">
                    <article class="pra-card pra-cert-card" data-spotlight>
                        @if($c['_has_img'])
                            <button type="button" data-index="{{ $c['_modal_idx'] }}" aria-label="Lihat sertifikat {{ $c['title'] }}" class="cert-open pra-cert-btn-img">
                                <img src="{{ asset($c['image']) }}" alt="Sertifikat {{ $c['title'] }}" loading="lazy" decoding="async" class="pra-cert-thumb">
                            </button>
                        @else
                            <div style="aspect-ratio:4/3;display:flex;flex-direction:column;align-items:center;justify-content:center;background:linear-gradient(135deg,#eaf3ff,#dde6ff);border-bottom:1px solid #ecf2fa;padding:24px;text-align:center;">
                                <div class="pra-squircle pra-sq-blue" style="margin-bottom:10px;">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                </div>
                                <p style="margin:0;font-size:12.5px;font-weight:600;color:#1677ff;">Tersedia di Google Drive</p>
                            </div>
                        @endif
                        <div class="pra-cert-body">
                            <h3 style="margin:0 0 8px;font-size:15.5px;font-weight:700;line-height:1.36;color:#0b1b3a;">{{ $c['title'] }}</h3>
                            <p style="margin:0;font-size:13px;font-weight:500;color:#64748b;">{{ $c['issuer'] }}</p>
                            <p style="margin:4px 0 18px;font-size:13px;color:#64748b;">{{ $c['date'] }}</p>
                            <div class="pra-card-footer">
                                @if($c['_modal_idx'] !== null)
                                    <button type="button" data-index="{{ $c['_modal_idx'] }}" class="cert-open pra-link" data-ripple="blue">{!! $eye !!} Lihat sertifikat</button>
                                @elseif($driveUrl)
                                    <a href="{{ $driveUrl }}" target="_blank" rel="noopener noreferrer" class="pra-link">Buka di Drive {!! $arrow !!}</a>
                                @endif
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= CTA KONTAK ======================= --}}
<section id="contact-cta" class="pra-section pra-section-white">
    <div class="pra-container" data-aos="pra-fade" data-aos-duration="620">
        <div class="pra-cta-box">
            <div class="pra-cta-glow-1" aria-hidden="true"></div>
            <div class="pra-cta-glow-2" aria-hidden="true"></div>

            <div class="pra-cta-left">
                <div class="pra-plane-box" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </div>
                <div>
                    <span style="display:block;margin-bottom:8px;font-size:12.5px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:rgba(255,255,255,0.82);">Kontak</span>
                    <h2 style="margin:0 0 10px;font-size:clamp(26px,3.2vw,36px);font-weight:800;line-height:1.15;color:#ffffff;">Ingin tahu lebih jauh?</h2>
                    <p style="margin:0;font-size:15.5px;line-height:1.7;color:rgba(255,255,255,0.92);">Dokumentasi lengkap tersedia di halaman profil dan proyek. Untuk pertanyaan atau diskusi, hubungi saya lewat WhatsApp atau email.</p>
                </div>
            </div>

            <div style="position:relative;z-index:2;display:flex;flex-direction:column;align-items:center;gap:12px;">
                <a href="{{ route('contact') }}" class="pra-btn pra-btn-white" data-ripple="blue">
                    <span>Hubungi saya</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                </a>
                @if(!empty($links['whatsapp']))
                    <a href="{{ $links['whatsapp'] }}" target="_blank" rel="noopener noreferrer" style="font-size:13.5px;font-weight:600;color:rgba(255,255,255,0.92);text-underline-offset:4px;">Chat via WhatsApp</a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Tombol kembali ke atas + cincin progres scroll --}}
<button id="praBackTop" type="button" aria-label="Kembali ke atas">
    <svg class="pra-ring-svg" width="46" height="46" viewBox="0 0 46 46" aria-hidden="true">
        <circle cx="23" cy="23" r="20" fill="none" stroke="#dce7f5" stroke-width="2.4"></circle>
        <circle id="praRing" cx="23" cy="23" r="20" fill="none" stroke="#1677ff" stroke-width="2.4" stroke-linecap="round" stroke-dasharray="125.66" stroke-dashoffset="125.66"></circle>
    </svg>
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="position:relative;"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
</button>

{{-- ======================= MODAL SERTIFIKAT (PROPORSIONAL + SLIDE SAMPING MULUS) ======================= --}}
<dialog id="certModal" aria-labelledby="certTitle">
    <div class="pra-modal-grid">
        <div id="certStage" class="pra-modal-stage">
            <button type="button" id="certPrev" aria-label="Sebelumnya" class="pra-nav-circle pra-nav-prev">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>

            <div class="pra-slide-viewport">
                <img id="certImgA" class="pra-slide-img" alt="" style="opacity:1;transform:translate3d(0,0,0);">
                <img id="certImgB" class="pra-slide-img" alt="" style="opacity:0;transform:translate3d(105%,0,0);">
            </div>

            <button type="button" id="certNext" aria-label="Berikutnya" class="pra-nav-circle pra-nav-next">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>

        <div class="pra-modal-side">
            <div class="pra-modal-top">
                <span id="certCount" class="pra-modal-count"></span>
                <button type="button" id="certClose" aria-label="Tutup" class="pra-modal-close">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
            </div>

            <div id="certMetaWrap">
                <h3 id="certTitle" style="margin:0;font-size:18.5px;font-weight:700;line-height:1.35;color:#0b1b3a;"></h3>
                <p id="certIssuer" style="margin:8px 0 0;font-size:14px;font-weight:600;color:#1677ff;"></p>
                <p id="certDate" style="margin:4px 0 0;font-size:13px;color:#64748b;"></p>
                <p id="certNote" style="display:none;margin:16px 0 0;padding:12px 14px;border-radius:12px;border:1px solid #dce7f5;background:#f4f9ff;font-size:12.5px;line-height:1.6;color:#0b1b3a;"></p>
                <p id="certDesc" style="display:none;margin:16px 0 0;white-space:pre-line;font-size:13.5px;line-height:1.7;color:#64748b;"></p>
                <a id="certLink" href="#" target="_blank" rel="noopener noreferrer" class="pra-link" style="display:none;margin-top:20px;">Verifikasi sertifikat {!! $arrow !!}</a>
            </div>
        </div>
    </div>
</dialog>

{{-- ======================= SCRIPT MODAL SLIDE HORIZONTAL ======================= --}}
<script>
(() => {
    const data  = @json($certData);
    const modal = document.getElementById('certModal');
    if (!modal || !data.length) return;
    const $ = (id) => document.getElementById(id);

    const slots = [$('certImgA'), $('certImgB')];
    const meta  = $('certMetaWrap');
    const stage = $('certStage');
    let activeSlot = 0;
    let idx = 0;
    let isSliding = false;

    const setText = (id, val) => {
        const el = $(id);
        el.textContent = val || '';
        el.style.display = val ? 'block' : 'none';
    };

    const fillMeta = (c) => {
        $('certTitle').textContent  = c.title;
        $('certIssuer').textContent = c.issuer;
        $('certDate').textContent   = c.date;
        $('certCount').textContent  = (idx + 1) + ' / ' + data.length;
        setText('certNote', c.note);
        setText('certDesc', c.desc);
        const link = $('certLink');
        link.style.display = c.url ? 'inline-flex' : 'none';
        if (c.url) link.href = c.url;
    };

    const open = (i) => {
        idx = i;
        const c = data[idx];
        const cur = slots[activeSlot];
        const other = slots[1 - activeSlot];
        cur.style.transition = 'none';
        other.style.transition = 'none';
        cur.src = c.src;
        cur.alt = 'Sertifikat ' + c.title;
        cur.style.opacity = '1';
        cur.style.transform = 'translate3d(0,0,0)';
        other.style.opacity = '0';
        other.style.transform = 'translate3d(105%,0,0)';
        meta.style.opacity = '1';
        meta.style.transform = 'translate3d(0,0,0)';
        fillMeta(c);
        isSliding = false;
        modal.showModal();
        document.documentElement.style.overflow = 'hidden';
    };

    const slide = (dir) => {
        if (isSliding || data.length < 2) return;
        isSliding = true;

        const nextIdx = (idx + dir + data.length) % data.length;
        const c = data[nextIdx];
        const outEl = slots[activeSlot];
        const inEl  = slots[1 - activeSlot];

        const preload = new Image();
        preload.src = c.src;

        const run = () => {
            idx = nextIdx;
            inEl.style.transition = 'none';
            inEl.src = c.src;
            inEl.alt = 'Sertifikat ' + c.title;
            inEl.style.opacity = '1';
            inEl.style.transform = dir > 0 ? 'translate3d(105%, 0, 0)' : 'translate3d(-105%, 0, 0)';

            meta.style.opacity = '0';
            meta.style.transform = dir > 0 ? 'translate3d(10px, 0, 0)' : 'translate3d(-10px, 0, 0)';

            void inEl.offsetWidth;

            const ease = 'transform 0.36s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.32s ease';
            outEl.style.transition = ease;
            inEl.style.transition  = ease;

            outEl.style.transform = dir > 0 ? 'translate3d(-105%, 0, 0)' : 'translate3d(105%, 0, 0)';
            outEl.style.opacity   = '0';
            inEl.style.transform  = 'translate3d(0, 0, 0)';
            inEl.style.opacity    = '1';

            setTimeout(() => {
                fillMeta(c);
                meta.style.opacity = '1';
                meta.style.transform = 'translate3d(0, 0, 0)';
            }, 120);

            setTimeout(() => {
                activeSlot = 1 - activeSlot;
                isSliding = false;
            }, 380);
        };

        if (preload.complete) run();
        else {
            preload.onload = run;
            preload.onerror = run;
        }
    };

    document.querySelectorAll('.cert-open').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = Number(btn.dataset.index);
            if (!Number.isNaN(target) && data[target]) open(target);
        });
    });

    $('certClose').addEventListener('click', () => modal.close());
    $('certPrev').addEventListener('click', () => slide(-1));
    $('certNext').addEventListener('click', () => slide(1));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
    modal.addEventListener('close', () => { document.documentElement.style.overflow = ''; });
    modal.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') slide(-1);
        if (e.key === 'ArrowRight') slide(1);
    });

    // Dukungan swipe kiri / kanan di layar sentuh
    let startX = 0;
    stage.addEventListener('touchstart', (e) => { startX = e.changedTouches[0].clientX; }, { passive: true });
    stage.addEventListener('touchend', (e) => {
        const diff = e.changedTouches[0].clientX - startX;
        if (Math.abs(diff) > 42) slide(diff < 0 ? 1 : -1);
    }, { passive: true });
})();
</script>

{{-- ======================= SCRIPT AOS, INTERAKSI, RIPPLE, SPOTLIGHT & COUNT-UP ======================= --}}
<script>
(() => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. AOS fade-in / fade-out mulus + refresh saat lazy image selesai dimuat
    let aosTimer = null;
    const refreshAOS = () => {
        clearTimeout(aosTimer);
        aosTimer = setTimeout(() => { if (window.AOS) window.AOS.refresh(); }, 100);
    };
    const initAOS = () => {
        if (window.AOS && !prefersReduced) {
            window.AOS.init({
                once: false,
                mirror: true,
                duration: 560,
                easing: 'ease-out-cubic',
                offset: 46,
                throttleDelay: 50,
                debounceDelay: 40,
            });
            window.AOS.refreshHard();
        }
    };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initAOS);
    else initAOS();
    window.addEventListener('load', () => { initAOS(); refreshAOS(); });
    window.addEventListener('resize', refreshAOS);
    document.querySelectorAll('.pra-cert-thumb').forEach((img) => {
        if (!img.complete) img.addEventListener('load', refreshAOS, { once: true });
    });
    setTimeout(() => {
        if (!window.AOS) document.querySelectorAll('[data-aos]').forEach((el) => el.classList.add('aos-animate'));
    }, 2000);

    // 2. Smooth scroll anchor internal (#journey, dsb.)
    document.querySelectorAll('a[href^="#"]').forEach((a) => {
        a.addEventListener('click', (e) => {
            const id = a.getAttribute('href');
            if (!id || id === '#') return;
            const target = document.querySelector(id);
            if (!target) return;
            e.preventDefault();
            const top = Math.max(0, target.getBoundingClientRect().top + window.scrollY - 82);
            window.scrollTo({ top, behavior: prefersReduced ? 'auto' : 'smooth' });
            history.replaceState(null, '', id);
        });
    });

    // 3. Klik Ripple interaktif pada tombol & chip
    if (!prefersReduced) {
        document.querySelectorAll('[data-ripple]').forEach((el) => {
            el.addEventListener('click', (e) => {
                const rect = el.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const circle = document.createElement('span');
                circle.className = 'pra-ripple' + (el.dataset.ripple === 'blue' ? ' pra-ripple-blue' : '');
                circle.style.width = circle.style.height = size + 'px';
                circle.style.left = (e.clientX - rect.left - size / 2) + 'px';
                circle.style.top  = (e.clientY - rect.top  - size / 2) + 'px';
                el.appendChild(circle);
                setTimeout(() => circle.remove(), 600);
            });
        });
    }

    // 4. Spotlight glow mengikuti kursor di atas kartu (khusus perangkat pointer halus)
    if (!prefersReduced && window.matchMedia('(hover: hover)').matches) {
        document.querySelectorAll('[data-spotlight]').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
                card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
            }, { passive: true });
        });
    }

    // 5. Scroll parallax halus di hero + cincin tombol Back to Top
    const backBtn = document.getElementById('praBackTop');
    const ring = document.getElementById('praRing');
    const parallaxEls = document.querySelectorAll('[data-parallax]');
    const ringLen = 125.66;
    let ticking = false;

    const onScrollFrame = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const pct = Math.min(1, Math.max(0, scrollTop / maxScroll));

        if (ring) ring.style.strokeDashoffset = (ringLen * (1 - pct)).toFixed(2);
        if (backBtn) backBtn.classList.toggle('is-visible', scrollTop > 420);

        if (!prefersReduced && scrollTop < 900) {
            parallaxEls.forEach((el) => {
                const speed = parseFloat(el.dataset.parallax || '0');
                el.style.transform = `translate3d(0, ${(scrollTop * speed).toFixed(1)}px, 0)`;
            });
        }
        ticking = false;
    };
    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(onScrollFrame);
        }
    }, { passive: true });
    onScrollFrame();

    if (backBtn) {
        backBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }

    // 6. Animasi count-up angka statistik (format desimal koma Indonesia)
    const statEls = document.querySelectorAll('.pra-stat-num');
    if (statEls.length && 'IntersectionObserver' in window && !prefersReduced) {
        const animateValue = (el) => {
            const raw = (el.dataset.target || '').trim();
            const match = raw.match(/^([^0-9]*)([0-9]+(?:[.,][0-9]+)?)(.*)$/);
            if (!match) return;
            const [, prefix, numStr, suffix] = match;
            const useComma = numStr.includes(',');
            const normalized = numStr.replace(',', '.');
            const target = parseFloat(normalized);
            const decimals = normalized.includes('.') ? normalized.split('.')[1].length : 0;
            const duration = 820;
            const start = performance.now();

            if (el._raf) cancelAnimationFrame(el._raf);
            const step = (now) => {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = (target * eased).toFixed(decimals);
                el.textContent = prefix + (useComma ? current.replace('.', ',') : current) + suffix;
                if (progress < 1) el._raf = requestAnimationFrame(step);
                else el.textContent = raw;
            };
            el._raf = requestAnimationFrame(step);
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) animateValue(entry.target);
                else if (entry.target._raf) cancelAnimationFrame(entry.target._raf);
            });
        }, { threshold: 0.45 });
        statEls.forEach((el) => observer.observe(el));
    }
})();
</script>
@endsection
