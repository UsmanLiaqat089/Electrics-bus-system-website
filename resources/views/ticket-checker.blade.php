@extends('layouts.main')

@section('page-title', 'Ticket Price Checker')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-ticket-alt me-2"></i>Live Ticket Price Checker</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4" style="font-size:14px;">
                    Select a route below to instantly see available ticket prices — no page reload needed!
                </p>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Select Route</label>
                    <select id="routeSelect" class="form-select form-select-lg">
                        <option value="">-- Choose a Route --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">
                                {{ $route->route_name }} ({{ $route->start_point }} → {{ $route->end_point }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Loading Spinner -->
                <div id="loadingSpinner" class="text-center py-3" style="display:none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2" style="font-size:13px;">Fetching ticket prices...</p>
                </div>

                <!-- Results -->
                <div id="ticketResults" style="display:none;">
                    <hr>
                    <h6 class="fw-bold mb-3"><i class="fas fa-tags me-2 text-primary"></i>Available Ticket Prices</h6>
                    <div id="ticketCards" class="row g-3"></div>
                </div>

                <!-- No Results -->
                <div id="noResults" style="display:none;" class="text-center py-4">
                    <i class="fas fa-exclamation-circle fa-2x text-warning mb-2 d-block"></i>
                    <p class="text-muted">No ticket prices found for this route.</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('routeSelect').addEventListener('change', function() {
    const routeId = this.value;

    // Reset
    document.getElementById('ticketResults').style.display = 'none';
    document.getElementById('noResults').style.display = 'none';
    document.getElementById('ticketCards').innerHTML = '';

    if (!routeId) return;

    // Show spinner
    document.getElementById('loadingSpinner').style.display = 'block';

    // AJAX call
    fetch(`/api/tickets-by-route/${routeId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(tickets => {
        document.getElementById('loadingSpinner').style.display = 'none';

        if (tickets.length === 0) {
            document.getElementById('noResults').style.display = 'block';
            return;
        }

        const colors = {
            'Standard':       { bg: '#e8f0fe', color: '#1a73e8', icon: 'fa-ticket-alt' },
            'Student':        { bg: '#e6f4ea', color: '#1e8e3e', icon: 'fa-user-graduate' },
            'Senior Citizen': { bg: '#fce8e6', color: '#d93025', icon: 'fa-user-clock' },
            'Monthly Pass':   { bg: '#fff3cd', color: '#856404', icon: 'fa-calendar-alt' },
        };

        let html = '';
        tickets.forEach(ticket => {
            const style = colors[ticket.ticket_type] || { bg: '#f0f2f5', color: '#333', icon: 'fa-ticket-alt' };
            html += `
                <div class="col-md-6">
                    <div style="background:${style.bg}; border-radius:12px; padding:20px;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span style="color:${style.color}; font-weight:700; font-size:14px;">
                                <i class="fas ${style.icon} me-2"></i>${ticket.ticket_type}
                            </span>
                            <span style="background:white; color:${style.color}; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                PKR ${ticket.price}
                            </span>
                        </div>
                        <div style="font-size:13px; color:#555;">
                            <i class="fas fa-bus me-1"></i>${ticket.bus_name} (${ticket.bus_number})
                        </div>
                    </div>
                </div>
            `;
        });

        document.getElementById('ticketCards').innerHTML = html;
        document.getElementById('ticketResults').style.display = 'block';
    })
    .catch(error => {
        document.getElementById('loadingSpinner').style.display = 'none';
        document.getElementById('ticketCards').innerHTML = `
            <div class="col-12">
                <div class="alert alert-danger">Error fetching ticket prices. Please try again.</div>
            </div>`;
        document.getElementById('ticketResults').style.display = 'block';
    });
});
</script>

@endsection