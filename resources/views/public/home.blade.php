@extends('layouts.public')
@section('title', 'Beranda - Desa Palembapang')
@section('content')
<section class="relative min-h-[520px] overflow-hidden bg-[#173E2C]">
    @if($settings->hero_image ?? null)
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: linear-gradient(90deg, rgba(23,62,44,.94), rgba(23,62,44,.62)), url('{{ asset('storage/'.$settings->hero_image) }}')"></div>
    @else
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(23,62,44,.94),rgba(23,62,44,.62)),url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=85')] bg-cover bg-center"></div>
    @endif
    <div class="relative mx-auto flex min-h-[520px] max-w-7xl items-center px-5 lg:px-8">
        <div class="max-w-2xl text-white">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-2 text-xs font-semibold tracking-[0.08em]"><span class="size-1.5 rounded-full bg-[#E5B84B]"></span>WEBSITE RESMI PEMERINTAH DESA</span>
            <h1 class="text-balance mt-6 text-4xl font-bold leading-[1.08] tracking-tight md:text-6xl">Selamat Datang di Website Resmi Desa Palembapang</h1>
            <p class="body-copy mt-5 text-base leading-7 text-white/85 md:text-lg">{{ $settings->tagline ?? 'Desa Digital, Pelayanan Lebih Dekat' }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('public.profile') }}" class="ui-button rounded-xl bg-[#E5B84B] px-5 py-3 text-sm font-bold text-[#26352D] shadow-lg shadow-black/10">Jelajahi Desa</a>
                <a href="{{ route('public.services') }}" class="ui-button rounded-xl border border-white/40 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur-sm">Layanan Publik</a>
            </div>
        </div>
    </div>
</section>
<section class="relative z-10 mx-auto -mt-12 max-w-7xl px-5 lg:px-8">
    <div class="grid grid-cols-2 gap-3 rounded-2xl border border-[#E5EBE6] bg-white p-3 shadow-lg md:grid-cols-4">
        @foreach([['Penduduk',$statistics['residents'],'users'],['Kepala Keluarga',$statistics['families'],'home'],['RT',$statistics['rt'],'map'],['RW',$statistics['rw'],'map']] as [$label,$value,$icon])
            <div class="rounded-xl bg-[#F7F9F7] p-5">
                <p class="tabular-nums text-2xl font-bold text-[#1B5E3B]">{{ number_format($value) }}</p>
                <p class="mt-1 text-sm text-[#718078]">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[1fr_.9fr] lg:items-center">
        <div><span class="text-sm font-bold text-[#4CAF70]">PROFIL DESA</span><h2 class="mt-3 text-balance text-3xl font-bold tracking-tight">Gambaran Umum Desa</h2><p class="body-copy mt-5 leading-7 text-[#718078]">{{ $profile->overview ?? 'Profil desa belum tersedia.' }}</p><p class="mt-4 rounded-xl border border-[#E5B84B]/40 bg-[#E5B84B]/10 p-4 text-sm text-[#718078]">Informasi profil yang ditampilkan merupakan data contoh dan dapat diperbarui melalui dashboard administrator.</p><a href="{{ route('public.profile') }}" class="ui-button mt-6 inline-flex rounded-xl bg-[#1B5E3B] px-5 py-3 text-sm font-bold text-white shadow-sm">Lihat Profil Lengkap</a></div>
        <div class="rounded-2xl bg-[#EAF2ED] p-8"><p class="text-sm font-bold text-[#1B5E3B]">Visi Desa</p><p class="mt-3 text-lg font-semibold leading-8">{{ $profile->vision ?? 'Belum tersedia' }}</p></div>
    </div>
</section>
<section class="bg-white py-16"><div class="mx-auto max-w-7xl px-5 lg:px-8">
    <div class="flex items-end justify-between gap-4"><div><span class="text-sm font-bold text-[#4CAF70]">LAYANAN PUBLIK</span><h2 class="mt-2 text-3xl font-bold">Layanan Administrasi Desa</h2></div><a href="{{ route('public.services') }}" class="text-sm font-bold text-[#1B5E3B]">Semua layanan &rarr;</a></div>
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-4">@forelse($services as $service)<article class="ui-card rounded-2xl border border-[#E5EBE6] bg-white p-6"><div class="grid size-11 place-items-center rounded-xl bg-[#EAF2ED] text-[#1B5E3B]"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></div><h3 class="mt-5 font-bold">{{ $service->name }}</h3><p class="mt-2 line-clamp-3 text-sm leading-6 text-[#718078]">{{ $service->description }}</p><a href="{{ route('public.services') }}" class="mt-5 inline-block text-sm font-bold text-[#1B5E3B]">Lihat detail &rarr;</a></article>@empty<div class="col-span-full rounded-xl border border-dashed p-8 text-center text-[#718078]">Belum ada layanan aktif.</div>@endforelse</div>
</div></section>
<section class="mx-auto max-w-7xl px-5 py-16 lg:px-8">
    <div class="flex items-end justify-between"><div><span class="text-sm font-bold text-[#4CAF70]">INFORMASI TERBARU</span><h2 class="mt-2 text-3xl font-bold">Berita & Pengumuman</h2></div><a href="{{ route('public.news') }}" class="text-sm font-bold text-[#1B5E3B]">Lihat semua &rarr;</a></div>
    <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">@forelse($news as $item)<article class="overflow-hidden rounded-2xl border border-[#E5EBE6] bg-white">@if($item->thumbnail)<img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}" class="h-44 w-full object-cover">@else<div class="h-44 bg-[#DDE8DF]"></div>@endif<div class="p-5"><p class="text-xs font-semibold text-[#4CAF70]">{{ $item->category->name ?? 'Berita' }} &middot; {{ optional($item->published_at)->format('d M Y') }}</p><h3 class="mt-2 font-bold">{{ $item->title }}</h3><p class="mt-2 line-clamp-2 text-sm leading-6 text-[#718078]">{{ $item->excerpt }}</p><a href="{{ route('public.news.show', $item) }}" class="mt-4 inline-block text-sm font-bold text-[#1B5E3B]">Baca selengkapnya</a></div></article>@empty<div class="col-span-full rounded-xl border border-dashed p-8 text-center text-[#718078]">Belum ada berita yang dipublikasikan.</div>@endforelse</div>
</section>
@endsection
