<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $settings->site_name ?? 'Website Resmi Desa Palembapang')</title>
    @if($settings->favicon ?? null)
        @php
            $faviconExtension = strtolower(pathinfo($settings->favicon, PATHINFO_EXTENSION));
            $faviconType = match ($faviconExtension) {
                'ico' => 'image/x-icon',
                'png' => 'image/png',
                'webp' => 'image/webp',
                default => 'image/jpeg',
            };
            $faviconVersion = $settings->updated_at?->timestamp ?? 1;
        @endphp
        <link rel="icon" type="{{ $faviconType }}" href="{{ asset('storage/'.$settings->favicon).'?v='.$faviconVersion }}">
    @else
        <link rel="icon" href="{{ asset('favicon.ico') }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F9F7] font-sans text-[#26352D]">
    <header class="sticky top-0 z-50 border-b border-[#E5EBE6] bg-white/95 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Beranda Desa Palembapang">
                @if($settings->logo ?? null)
                    <img src="{{ asset('storage/'.$settings->logo) }}" alt="Logo Desa" class="size-11 rounded-xl object-contain">
                @else
                    <div class="grid size-11 place-items-center rounded-xl bg-[#1B5E3B] text-sm font-bold text-white">DP</div>
                @endif
                <div>
                    <div class="text-sm font-bold leading-tight text-[#1B5E3B]">{{ $settings->site_name ?? 'Desa Palembapang' }}</div>
                    <div class="mt-0.5 text-xs text-[#718078]">{{ $settings->tagline ?? 'Desa Digital, Pelayanan Lebih Dekat' }}</div>
                </div>
            </a>
            <button data-mobile-menu-button type="button" class="ui-button rounded-lg border border-[#E5EBE6] p-2 lg:hidden" aria-label="Buka menu" aria-controls="mobile-menu" aria-expanded="false">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div id="mobile-menu" data-mobile-menu class="absolute left-0 right-0 top-full hidden border-t border-[#E5EBE6] bg-white px-5 py-4 shadow-lg lg:static lg:flex lg:border-0 lg:p-0 lg:shadow-none">
                <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:gap-6">
                    <a class="nav-link px-3 lg:px-0" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    <a class="nav-link px-3 lg:px-0" href="{{ route('public.profile') }}" @if(request()->routeIs('public.profile')) aria-current="page" @endif>Profil Desa</a>
                    <a class="nav-link px-3 lg:px-0" href="{{ route('public.services') }}" @if(request()->routeIs('public.services')) aria-current="page" @endif>Layanan</a>
                    <a class="nav-link px-3 lg:px-0" href="{{ route('public.news') }}" @if(request()->routeIs('public.news*')) aria-current="page" @endif>Berita</a>
                    <a class="nav-link px-3 lg:px-0" href="{{ route('public.gallery') }}" @if(request()->routeIs('public.gallery')) aria-current="page" @endif>Galeri</a>
                    <a href="{{ route('admin.login') }}" class="ui-button mt-2 rounded-xl bg-[#1B5E3B] px-4 py-2.5 text-center text-sm font-semibold text-white shadow-sm lg:mt-0">Login Admin</a>
                </div>
            </div>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="mt-16 bg-[#173E2C] text-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-5 py-12 md:grid-cols-3 lg:px-8">
            <div><h3 class="font-bold">{{ $settings->site_name ?? 'Desa Palembapang' }}</h3><p class="mt-3 text-sm text-white/70">{{ $settings->description ?? 'Pusat informasi dan layanan desa.' }}</p></div>
            <div><h3 class="font-semibold">Kontak</h3><p class="mt-3 text-sm text-white/70">{{ $settings->address ?? 'Alamat belum tersedia' }}</p><p class="mt-2 text-sm text-white/70">{{ $settings->phone ?? 'Telepon belum tersedia' }}</p></div>
            <div><h3 class="font-semibold">Email</h3><p class="mt-3 text-sm text-white/70">{{ $settings->email ?? 'Email belum tersedia' }}</p></div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-white/60">&copy; {{ date('Y') }} {{ $settings->site_name ?? 'Desa Palembapang' }}. {{ $settings->footer_text ?? 'Desa Palembapang' }}</div>
    </footer>
</body>
</html>
