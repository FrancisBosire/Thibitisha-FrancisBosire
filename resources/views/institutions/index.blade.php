@extends('layouts.admin')

{{-- Page Title --}}
@section('title', 'Institutions Management')

{{-- Page Heading --}}
@section('page-title', 'Institutions')

{{-- Breadcrumb --}}
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
    <li class="breadcrumb-item active">Institutions</li>
@endsection

{{-- Main Content --}}
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
           
               <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">All Institutions</h3>

    <div class="d-flex gap-2">
        {{-- Search Form --}}
        <form id="searchForm" class="d-flex" style="gap:5px;">
    <input type="text" name="search" id="searchInput" class="form-control"
           placeholder="Search institutions..." value="{{ request('search') }}">
</form>


        {{-- Add Button --}}
        <a href="{{ route('institutions.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Add New Institution
        </a>
    </div>
</div>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width:10px">#</th>
                            <th>Name</th>
                            <th>Abbreviation</th>
                            <th>Qualifications Count</th>
                            <th>Created At</th>
                            <th style="width:200px">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
    @include('institutions.partials.table')
</tbody>

                </table>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $institutions->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    console.log("Institutions index loaded");

    // Auto-hide alerts after 5 sec
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach((alert) => {
            new bootstrap.Alert(alert).close();
        });
    }, 5000);

    document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.querySelector('tbody');

    // Optional: prevent form submit from reloading page
    const searchForm = document.getElementById('searchForm');
    searchForm.addEventListener('submit', function(e){
        e.preventDefault();
    });

    let timeout = null;

    searchInput.addEventListener('keyup', function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            const query = this.value;

            fetch(`{{ route('institutions.index') }}?search=${query}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.text())
            .then(data => {
                // Just replace tbody directly
                tableBody.innerHTML = data;
            })
            .catch(error => console.error('Error:', error));
        }, 300); // debounce 300ms
    });
});


</script>
@endpush
