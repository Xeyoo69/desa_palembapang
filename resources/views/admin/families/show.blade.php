@extends('layouts.admin')
@section('title','Detail Keluarga')
@section('breadcrumb','Data Keluarga')
@section('content')
<div class="rounded-2xl border border-[#E5EBE6] bg-white p-6">
    <dl class="grid gap-5 md:grid-cols-2">
        <div><dt class="text-xs font-semibold uppercase text-[#718078]">Nomor KK</dt><dd class="mt-2 font-semibold">{{ $family->family_card_number }}</dd></div>
        <div><dt class="text-xs font-semibold uppercase text-[#718078]">Kepala Keluarga</dt><dd class="mt-2 font-semibold">{{ $family->head_of_family_name }}</dd></div>
        <div><dt class="text-xs font-semibold uppercase text-[#718078]">Alamat</dt><dd class="mt-2 font-semibold">{{ $family->address ?: '-' }}</dd></div>
        <div><dt class="text-xs font-semibold uppercase text-[#718078]">RT/RW</dt><dd class="mt-2 font-semibold">{{ ($family->rt ?? '-') }} / {{ ($family->rw ?? '-') }}</dd></div>
    </dl>
    <h2 class="mt-8 font-bold">Anggota Keluarga</h2>
    <div class="mt-3 divide-y divide-[#E5EBE6]">
        @forelse($family->residents as $resident)
            <div class="py-3"><span class="font-semibold">{{ $resident->full_name }}</span><span class="ml-2 text-sm text-[#718078]">{{ $resident->pivot->relationship ?: 'Anggota keluarga' }}</span></div>
        @empty
            <p class="py-4 text-sm text-[#718078]">Belum ada anggota keluarga.</p>
        @endforelse
    </div>
    <a href="{{ route('admin.families.edit', $family) }}" class="mt-6 inline-flex rounded-xl bg-[#1B5E3B] px-5 py-3 text-sm font-bold text-white">Edit Data</a>
</div>
@endsection
