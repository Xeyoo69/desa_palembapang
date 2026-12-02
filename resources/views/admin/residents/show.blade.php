@extends('layouts.admin')
@section('title','Detail Penduduk')
@section('breadcrumb','Data Penduduk')
@section('content')
<div class="rounded-2xl border border-[#E5EBE6] bg-white p-6">
    <dl class="grid gap-5 md:grid-cols-2">
        @foreach([
            'Nama Lengkap' => $resident->full_name,
            'NIK' => $resident->nik,
            'Nomor KK' => $resident->family_card_number,
            'Jenis Kelamin' => $resident->gender === 'male' ? 'Laki-laki' : 'Perempuan',
            'Tempat Lahir' => $resident->birth_place,
            'Tanggal Lahir' => optional($resident->birth_date)->format('d-m-Y'),
            'Alamat' => $resident->address,
            'RT/RW' => trim(($resident->rt ?? '-').' / '.($resident->rw ?? '-')),
            'Agama' => $resident->religion,
            'Pendidikan' => $resident->education,
            'Pekerjaan' => $resident->occupation,
            'Status' => $resident->status,
        ] as $label => $value)
            <div><dt class="text-xs font-semibold uppercase text-[#718078]">{{ $label }}</dt><dd class="mt-2 font-semibold">{{ $value ?: '-' }}</dd></div>
        @endforeach
    </dl>
    <a href="{{ route('admin.residents.edit', $resident) }}" class="mt-6 inline-flex rounded-xl bg-[#1B5E3B] px-5 py-3 text-sm font-bold text-white">Edit Data</a>
</div>
@endsection
