@extends('layouts.admin')

@section('title', 'Settings Management')
@section('page-title', 'Settings')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
<li class="breadcrumb-item active">Settings</li>
@endsection

@section('content')
@php
$settings = [
    ['key' => 'Site Name', 'value' => 'Thibitisha', 'icon' => 'bi-globe'],
    ['key' => 'Timezone', 'value' => 'EAT', 'icon' => 'bi-clock'],
    ['key' => 'Maintenance Mode', 'value' => 'Off', 'icon' => 'bi-tools'],
    ['key' => 'Email Settings', 'value' => 'SMTP', 'icon' => 'bi-envelope'],
    ['key' => 'Security', 'value' => '2FA Enabled', 'icon' => 'bi-shield-lock'],
];
$colors = ['primary', 'success', 'danger', 'info', 'secondary'];
@endphp

<div class="row g-4">
    @foreach ($settings as $index => $setting)
        <div class="col-12 col-md-6">
            <div class="card text-white bg-{{ $colors[$index % count($colors)] }} shadow-lg setting-card">
                <div class="card-body text-center py-5 d-flex flex-column justify-content-center align-items-center">
                    <i class="bi {{ $setting['icon'] }} display-2 mb-3"></i>
                    <h4 class="card-title mb-1">{{ $setting['key'] }}</h4>
                    <p class="card-text fs-5">{{ $setting['value'] }}</p>
                    <a href="#" class="btn btn-light mt-3 px-4">Edit</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('styles')
<style>
.setting-card {
    border-radius: 0.75rem;
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.5s ease;
}

/* Hover lift + shadow */
.setting-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,0.25);
}

/* Icon scale on hover */
.setting-card i {
    transition: transform 0.3s ease;
}
.setting-card:hover i {
    transform: scale(1.2);
}

/* Text styling */
.setting-card h4 {
    font-weight: 600;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

/* Button hover */
.setting-card .btn {
    transition: background-color 0.3s ease, transform 0.3s ease;
}
.setting-card .btn:hover {
    background-color: rgba(255, 255, 255, 0.9);
    transform: translateY(-2px);
}

/* Gradient shine effect */
.setting-card::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(120deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0.1) 100%);
    transform: rotate(25deg) translateX(-100%);
    transition: transform 0.7s ease;
}
.setting-card:hover::after {
    transform: rotate(25deg) translateX(200%);
}
</style>
@endpush
