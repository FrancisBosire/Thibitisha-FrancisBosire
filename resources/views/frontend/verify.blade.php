@extends('layouts.app')
@section('title', 'Verify')

@section('content')
<div class="container mt-5">
    <div class="card mx-auto shadow-sm border-0" style="max-width: 600px; border-radius: 1rem;">
        <div class="card-body bg-light">
            <h3 class="text-primary mb-3">
                <i class="fas fa-user-check me-2"></i>Doctor Verification
            </h3>

            <p class="text-muted mb-4">
                Enter the practitioner’s license number below to confirm their registration status.
            </p>

            <!-- Updated Form -->
            <form method="POST" action="{{ route('verify.check') }}" class="mt-3">
                @csrf
                <div class="mb-3 text-start">
                    <label for="licenseNumber" class="form-label fw-semibold">License Number</label>
                    <input type="text" id="licenseNumber" name="registration_number" class="form-control" placeholder="e.g., MD-24567" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="fas fa-search me-2"></i> Verify
                </button>
            </form>

            <!-- Display Verification Result -->
            @if(session('status'))
                <div class="alert alert-info mt-3">
                    {{ session('status') }}
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .btn-primary {
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #0a58ca;
        transform: scale(1.03);
    }
</style>
@endsection
