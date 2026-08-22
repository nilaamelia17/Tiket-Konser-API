<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();

        return response()->json($tickets, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kuota' => 'required|integer|min:1',
        ]);

        $ticket = Ticket::create([
            'event_id' => $request->event_id,
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kuota' => $request->kuota,
        ]);

        return response()->json($ticket, 201);
    }

    public function byEvent($id)
    {
        $tickets = Ticket::where('event_id', $id)->get();

        return response()->json($tickets, 200);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'kuota' => 'required|integer|min:0',
        ]);

        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket tidak ditemukan'
            ], 404);
        }

        $ticket->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kuota' => $request->kuota,
        ]);

        return response()->json($ticket, 200);
    }

    public function destroy($id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket tidak ditemukan'
            ], 404);
        }

        $ticket->delete();

        return response()->json([
            'message' => 'Ticket berhasil dihapus'
        ], 200);
    }
}