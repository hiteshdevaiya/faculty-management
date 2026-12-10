@extends('layouts.app')
@section('title','Academic areas')
@section('content')
<div class="shell admin-area-page">
    <div class="page-head"><div><p class="eyebrow">Administration</p><h1>Academic areas</h1></div><a href="{{ route('admin.faculty.index') }}">Back to faculty</a></div>
    <div class="two-column">
        <section class="panel"><h2>Add an academic area</h2><form method="POST" action="{{ route('admin.academic-areas.store') }}" class="form-stack">@csrf
            <label>Name<input name="name" placeholder="e.g. Computer Science" required></label>
            <label>Slug<input name="slug" pattern="[a-z0-9-]+" placeholder="e.g. computer-science" required></label>
            <label>Description<textarea name="description" placeholder="Describe this academic area"></textarea></label>
            <label>Sort order<input type="number" name="sort_order" min="0" value="0" placeholder="0" required></label>
            <label class="check"><input type="checkbox" name="is_active" value="1" checked> Active</label><button class="button primary">Add area</button>
        </form></section>
        <section><h2>Existing areas</h2><div class="stack">@foreach($areas as $area)<div class="panel"><form method="POST" action="{{ route('admin.academic-areas.update',$area) }}" class="form-grid">@csrf @method('PUT')
            <label>Name<input name="name" value="{{ $area->name }}" placeholder="Area name" required></label><label>Slug<input name="slug" value="{{ $area->slug }}" placeholder="Area slug" required></label>
            <label class="full">Description<textarea name="description" placeholder="Describe this academic area">{{ $area->description }}</textarea></label><label>Sort order<input type="number" name="sort_order" value="{{ $area->sort_order }}" min="0" placeholder="0" required></label><label class="check"><input type="checkbox" name="is_active" value="1" @checked($area->is_active)> Active</label><div class="full actions"><button class="button quiet">Save</button><span>{{ $area->faculty_profiles_count }} faculty</span></div>
        </form>@if(!$area->faculty_profiles_count)<form method="POST" action="{{ route('admin.academic-areas.destroy',$area) }}">@csrf @method('DELETE')<button class="link-danger">Delete area</button></form>@endif</div>@endforeach</div></section>
    </div>
</div>
@endsection
