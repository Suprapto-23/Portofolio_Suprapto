{{-- resources/views/pages/home.blade.php --}}
@extends('layouts.app')

@section('content')
@php
    $P = config('portfolio');
    $S = config('portfolio_site');

    $stats    = $P['stats'] ?? [];
    $edu      = $P['education'] ?? [];
    $exps     = collect($P['experiences'] ?? []);
    $acts     = collect($P['activities'] ?? []);
    $ips      = collect($P['ip'] ?? []);
    $certs    = collect($P['certificates'] ?? [])->values();
    $projects = collect($P['projects'] ?? [])->take(3);
    $hard     = collect($S['skills'] ?? [])->reject(fn ($g) => str_contains($g['title'] ?? '', 'Kolaborasi'));
    $thesis   = $S['thesis'] ?? [];
    $links    = $S['links'] ?? [];
    $cvFile   = $S['cv']['file'] ?? null;
    $cvUrl    = ($cvFile && file_exists(public_path($cvFile))) ? asset($cvFile) : null;
    $heroPhoto  = \App\Support\Img::url('profile');
    $aboutPhoto = \App\Support\Img::url('about_photo');
    $bnspIndex  = $certs->search(fn ($c) => str_contains(strtolower($c['title'] ?? ''), 'junior web programmer'));

    $dev = fn ($s, $v = 'original') => "https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/icons/{$s}/{$s}-{$v}.svg";

    // Surat pencatatan Hak Cipta (taruh di public/documents/hak-cipta/), dicocokkan lewat kata kunci judul
    $ipFiles = ['posyandu' => 'documents/hak-cipta/hak-cipta-posyandu.pdf', 'tiket' => 'documents/hak-cipta/hak-cipta-tiket-lolong.pdf'];
    $ipFileFor = function (string $title) use ($ipFiles) {
        foreach ($ipFiles as $kw => $path) {
            if (str_contains(strtolower($title), $kw) && file_exists(public_path($path))) { return asset($path); }
        }
        return null;
    };

    // Kelas gaya yang dipakai berulang (palet sama seperti sebelumnya)
    $eyebrow = 'mb-2 block text-[13px] font-semibold text-[#1677FF]';
    $h2      = 'text-[32px] font-bold leading-tight text-[#0B1B3A] md:text-[38px]';
    $link    = 'inline-flex items-center gap-1.5 text-[13.5px] font-semibold text-[#1677FF] hover:text-[#0A6CFF]';
    $arrow   = '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M8 7h9v9"/></svg>';
    $eye     = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    $check   = '<svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1677FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>';

    // Soft skill dan pengetahuan disusun dari CV
    $soft = [
        ['Teliti dan akurat', 'Black Box Testing dengan seluruh skenario valid; terbiasa memeriksa kesesuaian data sebelum diserahkan.'],
        ['Analitis dan pemecah masalah', 'Menganalisis kebutuhan mitra terlebih dulu, baru merancang basis data dan alur kerja.'],
        ['Komunikasi dan koordinasi', 'Humas KKN: penghubung tim, perangkat desa, dan warga; berkoordinasi dengan mitra proyek.'],
        ['Mandiri dan kerja tim', 'Skripsi dikerjakan mandiri, sistem tiket dibangun bersama tim dua orang.'],
        ['Inisiatif dan tanggung jawab', 'Menyelesaikan sistem sampai dipakai transaksi nyata, lengkap dengan pelatihan pengguna.'],
        ['Cepat belajar dan adaptif', 'Mempelajari Laravel, sistem pakar, dan integrasi WhatsApp Blast API di proyek yang berbeda.'],
    ];
    $knowledge = [
        'Sistem informasi', 'Analisis dan perancangan sistem', 'Perancangan basis data', 'Rekayasa aplikasi web',
        'Pengujian perangkat lunak', 'Sistem pakar', 'Keamanan siber (dasar)', 'AI dan machine learning (dasar)',
        'UI/UX dan desain grafis (dasar)', 'Kewirausahaan teknologi',
    ];
    $more = [
        'Program PKM berhibah DPPM Kemdiktisaintek 2025 meraih nilai A dan lolos monitoring-evaluasi di lokasi mitra.',
        'Pelatihan pengguna untuk 20 anggota mitra: seluruh peserta menilai kegiatan sesuai kebutuhan.',
        'Sertifikat kompetensi BNSP Junior Web Programmer, berlaku hingga 18 September 2029.',
        'Skripsi lulus dengan Black Box Testing valid dan UAT 84,28% (“Sangat Layak”).',
    ];

    $certData = $certs->map(fn ($c) => [
        'src' => asset($c['image']), 'title' => $c['title'], 'issuer' => $c['issuer'], 'date' => $c['date'],
        'note' => $c['note'] ?? '', 'desc' => $c['desc'] ?? '', 'url' => $c['url'] ?? '',
    ])->values();
