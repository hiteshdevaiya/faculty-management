@extends('layouts.app')
@use('App\Enums\FacultyPhotoVariant')
@section('title','Faculty directory')
@section('canonical',route('faculty-directory.index'))
@section('content')
<section class="hero"><div class="shell"><p class="eyebrow">People and expertise</p><h1>Faculty directory</h1><p>Meet the scholars, teachers, and leaders shaping our academic community.</p></div></section>
<section class="shell section-space">
<form method="GET" action="{{ route('faculty-directory.index') }}" class="filter-bar" data-directory-search>
<label>Search by name<input type="search" name="q" value="{{ $filters->query }}" placeholder="e.g. Ananya Rao"></label>
<label>Academic area<select name="area"><option value="">All academic areas</option>@foreach($areas as $area)<option value="{{ $area->slug }}" @selected($filters->area===$area->slug)>{{ $area->name }}</option>@endforeach</select></label>
<div class="filter-actions">
    <button type="submit" class="button primary directory-search-button">
        <span data-search-ready>Search faculty</span>
        <span class="directory-search-progress" data-search-pending hidden>
            <span class="directory-search-spinner" aria-hidden="true"></span>
            Searching…
        </span>
    </button>
    <a class="button quiet" href="{{ route('faculty-directory.index') }}">Clear filters</a>
    <span class="sr-only" role="status" data-search-status></span>
</div>
</form>
<div class="directory-results">
<div class="results-heading"><h2>{{ $profiles->total() }} {{ Str::plural('faculty member',$profiles->total()) }}</h2>@if($filters->query)<span class="chip">Name: {{ $filters->query }}</span>@endif @if($filters->area)<span class="chip">Area filter active</span>@endif</div>
@if($profiles->isEmpty())<div class="empty"><h2>No faculty matched</h2><p>Try a broader name or choose another academic area.</p><a class="button primary" href="{{ route('faculty-directory.index') }}">View all faculty</a></div>@else
<div class="faculty-grid">@foreach($profiles as $profile)<article class="faculty-card"><a href="{{ route('faculty-directory.show',$profile->slug) }}"><div class="card-photo">@if($profile->currentPhoto())<img src="{{ route('faculty-directory.photo',[$profile->slug,FacultyPhotoVariant::Thumbnail->value]) }}" alt="{{ $profile->photo_alt ?: '' }}" width="400" height="400" loading="lazy">@else<img src="{{ asset('images/faculty-placeholder.svg') }}" alt="" width="400" height="400" loading="lazy">@endif</div><div class="card-copy"><p class="area">{{ $profile->academicArea->name }}</p><h2>{{ $profile->name }}</h2><p>{{ $profile->designation }}</p></div></a></article>@endforeach</div>
<div class="pagination-wrap">{{ $profiles->links() }}</div>@endif
</div>
</section>
@endsection
