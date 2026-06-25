<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FaqController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\StaffController;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/buses', [BusController::class, 'index'])->name('buses.index');
    Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/find-route', function () {
        $routes = \App\Models\Route::where('status', 'active')->get();
        return view('find-route', compact('routes'));
    })->name('find-route');

    Route::get('/ticket-checker', function () {
        $routes = \App\Models\Route::where('status', 'active')->get();
        return view('ticket-checker', compact('routes'));
    })->name('ticket.checker');

    Route::get('/api/tickets-by-route/{routeId}', function ($routeId) {
        $tickets = \App\Models\Ticket::with('bus')
            ->where('route_id', $routeId)
            ->where('status', 'active')
            ->get()
            ->map(function ($t) {
                return [
                    'ticket_type' => ucfirst($t->ticket_type),
                    'bus_name'    => $t->bus->bus_name,
                    'bus_number'  => $t->bus->bus_number,
                    'price'       => number_format($t->price, 2),
                ];
            });
        return response()->json($tickets);
    })->name('api.tickets');

    Route::get('/bus-timings', function () {
        $routes = \App\Models\Route::where('status', 'active')
            ->whereNotNull('departure_time')
            ->get();
        return view('bus-timings', compact('routes'));
    })->name('bus.timings');

    Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/buses/create', [BusController::class, 'create'])->name('buses.create');
    Route::post('/buses', [BusController::class, 'store'])->name('buses.store');
    Route::get('/buses/{bus}/edit', [BusController::class, 'edit'])->name('buses.edit');
    Route::put('/buses/{bus}', [BusController::class, 'update'])->name('buses.update');
    Route::delete('/buses/{bus}', [BusController::class, 'destroy'])->name('buses.destroy');

    Route::get('/routes/create', [RouteController::class, 'create'])->name('routes.create');
    Route::post('/routes', [RouteController::class, 'store'])->name('routes.store');
    Route::get('/routes/{route}/edit', [RouteController::class, 'edit'])->name('routes.edit');
    Route::put('/routes/{route}', [RouteController::class, 'update'])->name('routes.update');
    Route::delete('/routes/{route}', [RouteController::class, 'destroy'])->name('routes.destroy');

    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}/edit', [TicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');

    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    Route::post('/faqs/{faq}/answer', [FaqController::class, 'answer'])->name('faqs.answer');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');
});

require __DIR__.'/auth.php';