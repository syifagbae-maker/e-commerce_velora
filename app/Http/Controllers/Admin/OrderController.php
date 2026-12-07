<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan.
     */
    public function index(Request $request)
    {
        $query = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.*',
                'users.name as customer_name'
            );

        // Pencarian nomor pesanan atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('orders.recipient_name', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where('orders.order_status', $request->status);
        }

        $orders = $query
            ->orderByDesc('orders.created_at')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan pesanan
        $totalOrders = DB::table('orders')->count();

        $pendingOrders = DB::table('orders')
            ->where('order_status', 'pending')
            ->count();

        $completedOrders = DB::table('orders')
            ->where('order_status', 'delivered')
            ->count();

        $cancelledOrders = DB::table('orders')
            ->where('order_status', 'cancelled')
            ->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($id)
    {
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.*',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->where('orders.id', $id)
            ->first();

        abort_if(!$order, 404);

        $orderItems = DB::table('order_items')
            ->where('order_id', $id)
            ->get();

        $payment = DB::table('payments')
            ->where('order_id', $id)
            ->orderByDesc('id')
            ->first();

        $shipment = DB::table('shipments')
            ->where('order_id', $id)
            ->orderByDesc('id')
            ->first();

        $returnRequests = DB::table('return_requests')
            ->where('order_id', $id)
            ->orderByDesc('id')
            ->get();

        return view('admin.orders.show', compact(
            'order',
            'orderItems',
            'payment',
            'shipment',
            'returnRequests'
        ));
    }

    /**
     * Mengubah status pesanan.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => [
                'required',
                Rule::in([
                    'pending',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                ]),
            ],
        ]);

        $order = DB::table('orders')
            ->where('id', $id)
            ->first();

        abort_if(!$order, 404);

        DB::table('orders')
            ->where('id', $id)
            ->update([
                'order_status' => $validated['order_status'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.orders.show', $id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
