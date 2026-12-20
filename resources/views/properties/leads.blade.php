@extends('layouts.app')

@section('content')
<h3 class="mb-3 fs-4">AI Scheduled Site Visits</h3>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Buyer</th>
                    <th>Property</th>
                    <th>Location</th>
                    <th>Visit Date &amp; Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appt)
                    <tr>
                        <td class="fw-semibold">{{ $appt->lead->name ?? 'Buyer' }}</td>
                        <td>{{ $appt->property->title ?? 'Property' }}</td>
                        <td>{{ $appt->property->location ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($appt->visit_date)->format('d M Y, h:i A') }}</td>
                        <td><span class="badge bg-success text-capitalize">{{ $appt->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No appointments booked yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $appointments->links('pagination::bootstrap-5') }}</div>
@endsection
