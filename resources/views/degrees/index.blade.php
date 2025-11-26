@extends('layouts.admin')


@section('title', 'Degrees Management')
@section('page-title', 'Degrees')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
<li class="breadcrumb-item active">Degrees</li>
@endsection

@section('content')
    <livewire:degrees />
@endsection
