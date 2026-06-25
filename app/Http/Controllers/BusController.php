<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::latest()->paginate(10);
        return view('buses.index', compact('buses'));
    }

    public function create()
    {
        return view('buses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bus_number' => 'required|unique:buses',
            'bus_name' => 'required',
            'capacity' => 'required|integer',
            'status' => 'required',
        ]);

        Bus::create($request->all());
        return redirect()->route('buses.index')
            ->with('success', 'Bus added successfully!');
    }

    public function edit(Bus $bus)
    {
        return view('buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus)
    {
        $request->validate([
            'bus_number' => 'required|unique:buses,bus_number,'.$bus->id,
            'bus_name' => 'required',
            'capacity' => 'required|integer',
            'status' => 'required',
        ]);

        $bus->update($request->all());
        return redirect()->route('buses.index')
            ->with('success', 'Bus updated successfully!');
    }

    public function destroy(Bus $bus)
    {
        $bus->delete();
        return redirect()->route('buses.index')
            ->with('success', 'Bus deleted successfully!');
    }
}