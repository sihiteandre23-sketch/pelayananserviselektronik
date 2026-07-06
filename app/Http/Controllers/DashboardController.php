<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $totalCustomers = \App\Models\User::where('role', 'pelanggan')->count();
            $totalTickets = Ticket::count();
            $inProcess = Ticket::whereIn('status', ['Pengecekan', 'Sedang Diperbaiki'])->count();
            $completed = Ticket::where('status', 'Selesai')->count();
            $totalRevenue = Ticket::where('status', 'Selesai')->sum('grand_total');

            return view('admin.dashboard', compact('totalCustomers', 'totalTickets', 'inProcess', 'completed', 'totalRevenue'));
        }
        
        $ticketsQuery = $user->tickets();
        $totalTickets = (clone $ticketsQuery)->count();
        $inProgress = (clone $ticketsQuery)->whereIn('status', ['Pengecekan', 'Sedang Diperbaiki'])->count();
        $readyForPickup = (clone $ticketsQuery)->where('status', 'Siap Diambil')->count();

        return view('pelanggan.dashboard', compact('totalTickets', 'inProgress', 'readyForPickup'));
    }
}

