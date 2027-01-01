@extends('layouts.app')
@section('title', 'Author profile')
@section('content')
<div class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <p class="eyebrow">Personal branding</p><h1>Author profile</h1>
        <form class="admin-form" method="POST" action="{{ route('admin.author.update') }}">
            @csrf @method('PUT')
            <div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name', $profile->name) }}" required maxlength="120"></div>
            <div class="field"><label for="headline">Headline</label><input id="headline" name="headline" value="{{ old('headline', $profile->headline) }}" maxlength="180"></div>
            <div class="field"><label for="biography">Biography / About content</label><textarea id="biography" name="biography" maxlength="5000">{{ old('biography', $profile->biography) }}</textarea></div>
            <div class="field"><label for="website">Website</label><input id="website" type="url" name="website" value="{{ old('website', $profile->website) }}" maxlength="2048"></div>
            <h2>Social links</h2>
            @php($social = $profile->social_links ?? [])
            <div class="form-grid">
                @foreach(['Instagram', 'LinkedIn', 'Mastodon', 'X'] as $network)
                    <div class="field"><label for="social_{{ $network }}">{{ $network }}</label><input id="social_{{ $network }}" type="url" name="social_links[{{ $network }}]" value="{{ old('social_links.'.$network, $social[$network] ?? '') }}" maxlength="2048"></div>
                @endforeach
            </div>
            <button class="button" type="submit">Save profile</button>
        </form>
    </section>
</div>
@endsection
