@extends('layouts.public')
@section('title','Galeri Desa')
@section('content')
<section class="bg-[#173E2C] px-5 py-16 text-white"><div class="mx-auto max-w-7xl"><p class="text-sm font-semibold text-[#E5B84B]">DOKUMENTASI DESA</p><h1 class="mt-3 text-4xl font-bold">Galeri Desa</h1></div></section>
<section class="mx-auto max-w-7xl px-5 py-14 lg:px-8"><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@forelse($galleries as $gallery)<article class="overflow-hidden rounded-2xl border border-[#E5EBE6] bg-white">@if($gallery->image)<img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="h-56 w-full object-cover">@else<div class="h-56 bg-[#DDE8DF]"></div>@endif<div class="p-5"><p class="text-xs font-semibold text-[#4CAF70]">{{ $gallery->category ?? 'Dokumentasi' }}</p><h2 class="mt-2 font-bold">{{ $gallery->title }}</h2><p class="mt-2 text-sm text-[#718078]">{{ $gallery->description }}</p></div></article>@empty<div class="col-span-full rounded-xl border border-dashed p-10 text-center text-[#718078]">Belum ada foto yang dipublikasikan.</div>@endforelse</div><div class="mt-8">{{ $galleries->links() }}</div></section>
@endsection
