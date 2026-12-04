@extends('layouts.app')
@php($editing = $member->exists)
@section('title', $editing ? 'Edit member' : 'New member')
@section('content')
<div class="card content-card form-card"><div class="card-header bg-white py-3"><h1 class="h4 mb-0">{{ $editing ? 'Edit member' : '＋ New member' }}</h1></div><div class="card-body p-4">
<form method="POST" action="{{ $editing ? route('members.update', $member) : route('members.store') }}" novalidate>@csrf @if ($editing) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label for="first_name" class="form-label">First name <span class="text-danger">*</span></label><input id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" class="form-control @error('first_name') is-invalid @enderror" required>@error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label for="last_name" class="form-label">Last name <span class="text-danger">*</span></label><input id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" class="form-control @error('last_name') is-invalid @enderror" required>@error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-7"><label for="email" class="form-label">Email <span class="text-danger">*</span></label><input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" class="form-control @error('email') is-invalid @enderror" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-5"><label for="phone" class="form-label">Phone</label><input type="tel" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" class="form-control @error('phone') is-invalid @enderror">@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        <div class="col-md-6"><label for="join_date" class="form-label">Join date <span class="text-danger">*</span></label><input type="date" id="join_date" name="join_date" value="{{ old('join_date', $member->join_date?->format('Y-m-d') ?? today()->format('Y-m-d')) }}" max="{{ today()->format('Y-m-d') }}" class="form-control @error('join_date') is-invalid @enderror" required>@error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    </div>
    <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-library">▣ {{ $editing ? 'Update' : 'Save' }}</button><a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
</form></div></div>
@endsection
