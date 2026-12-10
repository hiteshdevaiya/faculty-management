@extends('layouts.app')
@use('App\Enums\DeletedFacultyFilter')
@use('App\Enums\FacultyStatus')
@section('title','Manage faculty')
@section('content')<div class="shell section-space"><div class="page-head"><div><p class="eyebrow">Administration</p><h1>Manage faculty</h1></div><div class="actions"><a class="button quiet" href="{{ route('admin.faculty.export',request()->query()) }}">Export CSV</a><a class="button quiet" href="{{ route('admin.academic-areas.index') }}">Academic areas</a><a class="button primary" href="{{ route('admin.faculty.create') }}">Add faculty</a></div></div>
<form method="GET" action="{{ route('admin.faculty.index') }}" class="filter-bar compact">
    <label>Search<input type="search" name="q" value="{{ request('q') }}" placeholder="Search faculty by name or email"></label>
    <label>Area<select name="area"><option value="">All</option>@foreach($areas as $area)<option value="{{ $area->slug }}" @selected(request('area')===$area->slug)>{{ $area->name }}</option>@endforeach</select></label>
    <label>Designation<input name="designation" value="{{ request('designation') }}" placeholder="e.g. Professor"></label>
    <label>Status<select name="status"><option value="">Any</option>@foreach(FacultyStatus::publicationOptions() as $status)<option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>@endforeach</select></label>
    <label>Deleted<select name="deleted">@foreach(DeletedFacultyFilter::cases() as $filter)<option value="{{ $filter->value }}" @selected(request('deleted', '') === $filter->value)>{{ $filter->label() }}</option>@endforeach</select></label>
    <div class="filter-actions">
        <button type="submit" class="button primary">Filter</button>
        <a class="button quiet" href="{{ route('admin.faculty.index') }}">Clear filters</a>
    </div>
</form>
<div class="table-wrap"><table><thead><tr><th>Faculty</th><th>Area</th><th>Status</th><th>Updated</th><th><span class="sr-only">Actions</span></th></tr></thead><tbody>@forelse($profiles as $profile)<tr><td><strong>{{ $profile->name }}</strong><br><span>{{ $profile->designation }} · {{ $profile->email }}</span></td><td>{{ $profile->academicArea->name }}</td><td><span class="badge {{ $profile->status()->value }}">{{ $profile->status()->label() }}</span></td><td>{{ $profile->updated_at->diffForHumans() }}</td><td class="row-actions">@if($profile->trashed())<form method="POST" action="{{ route('admin.faculty.restore',$profile->id) }}">@csrf<button class="button quiet">Restore</button></form>@else<a class="button quiet" href="{{ route('admin.faculty.edit',$profile) }}">Edit</a><form method="POST" action="{{ route('admin.faculty.status.update',$profile) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $profile->is_active?0:1 }}"><button class="button quiet">{{ $profile->is_active?'Deactivate':'Activate' }}</button></form><form method="POST" action="{{ route('admin.faculty.destroy',$profile) }}" data-confirm="Move this profile to deleted records?">@csrf @method('DELETE')<button class="button danger">Delete</button></form>@endif</td></tr>@empty<tr><td colspan="5">No faculty match these filters.</td></tr>@endforelse</tbody></table></div>{{ $profiles->links() }}</div>@endsection
