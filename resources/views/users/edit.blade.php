@extends('layouts.admin')

@section('title', 'Edit User')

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
        <p>Fill in the form below to edit the user.</p>
    </div>
@endif
<div class="container mt-5">
    <h2>Edit User</h2>

    @if(session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

   <div class="card card-primary card-outline mb-4">
                <div class="card-header">
                    <div class="card-title">Edit User</div>
                </div>
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input required value="{{ $user->name }}" type="text" name="name" class="form-control">
                            <div class="invalid-feedback">
                                Please provide a valid user name.
                            </div>
                            <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input required value="{{ $user->email }}" type="email" name="email" class="form-control">
                            <div class="invalid-feedback">
                                Please provide a valid email address.
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                           <select name="role" class="form-control" required>
                            <option value=""> Please select user role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->description }}</option>
                            @endforeach
                            </select>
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
