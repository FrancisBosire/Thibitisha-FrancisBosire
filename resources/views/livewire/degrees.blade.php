<div>
    {{-- Flash Success --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Search + Add Button --}}
    <div class="d-flex justify-content-between mb-3 align-items-center">
        <input type="text" wire:model.debounce.300ms="search" class="form-control w-50" placeholder="Search degrees...">
        <a href="{{ route('degrees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Degree
        </a>
    </div>

    {{-- Degrees Table --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Abbreviation</th>
                <th>Description</th>
                <th>Created At</th>
                <th style="width:200px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($degrees as $degree)
                <tr>
                    <td>{{ $degree->id }}</td>
                    <td>{{ $degree->name }}</td>
                    <td>{{ $degree->abbrev ?? $degree->abbreviation ?? '-' }}</td>
                    <td>{{ $degree->description ?? '-' }}</td>
                    <td>{{ $degree->created_at ? $degree->created_at->format('M d, Y') : '-' }}</td>
                    <td>
                        <div class="btn-group">
                            {{-- Show --}}
                            <a href="{{ route('degrees.show', $degree->id) }}" class="btn btn-info btn-sm" title="View">
                                <i class="bi bi-eye"></i>
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('degrees.edit', $degree->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            {{-- Delete --}}
                            <button wire:click="delete({{ $degree->id }})"
                                    class="btn btn-danger btn-sm"
                                    onclick="confirm('Delete this degree?') || event.stopImmediatePropagation()"
                                    title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No degrees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $degrees->links() }}
    </div>
</div>
