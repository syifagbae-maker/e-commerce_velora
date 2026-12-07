<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    /**
     * Menampilkan daftar pembayaran.
     */
    public function index(Request $request)
    {
        $query = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'payments.*',
                'orders.order_number',
                'orders.recipient_name',
                'users.name as customer_name'
            );

        // Pencarian pembayaran
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('payments.transaction_id', 'like', "%{$search}%")
                    ->orWhere('orders.recipient_name', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {
            $query->where('payments.payment_status', $request->status);
        }

        $payments = $query
            ->orderByDesc('payments.created_at')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan pembayaran
        $totalPayments = DB::table('payments')->count();

        $pendingPayments = DB::table('payments')
            ->where('payment_status', 'pending')
            ->count();

        $paidPayments = DB::table('payments')
            ->where('payment_status', 'paid')
            ->count();

        $failedPayments = DB::table('payments')
            ->where('payment_status', 'failed')
            ->count();

        return view('admin.payments.index', compact(
            'payments',
            'totalPayments',
            'pendingPayments',
            'paidPayments',
            'failedPayments'
        ));
    }

    /**
     * Menampilkan detail pembayaran.
     */
    public function show($id)
    {
        $payment = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'payments.*',
                'orders.order_number',
                'orders.user_id',
                'orders.recipient_name',
                'orders.recipient_phone',
                'orders.shipping_address',
                'orders.total_amount',
                'orders.order_status',
                'orders.payment_status as order_payment_status',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->where('payments.id', $id)
            ->first();

        abort_if(!$payment, 404);

        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Memperbarui status pembayaran.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_status' => [
                'required',
                Rule::in([
                    'pending',
                    'paid',
                    'failed',
                    'refunded',
                ]),
            ],
        ]);

        $payment = DB::table('payments')
            ->where('id', $id)
            ->first();

        abort_if(!$payment, 404);

        DB::transaction(function () use ($payment, $validated) {
            DB::table('payments')
                ->where('id', $payment->id)
                ->update([
                    'payment_status' => $validated['payment_status'],
                    'paid_at' => $validated['payment_status'] === 'paid'
                        ? ($payment->paid_at ?? now())
                        : $payment->paid_at,
                    'updated_at' => now(),
                ]);

            DB::table('orders')
                ->where('id', $payment->order_id)
                ->update([
                    'payment_status' => $validated['payment_status'],
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.payments.show', $id)
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}
