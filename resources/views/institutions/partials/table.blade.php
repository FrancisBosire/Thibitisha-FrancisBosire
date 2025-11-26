<tbody>
@foreach ($institutions as $institution)
<tr>
    <td>{{ $institution->id }}</td>
    <td>{{ $institution->name }}</td>
    <td>{{ $institution->abbrev }}</td>
    <td><span class="badge bg-info">{{ $institution->qualifications()->count() }}</span></td>
    <td>{{ $institution->created_at->format('M d, Y') }}</td>
    <td>
        <div class="btn-group">
            <a href="{{ route('institutions.show', $institution->id) }}" class="btn btn-info btn-sm" title="View"><i class="bi bi-eye"></i></a>
            <a href="{{ route('institutions.edit', $institution->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
            <form action="{{ route('institutions.destroy', $institution->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this institution?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
            </form>
        </div>
    </td>
</tr>
@endforeach
</tbody>
