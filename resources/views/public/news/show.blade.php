@extends('layouts.public')
@section('title',$news->title)
@section('content')
<article class="mx-auto max-w-4xl px-5 py-14 lg:px-8"><a href="{{ route('public.news') }}" class="text-sm font-bold text-[#1B5E3B]">&larr; Semua berita</a><p class="mt-8 text-sm font-semibold text-[#4CAF70]">{{ $news->category->name ?? 'Berita' }} &middot; {{ optional($news->published_at)->format('d M Y') }}</p><h1 class="mt-4 text-4xl font-bold leading-tight">{{ $news->title }}</h1>@if($news->thumbnail)<img src="{{ asset('storage/'.$news->thumbnail) }}" alt="{{ $news->title }}" class="mt-8 h-72 w-full rounded-2xl object-cover">@else<div class="mt-8 h-72 rounded-2xl bg-[#DDE8DF]"></div>@endif<div class="mt-8 whitespace-pre-line leading-8 text-[#526159]">{{ $news->content }}</div></article>
@endsection
