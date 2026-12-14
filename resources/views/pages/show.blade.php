@extends('layouts.public')

@section('title', $page->seo_title)
@section('meta_description', $page->meta_description)

@section('content')
<article class="container py-5" style="max-width: 800px;">
    <a href="{{ url('/') }}" class="small">&larr; Home</a>
    <h1 class="my-4">{{ $page->title }}</h1>
    <div>{!! nl2br(e($page->content)) !!}</div>
</article>
@endsection
