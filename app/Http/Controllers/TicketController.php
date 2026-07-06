<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function indexAdmin()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $tickets = Ticket::with('user')->get();
        $spareparts = Sparepart::all();
        return view('admin.tickets.index', compact('tickets', 'spareparts'));
    }

    public function index()
    {
        $user = Auth::user();
        $tickets = $user->tickets;
        return view('pelanggan.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('pelanggan.tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'photo' => 'nullable|image|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('tickets', 'public');
        }

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'description' => $request->description,
            'photo_path' => $path,
            'status' => 'Pengecekan'
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\NewTicketNotification($ticket));

        // Notify pelanggan (konfirmasi tiket berhasil dibuat)
        Auth::user()->notify(new \App\Notifications\TicketCreatedConfirmationNotification($ticket));

        return redirect()->route('tickets.index')->with('success', 'Tiket servis berhasil dibuat');
    }

    public function update(Request $request, Ticket $ticket)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Pengecekan,Sedang Diperbaiki,Siap Diambil,Selesai',
            'service_fee' => 'nullable|numeric',
            'spareparts' => 'nullable|array'
        ]);

        $oldSparepartIds = $ticket->spareparts_used ? array_column($ticket->spareparts_used, 'id') : [];
        $newSparepartIds = $request->spareparts ?? [];

        // Validate stock for newly added spare parts
        foreach ($newSparepartIds as $spId) {
            if (!in_array($spId, $oldSparepartIds)) {
                $sp = Sparepart::find($spId);
                if ($sp && $sp->stock <= 0) {
                    return back()->with('error', "Stok untuk sparepart '{$sp->name}' telah habis.");
                }
            }
        }

        // Process decrement for newly added spare parts
        foreach ($newSparepartIds as $spId) {
            if (!in_array($spId, $oldSparepartIds)) {
                $sp = Sparepart::find($spId);
                if ($sp) {
                    $sp->decrement('stock');
                }
            }
        }

        // Process increment (restoring stock) for removed spare parts
        foreach ($oldSparepartIds as $spId) {
            if (!in_array($spId, $newSparepartIds)) {
                $sp = Sparepart::find($spId);
                if ($sp) {
                    $sp->increment('stock');
                }
            }
        }

        $sparepartsUsed = [];
        $totalSparepartCost = 0;

        foreach ($newSparepartIds as $spId) {
            $sp = Sparepart::find($spId);
            if ($sp) {
                $sparepartsUsed[] = [
                    'id' => $sp->id,
                    'name' => $sp->name,
                    'price' => $sp->price
                ];
                $totalSparepartCost += $sp->price;
            }
        }

        $serviceFee = $request->service_fee ?? 0;
        $grandTotal = $serviceFee + $totalSparepartCost;

        $oldStatus = $ticket->status;

        $ticket->update([
            'status' => $request->status,
            'service_fee' => $serviceFee,
            'spareparts_used' => $sparepartsUsed,
            'grand_total' => $grandTotal
        ]);

        if ($oldStatus != $request->status) {
            $ticket->user->notify(new \App\Notifications\TicketStatusUpdatedNotification($ticket));
        }

        return back()->with('success', 'Tiket berhasil diupdate');
    }

    public function pdf(Ticket $ticket)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $ticket->user_id !== $user->id) {
            abort(403);
        }
        $pdf = app('dompdf.wrapper')->loadView('admin.tickets.pdf', compact('ticket'));
        return $pdf->download('Nota_Servis_' . $ticket->id . '.pdf');
    }

    public function warranty(Ticket $ticket)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && $ticket->user_id !== $user->id) {
            abort(403);
        }
        $pdf = app('dompdf.wrapper')->loadView('admin.tickets.warranty', compact('ticket'));
        return $pdf->download('Kartu_Garansi_' . $ticket->id . '.pdf');
    }
}
