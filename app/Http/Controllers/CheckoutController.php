<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout.
     */
    public function index()
    {
        $user = Auth::user();

        // Checkout hanya untuk customer.
        abort_unless(
            $user && $user->role && $user->role->name === 'customer',
            403,
            'Checkout hanya dapat diakses oleh Customer.'
        );

        // Ambil keranjang milik customer.
        $cart = DB::table('carts')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        // Ambil produk dan varian dari database.
        $cartItems = DB::table('cart_items as ci')
            ->join(
                'product_variants as pv',
                'pv.id',
                '=',
                'ci.product_variant_id'
            )
            ->join(
                'products as p',
                'p.id',
                '=',
                'pv.product_id'
            )
            ->where('ci.cart_id', $cart->id)
            ->where('pv.is_active', 1)
            ->select([
                'ci.id as cart_item_id',
                'ci.product_variant_id',
                'ci.quantity',
                'pv.product_id',
                'pv.variant_name',
                'pv.sku',
                'pv.price as unit_price',
                'pv.stock',
                'p.name',
            ])
            ->orderBy('ci.id', 'asc')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        // Periksa stok sebelum halaman checkout ditampilkan.
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->stock) {
                return redirect()
                    ->route('cart.index')
                    ->with(
                        'error',
                        'Stok ' . $item->name . ' tidak mencukupi.'
                    );
            }
        }

        // Hitung subtotal.
        $subtotal = $cartItems->sum(function ($item) {
            return (float) $item->unit_price
                * (int) $item->quantity;
        });

        // Ambil alamat yang sudah tersimpan.
        $addresses = DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return view('store.checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'addresses' => $addresses,
        ]);
    }


    /**
     * Memproses checkout dan menyimpan pesanan.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Pastikan hanya customer yang dapat membuat pesanan.
        abort_unless(
            $user && $user->role && $user->role->name === 'customer',
            403,
            'Checkout hanya dapat dilakukan oleh Customer.'
        );

        /*
         * Validasi form checkout.
         *
         * Customer boleh memilih alamat tersimpan
         * atau mengisi alamat baru.
         */
        $validated = $request->validate([
            'address_id' => [
                'nullable',
                'integer',
            ],

            'new_recipient_name' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:150',
            ],

            'new_phone' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:30',
            ],

            'new_province' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_city' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_district' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_postal_code' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:20',
            ],

            'new_full_address' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:1000',
            ],

            'courier' => [
                'required',
                'string',
                'max:100',
            ],

            'service' => [
                'required',
                'string',
                'max:100',
            ],

            'payment_method' => [
                'required',
                'string',
                'max:100',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'address_id.integer' => 'Pilihan alamat tidak valid.',
            'new_recipient_name.required_without' => 'Nama penerima wajib diisi.',
            'new_phone.required_without' => 'Nomor telepon wajib diisi.',
            'new_province.required_without' => 'Provinsi wajib diisi.',
            'new_city.required_without' => 'Kota atau kabupaten wajib diisi.',
            'new_district.required_without' => 'Kecamatan wajib diisi.',
            'new_postal_code.required_without' => 'Kode pos wajib diisi.',
            'new_full_address.required_without' => 'Alamat lengkap wajib diisi.',
            'courier.required' => 'Silakan pilih kurir.',
            'service.required' => 'Silakan pilih layanan pengiriman.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
        ]);

        // Biaya pengiriman sementara.
        // Nanti bisa dihubungkan ke perhitungan ongkir kurir.
        $shippingCost = 10000;

        /*
         * Seluruh proses pesanan dilakukan dalam transaksi.
         * Jika ada proses gagal, perubahan database dibatalkan.
         */
        $orderId = DB::transaction(function () use (
            $user,
            $validated,
            $shippingCost
        ) {
            /*
             * 1. Ambil dan kunci keranjang customer.
             */
            $cart = DB::table('carts')
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kamu kosong.',
                ]);
            }

            /*
             * 2. Tentukan alamat pengiriman.
             */
            if (!empty($validated['address_id'])) {
                // Pastikan alamat benar-benar milik customer.
                $address = DB::table('user_addresses')
                    ->where('id', $validated['address_id'])
                    ->where('user_id', $user->id)
                    ->first();

                if (!$address) {
                    throw ValidationException::withMessages([
                        'address_id' => 'Alamat pengiriman tidak valid.',
                    ]);
                }
            } else {
                // Simpan alamat baru ke database.
                $hasAddress = DB::table('user_addresses')
                    ->where('user_id', $user->id)
                    ->exists();

                $addressId = DB::table('user_addresses')->insertGetId([
                    'user_id' => $user->id,
                    'recipient_name' => $validated['new_recipient_name'],
                    'phone' => $validated['new_phone'],
                    'province' => $validated['new_province'],
                    'city' => $validated['new_city'],
                    'district' => $validated['new_district'],
                    'postal_code' => $validated['new_postal_code'],
                    'full_address' => $validated['new_full_address'],
                    'is_default' => $hasAddress ? 0 : 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $address = DB::table('user_addresses')
                    ->where('id', $addressId)
                    ->where('user_id', $user->id)
                    ->first();
            }

            /*
             * 3. Ambil produk di keranjang.
             * Kunci data varian agar stok tidak berubah
             * bersamaan dengan proses checkout lainnya.
             */
            $cartItems = DB::table('cart_items as ci')
                ->join(
                    'product_variants as pv',
                    'pv.id',
                    '=',
                    'ci.product_variant_id'
                )
                ->join(
                    'products as p',
                    'p.id',
                    '=',
                    'pv.product_id'
                )
                ->where('ci.cart_id', $cart->id)
                ->where('pv.is_active', 1)
                ->select([
                    'ci.id as cart_item_id',
                    'ci.product_variant_id',
                    'ci.quantity',
                    'pv.product_id',
                    'pv.variant_name',
                    'pv.sku',
                    'pv.price',
                    'pv.stock',
                    'p.name',
                ])
                ->orderBy('ci.id')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kamu masih kosong.',
                ]);
            }

            /*
             * 4. Validasi stok dan hitung subtotal.
             */
            $subtotal = 0;

            foreach ($cartItems as $item) {
                if ($item->quantity < 1) {
                    throw ValidationException::withMessages([
                        'cart' => 'Jumlah produk tidak valid.',
                    ]);
                }

                if ($item->quantity > $item->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk '
                            . $item->name
                            . ' tidak mencukupi.',
                    ]);
                }

                $subtotal +=
                    (float) $item->price
                    * (int) $item->quantity;
            }

            $discountAmount = 0;
            $totalAmount = $subtotal
                - $discountAmount
                + $shippingCost;

            /*
             * 5. Buat nomor pesanan unik.
             */
            do {
                $orderNumber = 'VLR-'
                    . now()->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));

                $orderExists = DB::table('orders')
                    ->where('order_number', $orderNumber)
                    ->exists();
            } while ($orderExists);

            /*
             * 6. Simpan pesanan utama.
             */
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $user->id,
                'coupon_id' => null,
                'order_number' => $orderNumber,

                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->phone,

                'shipping_address' => implode(', ', array_filter([
                    $address->full_address,
                    $address->district,
                    $address->city,
                    $address->province,
                    $address->postal_code,
                ])),

                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,

                'order_status' => 'processing',
                'payment_status' => 'pending',
                'notes' => $validated['notes'] ?? null,

                'ordered_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
             * 7. Simpan detail produk pesanan
             * dan kurangi stok masing-masing varian.
             */
            foreach ($cartItems as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->name,
                    'variant_name' => $item->variant_name,
                    'sku' => $item->sku,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => (float) $item->price
                        * (int) $item->quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('product_variants')
                    ->where('id', $item->product_variant_id)
                    ->decrement('stock', $item->quantity);
            }

            /*
             * 8. Simpan data pembayaran.
             *
             * Status pending karena belum ada
             * koneksi payment gateway otomatis.
             */
            DB::table('payments')->insert([
                'order_id' => $orderId,
                'payment_gateway' => 'manual',
                'payment_method' => $validated['payment_method'],
                'transaction_id' => null,
                'amount' => $totalAmount,
                'payment_status' => 'pending',
                'payment_url' => null,
                'paid_at' => null,
                'gateway_response' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
             * 9. Simpan informasi pengiriman.
             */
            DB::table('shipments')->insert([
                'order_id' => $orderId,
                'courier' => $validated['courier'],
                'service' => $validated['service'],
                'tracking_number' => null,
                'shipping_status' => 'waiting',
                'shipped_at' => null,
                'delivered_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            /*
             * 10. Catat riwayat status pesanan.
             */
            DB::table('order_status_histories')->insert([
                'order_id' => $orderId,
                'user_id' => $user->id,
                'status' => 'processing',
                'note' => 'Pesanan berhasil dibuat oleh customer.',
                'created_at' => now(),
            ]);

            // Simpan notifikasi agar muncul di ikon lonceng customer.
            DB::table('notifications')->insert([
                'user_id' => $user->id,
                'title' => 'Pesanan berhasil dibuat',
                'message' => 'Pesanan ' . $orderNumber . ' berhasil dibuat. Total pembayaran Rp '
                    . number_format($totalAmount, 0, ',', '.')
                    . '. Status pesanan: menunggu proses.',
                'type' => 'order',
                'is_read' => 0,
                'read_at' => null,
                'created_at' => now(),
            ]);

            /*
             * 11. Kosongkan keranjang setelah pesanan
             * berhasil tersimpan.
             */
            DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->delete();

            return $orderId;
        });

        /*
         * 12. Tampilkan pesan berhasil.
         */
        $orderNumber = DB::table('orders')
            ->where('id', $orderId)
            ->value('order_number');

        return redirect()
            ->route('customer.orders.show', $orderId)
            ->with(
                'success',
                'Pesanan berhasil dibuat! Nomor pesanan kamu: ' . $orderNumber
            );
    }
}
