@extends('layouts.app')
@section('title', 'Page not found')
@section('content')
<section class="form-shell"><p class="eyebrow">404 · Page not found</p><h1>This page wandered off</h1><p>The address may be outdated, or the page may have moved.</p><a class="button button-secondary" href="{{ route('journal.home') }}">Return to the journal</a></section>
@endsection
