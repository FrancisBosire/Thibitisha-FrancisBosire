@extends('layouts.app')
@section('title', 'Admin Panel')

@section('content')
<div class="container mt-5">
    <div class="card shadow-4-strong p-4 text-center">
        <h2 class="text-primary mb-3"><i class="fas fa-user-shield me-2"></i>Admin Dashboard</h2>
        <p class="text-muted">
            This is a placeholder for the Admin Panel. <br>
            Administrative tools and analytics will appear here in future updates.
        </p>

        <a href="{{ url('/') }}" class="btn btn-outline-primary mt-3">
            <i class="fas fa-home me-2"></i>Return to Home
        </a>
    </div>
</div>
@endsection
