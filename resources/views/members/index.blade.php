@extends('layouts.app')
@section('title', 'Members')
@section('content')
<div class="d-flex align-items-center justify-content-between gap-3 mb-3"><h1 class="h3 mb-0">Members <span class="badge text-bg-secondary fs-6 align-middle">{{ $members->total() }}</span></h1><a class="btn btn-library" href="{{ route('members.create') }}">＋ New member</a></div>
<section class="card content-card"><div class="card-body pb-2">
    <form method="GET" action="{{ route('members.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-12 col-md-8"><label class="visually-hidden" for="member-search">Search by name, email or member code</label><div class="input-group"><span class="input-group-text" aria-hidden="true">⌕</span><input id="member-search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or member code"></div></div>
        <div class="col-6 col-md-2"><button type="submit" class="btn btn-library w-100">Search</button></div><div class="col-6 col-md-2"><a href="{{ route('members.index') }}" class="btn btn-outline-secondary w-100">Reset</a></div>
    </form>
    <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th scope="col">Code</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Joined</th><th scope="col" class="text-end">Action</th></tr></thead><tbody>
    @forelse ($members as $member)
        <tr><td class="text-secondary text-nowrap">{{ $member->member_code }}</td><td class="fw-semibold">{{ $member->full_name }}</td><td>{{ $member->email }}</td><td>{{ $member->phone ?: '—' }}</td><td class="text-nowrap">{{ $member->join_date->format('d M Y') }}</td><td><div class="action-group"><a href="{{ route('members.show', $member) }}" class="btn btn-sm btn-outline-primary action-button" aria-label="View {{ $member->full_name }}" title="View">⌕</a><a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-secondary action-button" aria-label="Edit {{ $member->full_name }}" title="Edit">✎</a><button class="btn btn-sm btn-outline-danger action-button" type="button" data-bs-toggle="modal" data-bs-target="#deleteMember{{ $member->member_id }}" aria-label="Delete {{ $member->full_name }}" title="Delete">♲</button></div></td></tr>
    @empty
        <tr><td colspan="6" class="text-center text-secondary py-5">No members match your search.</td></tr>
    @endforelse
    </tbody></table></div>
</div>
@if ($members->hasPages())<div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2"><small class="text-secondary">Showing {{ $members->firstItem() }} to {{ $members->lastItem() }} of {{ $members->total() }} results</small>{{ $members->onEachSide(1)->links() }}</div>@else<div class="card-footer bg-white"><small class="text-secondary">Showing {{ $members->count() }} of {{ $members->total() }} results</small></div>@endif
</section>
@foreach ($members as $member)<div class="modal fade" id="deleteMember{{ $member->member_id }}" tabindex="-1" aria-labelledby="deleteMemberLabel{{ $member->member_id }}" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5" id="deleteMemberLabel{{ $member->member_id }}">Delete member</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body">Delete <strong>{{ $member->full_name }}</strong>? Members with borrowing records are protected.</div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><form method="POST" action="{{ route('members.destroy', $member) }}">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></div></div></div>@endforeach
@endsection
