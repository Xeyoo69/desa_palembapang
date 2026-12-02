@extends('layouts.admin')
@section('title','Edit Penduduk')
@section('breadcrumb','Data Penduduk')
@section('content')
<form method="POST" action="{{ route('admin.residents.update',$resident) }}" class="grid gap-4 rounded-2xl border border-[#E5EBE6] bg-white p-6 md:grid-cols-2">@csrf @method('PUT')
@include('admin.residents.fields')
<div class="flex gap-3 md:col-span-2"><button class="rounded-xl bg-[#1B5E3B] px-5 py-3 font-bold text-white">Simpan Perubahan</button></div></form>
@endsection