@endphp

<style>
    html { scroll-behavior: smooth; scrollbar-gutter: stable; }
    section[id] { scroll-margin-top: 90px; }
    .pra-grad-text { background: linear-gradient(90deg, #0A6CFF 0%, #25AEFF 100%); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .pra-blob { position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none; }
    @keyframes praPop { from { opacity: 0; transform: translateY(14px) scale(.98); } to { opacity: 1; transform: none; } }
    #certModal[open] { animation: praPop .28s ease-out; }
    #certModal::backdrop { background: rgba(11, 27, 58, .62); backdrop-filter: blur(3px); }
    @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } #certModal[open] { animation: none; } }
</style>

{{-- ======================= PERKENALAN ======================= --}}
<section id="home" class="relative overflow-hidden bg-white pb-16 pt-12 lg:pb-24 lg:pt-16">
    <div class="pra-blob right-[-10%] top-[-10%] h-[440px] w-[440px] bg-[#1677FF]/10"></div>
    <div class="relative z-10 mx-auto max-w-[1180px] px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:items-stretch lg:gap-14">

            <div class="text-center lg:col-span-7 lg:flex lg:flex-col lg:items-start lg:justify-center lg:text-left" data-aos="fade-right">
                <div class="mb-6 inline-flex items-center gap-2.5 rounded-full border border-[#DCE7F5] bg-[#F4F9FF] px-4 py-2 text-[#1677FF]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    <span class="text-[13px] font-semibold">Lulusan S1 Teknologi Informasi 2026</span>
                </div>

                <h1 class="text-[36px] font-extrabold leading-[1.1] tracking-tight text-[#0B1B3A] md:text-[44px] lg:text-[50px]">
                    Suprapto, S.Kom.
                    <span class="pra-grad-text mt-1 block text-[26px] md:text-[32px] lg:text-[36px]">Sistem Informasi dan Data</span>
                </h1>
                <p class="mt-4 text-[17px] font-semibold text-[#0B1B3A]">ITSNU Pekalongan, IPK 3,76</p>

                <p class="mx-auto mt-4 max-w-[580px] text-[16px] leading-[1.8] text-[#64748B] lg:mx-0">
                    Selama kuliah saya belajar merancang sistem, mengelola data, dan menguji hasilnya, lalu menerapkannya pada kerja nyata: program pengabdian berhibah, magang, KKN, dan skripsi. Hasilnya dua Hak Cipta, satu publikasi jurnal, dan sertifikat kompetensi BNSP.
                </p>

                <div class="mt-8 flex flex-col items-center gap-4 sm:flex-row lg:justify-start">
                    <a href="#journey" class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-full bg-gradient-to-r from-[#0A72FF] to-[#5F4FEE] px-8 text-[15px] font-semibold text-white shadow-[0_8px_20px_-6px_rgba(40,90,245,0.5)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_12px_24px_-6px_rgba(40,90,245,0.7)] sm:w-auto">
                        Lihat perjalanan kuliah
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m6 13 6 6 6-6"/></svg>
                    </a>
                    @if($cvUrl)
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-[52px] w-full items-center justify-center rounded-full border-[1.5px] border-[#D1E3FF] bg-white px-8 text-[15px] font-semibold text-[#1677FF] transition-all duration-300 hover:-translate-y-1 hover:border-[#1677FF] hover:bg-[#F4F9FF] sm:w-auto">{{ $S['cv']['label'] ?? 'Unduh CV' }}</a>
                    @else
                        <a href="{{ route('contact') }}" class="inline-flex h-[52px] w-full items-center justify-center rounded-full border-[1.5px] border-[#D1E3FF] bg-white px-8 text-[15px] font-semibold text-[#1677FF] transition-all duration-300 hover:-translate-y-1 hover:border-[#1677FF] hover:bg-[#F4F9FF] sm:w-auto">Hubungi saya</a>
                    @endif
                </div>

                <div class="mt-7 flex items-center justify-center gap-3 lg:justify-start">
                    <a href="{{ $links['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="flex h-10 w-10 items-center justify-center rounded-full border border-[#DCE7F5] bg-white transition hover:-translate-y-0.5 hover:border-[#1677FF]"><img src="{{ $dev('github') }}" alt="" class="h-5 w-5"></a>
                    <a href="{{ $links['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full border border-[#DCE7F5] bg-white transition hover:-translate-y-0.5 hover:border-[#1677FF]"><img src="{{ $dev('linkedin', 'plain') }}" alt="" class="h-5 w-5"></a>
                    <a href="mailto:{{ $links['email'] ?? '' }}" aria-label="Email" class="flex h-10 w-10 items-center justify-center rounded-full border border-[#DCE7F5] bg-white text-[#1677FF] transition hover:-translate-y-0.5 hover:border-[#1677FF]"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a>
                </div>
            </div>

            <div class="lg:col-span-5" data-aos="fade-left" data-aos-delay="100">
                <div class="relative mx-auto aspect-[4/5] w-full max-w-[380px] overflow-hidden rounded-[28px] border border-[#DCE7F5] bg-gradient-to-br from-[#EAF3FF] to-[#DDE6FF] shadow-[0_24px_50px_-24px_rgba(22,119,255,0.35)] lg:mx-0 lg:aspect-auto lg:h-full lg:min-h-[420px] lg:max-w-none">
                    @if($heroPhoto)
                        <img src="{{ $heroPhoto }}" alt="Foto Suprapto" class="absolute inset-0 h-full w-full object-cover object-top">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-[#0A6CFF] to-[#5F4FEE]"><span class="text-[110px] font-extrabold text-white/90">S</span></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======================= ANGKA RINGKAS ======================= --}}
@if(count($stats))
<section class="border-y border-[#DCE7F5]/70 bg-[#FAFCFF] py-10">
    <div class="mx-auto grid max-w-[1180px] grid-cols-2 gap-8 px-6 text-center md:grid-cols-4">
        @foreach($stats as [$value, $label])
            <div>
                <p class="text-[30px] font-extrabold text-[#0B1B3A]">{{ $value }}</p>
                <p class="mx-auto mt-1 max-w-[190px] text-[13px] font-medium leading-snug text-[#64748B]">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

{{-- ======================= TENTANG SAYA ======================= --}}
<section id="about" class="bg-white py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 max-w-2xl">
            <span class="{{ $eyebrow }}">Profil</span>
            <h2 class="{{ $h2 }}">Tentang Saya</h2>
        </div>

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <p class="mb-5 text-[15.5px] leading-[1.85] text-[#64748B]">Saya Suprapto, lulusan S1 Teknologi Informasi ITSNU Pekalongan (2022–2026) dari Kabupaten Pekalongan. Fokus studi saya ada pada sistem informasi, analisis dan perancangan sistem, serta basis data. Saya teliti terhadap data, terbiasa bekerja sesuai prosedur, dan nyaman berkoordinasi dengan banyak pihak.</p>
                <p class="mb-7 text-[15.5px] leading-[1.85] text-[#64748B]">Waktu kuliah tidak saya habiskan di kelas saja. Saya ikut program pengabdian masyarakat berhibah, magang, KKN, kepanitiaan, dan berbagai pelatihan. Hasilnya dipakai orang: sistem tiket wisata yang melayani transaksi nyata dan sistem Posyandu hasil skripsi, keduanya kini tercatat sebagai Hak Cipta Program Komputer.</p>

                <ul class="space-y-3.5 text-[14.5px] leading-relaxed text-[#0B1B3A]">
                    @foreach($more as $point)
                        <li class="flex items-start gap-3">{!! $check !!}<span>{{ $point }}</span></li>
                    @endforeach
                </ul>
            </div>

            <div class="space-y-5 lg:col-span-5">
                @if($aboutPhoto)
                    <img src="{{ $aboutPhoto }}" alt="Suprapto" loading="lazy" class="aspect-[4/3] w-full rounded-[22px] border border-[#DCE7F5] object-cover object-top shadow-sm">
                @endif

                <div class="rounded-[22px] border border-[#DCE7F5] bg-[#FAFCFF] p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF6FF] text-[#1677FF]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[16px] font-bold text-[#0B1B3A]">{{ $edu['degree'] ?? 'S1 Teknologi Informasi' }}</h3>
                            <p class="text-[14px] text-[#64748B]">{{ $edu['school'] ?? '' }}</p>
                            <p class="mt-1 text-[13.5px] font-medium text-[#0B1B3A]">{{ $edu['period'] ?? '' }} · {{ $edu['gpa'] ?? '' }}</p>
                        </div>
                    </div>
                    @if(!empty($thesis['title']))
                        <dl class="mt-5 space-y-4 border-t border-[#DCE7F5] pt-5 text-[13.5px] leading-relaxed">
                            <div>
                                <dt class="font-semibold text-[#0B1B3A]">Skripsi</dt>
                                <dd class="text-[#64748B]">“{{ $thesis['title'] }} ({{ $thesis['case'] ?? '' }})”, {{ $thesis['year'] ?? '' }}.</dd>
                            </div>
                        </dl>
                        <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2">
                            @if(!empty($thesis['live']))<a href="{{ $thesis['live'] }}" target="_blank" rel="noopener noreferrer" class="{{ $link }}">Buka sistem {!! $arrow !!}</a>@endif
                            <a href="{{ route('about') }}" class="{{ $link }}">Selengkapnya</a>
                        </div>
                    @endif
                </div>

                @if($bnspIndex !== false)
                    <div class="flex items-start gap-4 rounded-[22px] border border-[#DCE7F5] bg-white p-6">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EEF0FF] text-[#5F4FEE]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/></svg>
                        </div>
                        <div>
                            <h3 class="text-[16px] font-bold text-[#0B1B3A]">Sertifikat Kompetensi BNSP</h3>
                            <p class="text-[14px] text-[#64748B]">Junior Web Programmer, LSP TIKOM</p>
                            <p class="mt-1 text-[13.5px] font-medium text-[#0B1B3A]">Terbit 18 September 2026, berlaku hingga 18 September 2029</p>
                            <button type="button" data-index="{{ $bnspIndex }}" class="cert-open mt-3 {{ $link }} font-bold">{!! $eye !!} Lihat sertifikat</button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ======================= PERJALANAN KULIAH ======================= --}}
<section id="journey" class="border-y border-[#DCE7F5]/60 bg-[#FAFCFF] py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 max-w-2xl">
            <span class="{{ $eyebrow }}">Selama menjadi mahasiswa</span>
            <h2 class="mb-4 {{ $h2 }}">Perjalanan Kuliah</h2>
            <p class="text-[16px] leading-relaxed text-[#64748B]">Magang, program pengabdian, KKN, dan kegiatan kampus yang saya jalani, beserta peran dan hasilnya.</p>
        </div>

        @if($exps->isNotEmpty())
            <ol class="relative space-y-8 border-l-2 border-[#DCE7F5] pl-8">
                @foreach($exps as $e)
                    <li class="relative">
                        <span class="absolute -left-[43px] top-7 h-5 w-5 rounded-full border-4 border-[#FAFCFF] bg-[#1677FF] shadow"></span>
                        <article class="rounded-[22px] border border-[#DCE7F5] bg-white p-7 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-[18px] font-bold text-[#0B1B3A]">{{ $e['role'] }}</h3>
                                    <p class="mt-0.5 text-[14.5px] font-semibold text-[#1677FF]">{{ $e['org'] }}</p>
                                </div>
                                <span class="rounded-full border border-[#DCE7F5] bg-[#F4F9FF] px-4 py-1.5 text-[13px] font-semibold text-[#0B1B3A]">{{ $e['period'] }}</span>
                            </div>
                            <ul class="mt-5 space-y-2.5 text-[14.5px] leading-relaxed text-[#475569]">
                                @foreach($e['points'] ?? [] as $b)
                                    <li class="flex items-start gap-3"><span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#1677FF]"></span><span>{{ $b }}</span></li>
                                @endforeach
                            </ul>
                            @if(!empty($e['tags']))
                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach($e['tags'] as $t)<span class="rounded-md bg-[#EAF6FF] px-3 py-1 text-[12px] font-semibold text-[#1677FF]">{{ $t }}</span>@endforeach
                                </div>
                            @endif
                            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-[#EEF3FA] pt-4">
                                @foreach($e['links'] ?? [] as [$label, $url])
                                    <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="{{ $link }}">{{ $label }} {!! $arrow !!}</a>
                                @endforeach
                                <a href="{{ route('about') }}#pengalaman-{{ $loop->iteration }}" class="{{ $link }}">Detail dan dokumentasi</a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ol>
        @endif

        @if($acts->isNotEmpty())
            <h3 class="mb-5 mt-14 text-[18px] font-bold text-[#0B1B3A]">Organisasi dan kegiatan kampus</h3>
            <div class="grid gap-5 md:grid-cols-2">
                @foreach($acts as [$title, $org, $time, $desc])
                    <div class="rounded-[20px] border border-[#DCE7F5] bg-white p-6">
                        <p class="text-[13px] font-semibold text-[#1677FF]">{{ $time }}</p>
                        <h4 class="mt-1 text-[15.5px] font-bold leading-snug text-[#0B1B3A]">{{ $title }}</h4>
                        <p class="mt-1 text-[13.5px] text-[#64748B]">{{ $org }}</p>
                        <p class="mt-2 text-[13.5px] leading-relaxed text-[#64748B]">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ======================= PRESTASI ======================= --}}
<section id="achievements" class="bg-white py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 max-w-2xl">
            <span class="{{ $eyebrow }}">Pengakuan karya</span>
            <h2 class="{{ $h2 }}">Prestasi dan Publikasi</h2>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach($ips as [$type, $title, $meta, $note, $url])
                @php $file = str_contains(strtolower($type), 'hak cipta') ? $ipFileFor($title) : null; @endphp
                <article class="flex flex-col rounded-[22px] border border-[#DCE7F5] bg-white p-7 shadow-sm transition duration-300 hover:border-[#1677FF]/40">
                    <span class="mb-4 self-start rounded-md bg-[#EAF6FF] px-3 py-1 text-[12px] font-semibold text-[#1677FF]">{{ $type }}</span>
                    <h3 class="mb-3 text-[16.5px] font-bold leading-snug text-[#0B1B3A]">{{ $title }}</h3>
                    <p class="mb-1 text-[13.5px] font-semibold text-[#0B1B3A]">{{ $meta }}</p>
                    <p class="text-[13px] leading-relaxed text-[#64748B]">{{ $note }}</p>
                    @if($file)
                        <a href="{{ $file }}" target="_blank" rel="noopener noreferrer" class="mt-auto self-start pt-5 {{ $link }} font-bold">{!! $eye !!} Lihat surat pencatatan</a>
                    @elseif($url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="mt-auto self-start pt-5 {{ $link }} font-bold">Buka artikel {!! $arrow !!}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= KEAHLIAN DAN PENGETAHUAN ======================= --}}
<section id="skills" class="border-y border-[#DCE7F5]/60 bg-[#FAFCFF] py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="{{ $eyebrow }}">Kompetensi</span>
                <h2 class="mb-4 {{ $h2 }}">Keahlian dan Pengetahuan</h2>
                <p class="text-[16px] leading-relaxed text-[#64748B]">Kemampuan teknis, sikap kerja, dan bidang ilmu yang saya bawa dari studi dan pengalaman.</p>
            </div>
            <a href="{{ route('skills') }}" class="inline-flex items-center gap-2 text-[15px] font-semibold text-[#1677FF] transition-colors hover:text-[#0A6CFF]">Lihat bukti penerapan {!! $arrow !!}</a>
        </div>

        <h3 class="mb-5 text-[18px] font-bold text-[#0B1B3A]">Hard skill</h3>
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($hard as $g)
                <div class="rounded-[22px] border border-[#DCE7F5] bg-white p-7 shadow-sm">
                    <h4 class="mb-4 text-[15px] font-bold text-[#0B1B3A]">{{ $g['title'] }}</h4>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($g['items'] as $it)
                            <span class="inline-flex items-center gap-2.5 rounded-full border border-[#DCE7F5] bg-[#F4F9FF] py-2 pl-3 pr-4 text-[13.5px] font-semibold text-[#0B1B3A]">
                                @if(!empty($it['dev']))
                                    <img src="{{ $dev($it['dev']) }}" alt="" loading="lazy" class="h-5 w-5 object-contain" onerror="this.style.display='none'">
                                @elseif(!empty($it['office']))
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true"><rect width="24" height="24" rx="5" fill="{{ $it['office'][1] }}"/><text x="12" y="17" text-anchor="middle" font-family="Arial,sans-serif" font-size="14" font-weight="700" fill="#fff">{{ $it['office'][0] }}</text></svg>
                                @endif
                                {{ $it['name'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <h3 class="mb-5 mt-14 text-[18px] font-bold text-[#0B1B3A]">Soft skill</h3>
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($soft as [$name, $proof])
                <div class="rounded-[20px] border border-[#DCE7F5] bg-white p-6">
                    <h4 class="flex items-start gap-3 text-[15px] font-bold leading-snug text-[#0B1B3A]">{!! $check !!}{{ $name }}</h4>
                    <p class="mt-2 pl-7 text-[13.5px] leading-relaxed text-[#64748B]">{{ $proof }}</p>
                </div>
            @endforeach
        </div>

        <h3 class="mb-5 mt-14 text-[18px] font-bold text-[#0B1B3A]">Bidang pengetahuan</h3>
        <div class="flex flex-wrap gap-2.5">
            @foreach($knowledge as $k)
                <span class="rounded-full border border-[#DCE7F5] bg-white px-4 py-2 text-[13.5px] font-semibold text-[#0B1B3A]">{{ $k }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= PROYEK ======================= --}}
<section id="projects" class="bg-white py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <span class="{{ $eyebrow }}">Portofolio</span>
                <h2 class="{{ $h2 }}">Proyek yang Telah Dikerjakan</h2>
            </div>
            <a href="{{ route('projects') }}" class="inline-flex items-center gap-2 text-[15px] font-semibold text-[#1677FF] transition-colors hover:text-[#0A6CFF]">Lihat semua proyek {!! $arrow !!}</a>
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            @foreach($projects as $p)
                <article class="group flex flex-col overflow-hidden rounded-[24px] border border-[#DCE7F5] bg-white shadow-sm transition duration-300 hover:border-[#1677FF]/40 hover:shadow-[0_20px_40px_-15px_rgba(22,119,255,0.15)]">
                    <div class="relative overflow-hidden border-b border-[#DCE7F5]/50 bg-[#F4F9FF] pt-[60%]">
                        <img src="{{ asset($p['cover']) }}" alt="{{ $p['title'] }}" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    </div>
                    <div class="flex flex-1 flex-col p-7">
                        <span class="mb-4 self-start rounded-md bg-[#EAF6FF] px-3 py-1 text-[12px] font-semibold text-[#1677FF]">{{ $p['category'] }}</span>
                        <h3 class="mb-3 line-clamp-2 text-[20px] font-bold leading-tight text-[#0B1B3A]">{{ $p['title'] }}</h3>
                        <p class="mb-6 line-clamp-4 text-[14.5px] leading-relaxed text-[#64748B]">{{ $p['summary'] }}</p>
                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-gray-100 pt-4">
                            <a href="{{ route('projects.show', $p['slug']) }}" class="text-[14px] font-bold text-[#0B1B3A] transition-colors group-hover:text-[#1677FF]">Detail dan dokumentasi</a>
                            <a href="{{ $p['live'] }}" target="_blank" rel="noopener noreferrer" class="text-[13px] font-bold text-[#1677FF] hover:text-[#0A6CFF]">Buka website</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= SERTIFIKAT ======================= --}}
<section id="certificates" class="border-y border-[#DCE7F5]/60 bg-[#FAFCFF] py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="mb-12 max-w-2xl">
            <span class="{{ $eyebrow }}">Validasi kompetensi</span>
            <h2 class="mb-4 {{ $h2 }}">Sertifikasi dan Pelatihan</h2>
            <p class="text-[16px] leading-relaxed text-[#64748B]">Klik sertifikat untuk melihat tampilan penuh beserta keterangannya.
                @if(!empty($P['drive_url']))<a href="{{ $P['drive_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1677FF] hover:text-[#0A6CFF]">Seluruh arsip ada di Google Drive.</a>@endif
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($certs as $c)
                <article class="flex flex-col overflow-hidden rounded-[20px] border border-[#DCE7F5] bg-white shadow-sm transition duration-300 hover:border-[#1677FF]/40 hover:shadow-[0_18px_36px_-14px_rgba(22,119,255,0.28)]">
                    <button type="button" data-index="{{ $loop->index }}" aria-label="Lihat sertifikat {{ $c['title'] }}" class="cert-open relative block aspect-[4/3] w-full cursor-zoom-in overflow-hidden bg-[#F4F9FF] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#1677FF]">
                        <img src="{{ asset($c['image']) }}" alt="Sertifikat {{ $c['title'] }}" loading="lazy" class="h-full w-full object-cover object-top">
                    </button>
                    <div class="flex flex-1 flex-col p-5">
                        <h3 class="mb-1.5 line-clamp-3 text-[15px] font-bold leading-snug text-[#0B1B3A]">{{ $c['title'] }}</h3>
                        <p class="text-[13px] font-medium text-[#64748B]">{{ $c['issuer'] }}</p>
                        <p class="mt-1 text-[13px] text-[#64748B]">{{ $c['date'] }}</p>
                        <button type="button" data-index="{{ $loop->index }}" class="cert-open mt-auto self-start pt-4 {{ $link }} font-bold">{!! $eye !!} Lihat sertifikat</button>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ======================= KONTAK ======================= --}}
