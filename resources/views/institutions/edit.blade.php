
@extends('layouts.admin')

@section('title', 'Edit Institution')

@section('page-title', 'Edit Institution')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit {{ $institution->name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('institutions.update', $institution->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Institution Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $institution->name }}" required>
            </div>

            <div class="mb-3">
                <label for="abbrev" class="form-label">Abbreviation</label>
                <input type="text" name="abbrev" id="abbrev" class="form-control" value="{{ $institution->abbrev }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('institutions.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
