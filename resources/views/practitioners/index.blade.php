@extends('layouts.admin')

{{-- Page Title in Browser Tab --}}
@section('title', 'Practitioners ')

{{-- Page Heading --}}
@section('page-title', 'Practitioners')

{{-- Breadcrumb --}}
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
    <li class="breadcrumb-item active" aria-current="page">Practitioners </li>
@endsection

{{-- Main Content --}}
@section('content')
    <div class="row">
      <livewire:practitioners />
    </div>
@endsection

{{-- Page-specific Scripts --}}
@push('scripts')
@livewireScripts()
    <script>
        // Add any page-specific JavaScript here
        console.log('Practitioners index page loaded');

        // Example: Auto-hide alerts after 5 seconds
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
@endpush

{{-- page specific styles --}}
@push('styles')
@livewireStyles()
@endpush