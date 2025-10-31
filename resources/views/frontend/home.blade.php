@extends('layouts.app')
@section('title', 'Home')

@section('content')
<div class="text-center mt-5">
    <img src="{{ asset('images/logo.png') }}" 
         alt="Thibitisha Logo" 
         class="img-fluid mb-4" 
         style="width: 120px;">

    <div class="card mx-auto shadow-sm border-0" 
         style="max-width: 600px; border-radius: 1rem;">
        <div class="card-body bg-light">
            <h1 class="fw-bold text-primary mb-3">Welcome to Thibitisha</h1>
            <p class="text-muted">
                Your trusted doctor verification platform ensuring professionalism 
                and safety in healthcare.
            </p>
            <a href="{{ url('/verify') }}" 
               class="btn btn-primary btn-lg mt-3 px-4 py-2">
                <i class="fas fa-search me-2"></i> Verify a Doctor
            </a>
        </div>
    </div>
</div>

<style>
    .btn-primary {
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #0a58ca;
        transform: scale(1.05);
    }
</style>
@endsection
