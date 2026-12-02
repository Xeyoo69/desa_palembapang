<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Dashboard') - Admin Desa</title>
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
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-[#F7F9F7] text-[#26352D]">
<div class="min-h-screen lg:flex">
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full bg-[#173E2C] text-white transition lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex h-20 items-center gap-3 border-b border-white/10 px-5"><div class="grid size-10 place-items-center rounded-xl bg-white text-sm font-bold text-[#1B5E3B]">DP</div><div><p class="text-sm font-bold">Desa Palembapang</p><p class="text-xs text-white/60">Panel Administrator</p></div></div>
        <nav class="space-y-1 px-3 py-5 text-sm">
            @foreach([['Dashboard','gauge','admin.dashboard'],['Data Penduduk','users','admin.residents.index'],['Data Keluarga','house','admin.families.index'],['Layanan Surat','file','admin.services.index'],['Berita & Artikel','newspaper','admin.news.index'],['Galeri Desa','image','admin.galleries.index'],['Data Pemerintahan','landmark','admin.officials.index'],['Manajemen Admin','shield','admin.users.index'],['Pengaturan Website','settings','admin.settings.edit']] as [$label,$icon,$route])
            <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs(str($route)->beforeLast('.')->toString().'*') ? 'bg-white/12 font-semibold' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="sticky top-0 z-40 flex h-20 items-center justify-between border-b border-[#E5EBE6] bg-white px-5 lg:px-8">
            <div class="flex items-center gap-3"><button id="admin-menu-button" class="rounded-lg border border-[#E5EBE6] p-2 lg:hidden" type="button">Menu</button><div><p class="text-xs text-[#718078]">Administrasi / @yield('breadcrumb','Dashboard')</p><h1 class="mt-1 font-bold">@yield('title','Dashboard')</h1></div></div>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="rounded-xl border border-[#E5EBE6] px-4 py-2 text-sm font-semibold">Logout</button></form>
        </header>
        <main class="p-5 lg:p-8">@if(session('success'))<div class="mb-5 rounded-xl border border-[#4CAF70]/30 bg-[#EAF2ED] px-4 py-3 text-sm text-[#1B5E3B]">{{ session('success') }}</div>@endif @yield('content')</main>
    </div>
</div>
<script>document.getElementById('admin-menu-button')?.addEventListener('click',()=>document.getElementById('admin-sidebar')?.classList.toggle('-translate-x-full'));document.querySelectorAll('#admin-sidebar a').forEach(a=>a.addEventListener('click',()=>document.getElementById('admin-sidebar')?.classList.add('-translate-x-full')));</script>
</body>
</html>
