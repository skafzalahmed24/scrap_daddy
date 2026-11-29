@extends('layouts.app')

@section('title', $page->title . ' - Scrap Daddy')

@push('meta')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(trim(strip_tags($page->content)), 155) }}">
    <link rel="canonical" href="{{ url($path) }}">
@endpush

@push('styles')
    @include('site._styles')
    <style>
        /* readable, wide article: the old narrow box is gone */
        .lg-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 18px; }
        @media (min-width: 992px) { .lg-grid { grid-template-columns: 250px minmax(0, 1fr); align-items: start; } }
        .lg-nav { background: #fff; border-radius: 22px; padding: 10px; box-shadow: 0 10px 26px rgba(16, 24, 40, .06); position: sticky; top: 24px; }
        .lg-nav a { display: flex; align-items: center; gap: 10px; padding: 11px 14px; border-radius: 14px; color: #344054; text-decoration: none; font-weight: 600; font-size: .92rem; }
        .lg-nav a i { width: 18px; color: #3D8B4D; text-align: center; }
        .lg-nav a:hover { background: #f4f8f4; }
        .lg-nav a.on { background: #eaf6ea; color: #2b7a3d; }
        @media (max-width: 991px) { .lg-nav { max-width: 100%; display: flex; gap: 6px; overflow-x: auto; position: static; padding: 8px; } .lg-nav a { white-space: nowrap; padding: 9px 14px; } }
        .lg-body { background: #fff; border-radius: 26px; padding: 30px 32px 34px; box-shadow: 0 10px 26px rgba(16, 24, 40, .06); }
        @media (max-width: 575px) { .lg-body { padding: 22px 18px 26px; border-radius: 22px; } }
        .lg-body h2 { font-size: 1.25rem; font-weight: 800; color: #14201a; margin: 28px 0 10px; padding-top: 4px; }
        .lg-body h2:first-child { margin-top: 0; }
        .lg-body h3 { font-size: 1.05rem; font-weight: 700; color: #1d2939; margin: 20px 0 8px; }
        .lg-body p, .lg-body li { color: #475467; font-size: 1rem; line-height: 1.75; }
        .lg-body ul, .lg-body ol { padding-left: 1.3rem; }
        .lg-body li { margin-bottom: 6px; }
        .lg-body a { color: #2b7a3d; font-weight: 600; }
        .lg-updated { color: #98a2b3; font-size: .85rem; margin-top: 26px; padding-top: 16px; border-top: 1px solid #eef1ee; }
    </style>
@endpush

@section('content')
<div class="st-wrap">
    <header class="st-hero">
        <span class="st-badge"><i class="fa-solid {{ $icon }}"></i> {{ $badge }}</span>
        <h1>{{ $page->title }}</h1>
        <p>{{ $intro }}</p>
    </header>

    <div class="lg-grid mt-3">
        <nav class="lg-nav" aria-label="Policies and help">
            @foreach($links as $l)
                <a href="{{ url($l['path']) }}" class="{{ $l['path'] === $path ? 'on' : '' }}"><i class="fa-solid {{ $l['icon'] }}"></i> {{ $l['title'] }}</a>
            @endforeach
        </nav>
        <article class="lg-body">
            {!! $page->content !!}
            @if($page->updated_at)
                <div class="lg-updated">Last updated: {{ $page->updated_at->format('d F Y') }}</div>
            @endif
        </article>
    </div>
</div>
@endsection
