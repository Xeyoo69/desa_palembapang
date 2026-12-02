@extends('layouts.admin')
@section('title','Tambah Penduduk')
@section('breadcrumb','Data Penduduk')
@section('content')
<form method="POST" action="{{ route('admin.residents.store') }}" class="grid gap-4 rounded-2xl border border-[#E5EBE6] bg-white p-6 md:grid-cols-2">@csrf
@include('admin.residents.fields')
<button class="mt-2 rounded-xl bg-[#1B5E3B] px-5 py-3 font-bold text-white md:col-span-2">Simpan Data</button></form>
@endsection
