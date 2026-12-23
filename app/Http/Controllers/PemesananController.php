<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function store(Request $request)
    {
        // Memastikan pengguna sudah login.
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Hanya pelanggan yang boleh membuat pesanan.
        if ($user->role !== 'pelanggan' || !$user->is_active) {
            abort(403, 'Akun tidak memiliki akses untuk memesan.');
        }

        // Validasi data formulir pemesanan.
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'payment' => ['required', 'in:transfer,qris,cod'],
        ], [
            'product_id.required' => 'Produk tidak ditemukan.',
            'quantity.required' => 'Jumlah produk wajib diisi.',
            'quantity.min' => 'Jumlah produk minimal 1.',
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_phone.required' => 'Nomor telepon wajib diisi.',
            'customer_address.required' => 'Alamat wajib diisi.',
            'payment.required' => 'Silakan pilih metode pembayaran.',
            'payment.in' => 'Metode pembayaran tidak valid.',
        ]);

        $order = DB::transaction(function () use ($validated, $user) {

            // Mengunci data produk selama proses pemesanan.
            $product = DB::table('products')
                ->where('id', $validated['product_id'])
                ->lockForUpdate()
                ->first();

            // Memastikan produk tersedia.
            if (
                !$product ||
                !$product->is_available ||
                $product->stock < 1
            ) {
                throw ValidationException::withMessages([
                    'product_id' => 'Produk tidak tersedia atau stok habis.',
                ]);
            }

            // Memastikan jumlah pesanan tidak melebihi stok.
            if ($validated['quantity'] > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pesanan melebihi stok yang tersedia.',
                ]);
            }

            // Memastikan toko sudah disetujui Admin.
            $store = DB::table('stores')
                ->where('id', $product->store_id)
                ->where('status', 'approved')
                ->whereNull('deleted_at')
                ->first();

            if (!$store) {
                throw ValidationException::withMessages([
                    'product_id' => 'Toko tidak tersedia untuk menerima pesanan.',
                ]);
            }

            // Menghitung harga produk.
            $price = (float) $product->price;
            $quantity = (int) $validated['quantity'];

            $subtotal = $price * $quantity;

            // Mengambil ongkir dari database toko.
            $shippingCost = (float) ($store->shipping_fee ?? 0);

            $totalPrice = $subtotal + $shippingCost;

            // Membuat kode pesanan unik.
            do {
                $orderCode = 'DB-' . strtoupper(Str::random(10));
            } while (
                DB::table('orders')
                    ->where('order_code', $orderCode)
                    ->exists()
            );

            // Menyimpan pesanan pelanggan.
            $order = Order::create([
                'user_id' => $user->id,
                'store_id' => $store->id,
                'order_code' => $orderCode,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $user->email,
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment'],
                'total_price' => $totalPrice,
                'shipping_cost' => $shippingCost,
                'status' => 'menunggu',
            ]);

            // Menyimpan detail produk yang dipesan.
            OrderDetail::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->product_name,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
            ]);

            // Mengurangi stok produk.
            DB::table('products')
                ->where('id', $product->id)
                ->decrement('stock', $quantity);

            return $order;
        });

        // Mengarahkan pelanggan ke halaman cek status.
        return redirect()
            ->route('pelanggan.cek-status', [
                'kode' => $order->order_code,
            ])
            ->with(
                'success',
                'Pesanan berhasil dibuat. Simpan kode pesanan kamu.'
            );
    }
}