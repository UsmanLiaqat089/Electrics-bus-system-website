<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Bus;
use App\Models\Route as BusRoute;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with(['route', 'bus'])->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $routes = BusRoute::where('status', 'active')->get();
        $buses = Bus::where('status', 'active')->get();
        return view('tickets.create', compact('routes', 'buses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'price' => 'required|numeric',
            'ticket_type' => 'required',
            'status' => 'required',
        ]);

        Ticket::create($request->all());
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket added successfully!');
    }

    public function edit(Ticket $ticket)
    {
        $routes = BusRoute::where('status', 'active')->get();
        $buses = Bus::where('status', 'active')->get();
        return view('tickets.edit', compact('ticket', 'routes', 'buses'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'price' => 'required|numeric',
            'ticket_type' => 'required',
            'status' => 'required',
        ]);

        $ticket->update($request->all());
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket updated successfully!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')
            ->with('success', 'Ticket deleted successfully!');
    }
}