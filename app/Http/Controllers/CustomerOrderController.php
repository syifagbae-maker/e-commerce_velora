<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    /** Daftar pesanan milik customer yang sedang login. */
    public function index()
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role && $user->role->name === 'customer',
            403,
            'Halaman pesanan hanya dapat diakses oleh Customer.'
        );

        $orders = DB::table('orders')
            ->where('user_id', $user->id)
            ->orderByDesc('ordered_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    /** Detail pesanan dan perkembangan statusnya. */
    public function show($id)
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->role && $user->role->name === 'customer',
            403,
            'Detail pesanan hanya dapat diakses oleh Customer.'
        );

        // Batasi berdasarkan user_id agar customer tidak dapat melihat pesanan orang lain.
        $order = DB::table('orders')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        abort_unless($order, 404);

        $items = DB::table('order_items')
            ->where('order_id', $order->id)
            ->orderBy('id')
            ->get();

        $payment = DB::table('payments')
            ->where('order_id', $order->id)
            ->latest('id')
            ->first();

        $shipment = DB::table('shipments')
            ->where('order_id', $order->id)
            ->latest('id')
            ->first();

        $histories = DB::table('order_status_histories')
            ->where('order_id', $order->id)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('store.orders.show', compact(
            'order', 'items', 'payment', 'shipment', 'histories'
        ));
    }
}
