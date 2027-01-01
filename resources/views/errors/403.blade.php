@extends('layouts.app')
@section('title', 'Access unavailable')
@section('content')
<section class="form-shell"><p class="eyebrow">403 · Access unavailable</p><h1>This page is not available</h1><p>Your account may not have permission to view this page.</p><a class="button button-secondary" href="{{ route('journal.home') }}">Return to the journal</a></section>
@endsection
