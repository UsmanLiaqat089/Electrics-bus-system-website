<?php

namespace App\Http\Controllers;

use App\Models\Route as BusRoute;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function index()
    {
        $routes = BusRoute::latest()->paginate(10);
        return view('routes.index', compact('routes'));
    }

    public function create()
    {
        return view('routes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_name'     => 'required',
            'start_point'    => 'required',
            'end_point'      => 'required',
            'distance'       => 'required|numeric',
            'departure_time' => 'nullable',
            'arrival_time'   => 'nullable',
            'status'         => 'required',
        ]);

        BusRoute::create($request->all());
        return redirect()->route('routes.index')->with('success', 'Route added successfully!');
    }

    public function edit(BusRoute $route)
    {
        return view('routes.edit', compact('route'));
    }

    public function update(Request $request, BusRoute $route)
    {
        $request->validate([
            'route_name'     => 'required',
            'start_point'    => 'required',
            'end_point'      => 'required',
            'distance'       => 'required|numeric',
            'departure_time' => 'nullable',
            'arrival_time'   => 'nullable',
            'status'         => 'required',
        ]);

        $route->update($request->all());
        return redirect()->route('routes.index')->with('success', 'Route updated successfully!');
    }

    public function destroy(BusRoute $route)
    {
        $route->tickets()->delete();
        $route->delete();
        return redirect()->route('routes.index')->with('success', 'Route deleted successfully!');
    }
}