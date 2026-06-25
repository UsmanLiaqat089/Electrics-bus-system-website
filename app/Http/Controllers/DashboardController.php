<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Route;
use App\Models\Ticket;
use App\Models\Staff;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuses = Bus::count();
        $totalRoutes = Route::count();
        $totalTickets = Ticket::count();
        $totalStaff = Staff::count();

        return view('dashboard', compact(
            'totalBuses',
            'totalRoutes', 
            'totalTickets',
            'totalStaff'
        ));
    }
}