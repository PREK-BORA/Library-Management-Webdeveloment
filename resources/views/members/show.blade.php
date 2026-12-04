@extends('layouts.app')
@section('title', $member->full_name)
@section('content')
<div class="card content-card form-card"><div class="card-header bg-white py-3"><h1 class="h4 mb-0">Member details</h1></div><div class="card-body p-4"><dl class="row mb-0"><dt class="col-sm-4">Member code</dt><dd class="col-sm-8">{{ $member->member_code }}</dd><dt class="col-sm-4">Name</dt><dd class="col-sm-8">{{ $member->full_name }}</dd><dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $member->email }}</dd><dt class="col-sm-4">Phone</dt><dd class="col-sm-8">{{ $member->phone ?: '—' }}</dd><dt class="col-sm-4">Joined</dt><dd class="col-sm-8">{{ $member->join_date->format('d M Y') }}</dd></dl><div class="d-flex gap-2 mt-4"><a class="btn btn-library" href="{{ route('members.edit', $member) }}">Edit member</a><a class="btn btn-outline-secondary" href="{{ route('members.index') }}">Back to members</a></div></div></div>
@endsection
