@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Property Inventory</h3>
    <a href="{{ route('admin.properties.create') }}" class="btn btn-primary">+ Add New Property</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Location</th>
                        <th>Config</th>
                        <th>Price (INR)</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($properties as $property)
                        <tr>
                            <td class="fw-semibold">{{ $property->title }}</td>
                            <td>{{ $property->location }}</td>
                            <td>{{ $property->bhk }} BHK</td>
                            <td>₹{{ number_format($property->price) }}</td>
                            <td>
                                @php
                                    $badgeClass = match($property->status) {
                                        'available' => 'bg-success',
                                        'sold' => 'bg-danger',
                                        'rented' => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} text-capitalize">
                                    {{ $property->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.properties.destroy', $property) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this property?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No properties found. Click "+ Add New Property" to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $properties->links('pagination::bootstrap-5') }}
</div>
@endsection
