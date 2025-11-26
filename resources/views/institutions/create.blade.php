@extends('layouts.admin')

@section('title', 'Add Institution')

@section('content')
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@else
    <div class="alert alert-info">
        <p>Fill in the form below to add a new institution.</p>
    </div>
@endif
<div class="container mt-5">
    <h2>Add New Institution</h2>
    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <form action="{{ route('institutions.store') }}" method="POST">
        @csrf

   <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Add Institution</div>
                </div>
                <form action="{{ route('institutions.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input required value="{{ old('name') }}" type="text" name="name" class="form-control">
                            <div class="invalid-feedback">
                                Please provide a valid institution name.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="abbrev" class="form-label">Abbreviation</label>
                            <input required value="{{ old('abbrev') }}" type="text" name="abbrev" class="form-control">
                            <div class="invalid-feedback">
                                Please provide a valid abbreviation.
                            </div>
 
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi-icons bi-save"></i> Submit
                        </button>
                    </div>
                </form>
            </div>
 
@endsection