<section id="contact-cta" class="bg-white py-20 lg:py-24">
    <div class="mx-auto max-w-[1180px] px-6">
        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-br from-[#063B91] via-[#126BFF] to-[#7147FF] p-10 shadow-[0_20px_40px_-15px_rgba(18,107,255,0.4)] lg:p-16">
            <div class="absolute -right-20 -top-20 h-96 w-96 rounded-full bg-white/10 blur-[100px]"></div>
            <div class="relative z-10 flex flex-col items-start justify-between gap-10 md:flex-row md:items-center">
                <div class="max-w-xl">
                    <span class="mb-3 block text-[13px] font-semibold text-white/80">Kontak</span>
                    <h2 class="mb-4 text-[30px] font-extrabold leading-tight text-white md:text-[36px]">Ingin tahu lebih jauh?</h2>
                    <p class="text-[16px] leading-relaxed text-white/90">Dokumentasi lengkap tersedia di halaman profil dan proyek. Untuk pertanyaan atau diskusi, hubungi saya lewat WhatsApp atau email.</p>
                </div>
                <div class="flex shrink-0 flex-col items-start gap-4 md:items-center">
                    <a href="{{ route('contact') }}" class="inline-flex h-[54px] items-center gap-3 rounded-full bg-white px-9 text-[16px] font-bold text-[#0B1B3A] shadow-xl transition hover:-translate-y-1 hover:shadow-2xl">
                        Hubungi saya
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>
                    </a>
                    <a href="mailto:{{ $links['email'] ?? '' }}" class="text-[14px] font-medium text-white/90 underline-offset-4 hover:underline">{{ $links['email'] ?? '' }}</a>
                    <div class="flex gap-3">
                        <a href="{{ $links['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full bg-white transition hover:-translate-y-0.5"><img src="{{ $dev('linkedin', 'plain') }}" alt="" class="h-5 w-5"></a>
                        <a href="{{ $links['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="flex h-10 w-10 items-center justify-center rounded-full bg-white transition hover:-translate-y-0.5"><img src="{{ $dev('github') }}" alt="" class="h-5 w-5"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ======================= PREVIEW SERTIFIKAT ======================= --}}
<dialog id="certModal" aria-labelledby="certTitle" class="m-auto w-[94vw] max-w-[1000px] overflow-hidden rounded-[24px] border-0 bg-white p-0 shadow-2xl">
    <div class="grid max-h-[90vh] grid-cols-1 overflow-y-auto lg:grid-cols-[1.5fr_1fr] lg:overflow-hidden">
        <div class="relative flex items-center justify-center bg-[#0B1B3A] p-4 sm:p-6 lg:max-h-[90vh]">
            <img id="certImg" alt="" class="max-h-[56vh] w-auto max-w-full rounded-lg object-contain shadow-xl lg:max-h-[78vh]">
            <button type="button" id="certPrev" aria-label="Sertifikat sebelumnya" class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0B1B3A] shadow transition hover:bg-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></button>
            <button type="button" id="certNext" aria-label="Sertifikat berikutnya" class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-[#0B1B3A] shadow transition hover:bg-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></button>
        </div>
        <div class="flex flex-col p-6 lg:max-h-[90vh] lg:overflow-y-auto lg:p-8">
            <div class="mb-5 flex items-center justify-between">
                <span id="certCount" class="rounded-full bg-[#F4F9FF] px-3 py-1 text-[12.5px] font-semibold text-[#1677FF]"></span>
                <button type="button" id="certClose" aria-label="Tutup" class="flex h-9 w-9 items-center justify-center rounded-full text-[#64748B] transition hover:bg-[#F4F9FF] hover:text-[#0B1B3A]"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>
            </div>
            <h3 id="certTitle" class="text-[19px] font-bold leading-snug text-[#0B1B3A]"></h3>
            <p id="certIssuer" class="mt-2 text-[14.5px] font-semibold text-[#1677FF]"></p>
            <p id="certDate" class="mt-1 text-[13.5px] text-[#64748B]"></p>
            <p id="certNote" class="mt-3 hidden rounded-xl bg-[#F4F9FF] px-4 py-3 text-[13px] leading-relaxed text-[#0B1B3A]"></p>
            <p id="certDesc" class="mt-5 hidden whitespace-pre-line text-[14px] leading-[1.8] text-[#64748B]"></p>
            <a id="certLink" href="#" target="_blank" rel="noopener noreferrer" class="mt-6 hidden items-center gap-1.5 text-[13.5px] font-bold text-[#1677FF] hover:text-[#0A6CFF]">Verifikasi sertifikat {!! $arrow !!}</a>
        </div>
    </div>
</dialog>

<script>
(() => {
    const data = @json($certData);
    const modal = document.getElementById('certModal');
    if (!modal || !data.length) return;
    const $ = (id) => document.getElementById(id);
    let idx = 0;

    const setText = (id, v) => { const el = $(id); el.textContent = v || ''; el.classList.toggle('hidden', !v); };
    const render = () => {
        const c = data[idx], img = $('certImg');
        img.src = c.src; img.alt = 'Sertifikat ' + c.title;
        $('certTitle').textContent = c.title;
        $('certIssuer').textContent = c.issuer;
        $('certDate').textContent = c.date;
        $('certCount').textContent = (idx + 1) + ' dari ' + data.length;
        setText('certNote', c.note); setText('certDesc', c.desc);
        const l = $('certLink');
        l.classList.toggle('hidden', !c.url); l.classList.toggle('inline-flex', !!c.url);
        if (c.url) l.href = c.url;
    };
    const step = (d) => { idx = (idx + d + data.length) % data.length; render(); };

    document.querySelectorAll('.cert-open').forEach((b) => b.addEventListener('click', () => {
        idx = Number(b.dataset.index); render(); modal.showModal();
        document.documentElement.classList.add('overflow-hidden');
    }));
    $('certClose').addEventListener('click', () => modal.close());
    $('certPrev').addEventListener('click', () => step(-1));
    $('certNext').addEventListener('click', () => step(1));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.close(); });
    modal.addEventListener('close', () => document.documentElement.classList.remove('overflow-hidden'));
    modal.addEventListener('keydown', (e) => { if (e.key === 'ArrowLeft') step(-1); if (e.key === 'ArrowRight') step(1); });
})();
</script>
@endsection