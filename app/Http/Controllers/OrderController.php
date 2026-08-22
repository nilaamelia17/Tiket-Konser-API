<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::all();

        return response()->json($orders, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'nama_pembeli' => 'required',
            'email' => 'required|email',
            'quantity' => 'required|integer|min:1',
        ]);

        $ticket = Ticket::find($request->ticket_id);

        // Cek apakah kuota cukup/ ketersediaan
        if ($request->quantity > $ticket->kuota) {
            return response()->json([
                'message' => 'Kuota tiket tidak mencukupi'
            ], 422);
        }

        //itung total harga
        $totalHarga = $ticket->harga * $request->quantity;

        //buat order
        $order = Order::create([
        'user_id' => $request->user()->id,
        'ticket_id' => $request->ticket_id,
        'nama_pembeli' => $request->nama_pembeli,
        'email' => $request->email,
        'quantity' => $request->quantity,
        'total_harga' => $totalHarga,
    ]);

        // otomatis ngurangin kuota
        $ticket->decrement('kuota', $request->quantity);

       return response()->json([
            'message' => 'Order berhasil dibuat',
            'data' => $order
        ], 201);
    }

   public function myOrders(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('ticket.event')
            ->get();

        return response()->json([
            'message' => 'Data order berhasil diambil',
            'data' => $orders
        ], 200);
    }

   public function show(Request $request, $id)
    {
        $order = Order::with('ticket.event')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'message' => 'Data order berhasil diambil',
            'data' => $order
        ], 200);
    }

   public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $order = Order::where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        $ticket = Ticket::find($order->ticket_id);

        $selisih = $request->quantity - $order->quantity;

        if ($selisih > 0 && $selisih > $ticket->kuota) {
            return response()->json([
                'message' => 'Kuota tiket tidak mencukupi'
            ], 422);
        }

        $ticket->decrement('kuota', $selisih);

        $order->quantity = $request->quantity;
        $order->total_harga = $ticket->harga * $request->quantity;
        $order->save();

        return response()->json([
            'message' => 'Order berhasil diperbarui',
            'data' => $order
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        $ticket = Ticket::find($order->ticket_id);

        // Kembalikan kuota tiket
        $ticket->increment('kuota', $order->quantity);

        // Hapus order
        $order->delete();

        return response()->json([
            'message' => 'Order berhasil dibatalkan'
        ], 200);
    }
            
}