@extends('layouts.admin')

@section('title', 'View Institution')

@section('page-title', 'Institution Details')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>{{ $institution->name }}</h3>
    </div>
    <div class="card-body">
        <p><strong>Abbreviation:</strong> {{ $institution->abbrev }}</p>
        <p><strong>Qualifications Count:</strong> {{ $institution->qualifications()->count() }}</p>
        <p><strong>Created At:</strong> {{ $institution->created_at->format('M d, Y') }}</p>
    </div>
    <div class="card-footer">
        <a href="{{ route('institutions.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
