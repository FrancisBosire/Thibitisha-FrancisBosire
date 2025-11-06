@extends('layouts.admin')

@section('title', 'Edit Role')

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
        <p>Fill in the form below to add a new role.</p>
    </div>
@endif
<div class="container mt-5">
    <h2>Add New Role</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

   <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Edit Role</div>
                </div>
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input required value="{{ $role->name }}" type="text" name="name" class="form-control">
                            <div class="invalid-feedback">
                                Please provide a valid role name.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" name="description">{{ $role->description }}</textarea>   
                            <div class="invalid-feedback">
                                Please provide a valid role description.
                            </div>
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
