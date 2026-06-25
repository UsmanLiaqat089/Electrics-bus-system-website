@extends('layouts.main')

@section('page-title', 'Find My Route')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-search-location me-2"></i>Find My Route</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">From (Start Point)</label>
                    <input type="text" id="startInput" class="form-control" placeholder="e.g. Lahore" oninput="filterRoutes()">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">To (End Point)</label>
                    <input type="text" id="endInput" class="form-control" placeholder="e.g. Sahiwal" oninput="filterRoutes()">
                </div>
            </div>
        </div>

        <div id="resultsArea"></div>

        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>All Active Routes</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0" id="routesTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Route</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Distance</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routes as $i => $route)
                        <tr class="route-row"
                            data-start="{{ strtolower($route->start_point) }}"
                            data-end="{{ strtolower($route->end_point) }}">
                            <td class="ps-4">{{ $i + 1 }}</td>
                            <td><strong>{{ $route->route_name }}</strong></td>
                            <td><i class="fas fa-map-marker-alt text-success me-1"></i>{{ $route->start_point }}</td>
                            <td><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $route->end_point }}</td>
                            <td>{{ $route->distance }} km</td>
                            <td>{{ $route->departure_time ? \Carbon\Carbon::createFromFormat('H:i', $route->departure_time)->format('h:i A') : '—' }}</td>
                            <td>{{ $route->arrival_time ? \Carbon\Carbon::createFromFormat('H:i', $route->arrival_time)->format('h:i A') : '—' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No active routes found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function filterRoutes() {
    const start = document.getElementById('startInput').value.toLowerCase().trim();
    const end   = document.getElementById('endInput').value.toLowerCase().trim();
    const rows  = document.querySelectorAll('.route-row');
    const area  = document.getElementById('resultsArea');
    let found   = 0;

    rows.forEach(row => {
        const rowStart = row.dataset.start;
        const rowEnd   = row.dataset.end;
        const matchStart = start === '' || rowStart.includes(start);
        const matchEnd   = end === ''   || rowEnd.includes(end);

        if (matchStart && matchEnd) {
            row.style.display = '';
            found++;
        } else {
            row.style.display = 'none';
        }
    });

    if ((start !== '' || end !== '') && found === 0) {
        area.innerHTML = `<div class="alert alert-warning mb-3"><i class="fas fa-exclamation-triangle me-2"></i>No routes found matching your search.</div>`;
    } else if (found > 0 && (start !== '' || end !== '')) {
        area.innerHTML = `<div class="alert alert-success mb-3"><i class="fas fa-check-circle me-2"></i>${found} route(s) found!</div>`;
    } else {
        area.innerHTML = '';
    }
}
</script>

@endsection