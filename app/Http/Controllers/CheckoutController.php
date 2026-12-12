<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('details.menu')->firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $cart->load('details.menu');

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $total = $cart->details->sum(fn ($detail) => $detail->quantity * ($detail->menu?->price ?? 0));

        return view('landing.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:2000',
            'payment_method' => 'required|in:COD,Midtrans',
        ]);

        $cart = Cart::with('details.menu')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($cart->details->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        foreach ($cart->details as $detail) {
            if (!$detail->menu) {
                return redirect()->route('cart.index')->with('error', 'Ada menu yang sudah tidak tersedia.');
            }
        }

        if ($validated['payment_method'] === 'Midtrans' && !config('services.midtrans.server_key')) {
            return back()->withInput()->withErrors([
                'payment_method' => 'Midtrans belum dikonfigurasi. Isi MIDTRANS_SERVER_KEY pada file .env terlebih dahulu.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $cart) {
            $total = (int) $cart->details->sum(fn ($detail) => $detail->quantity * $detail->menu->price);
            $itemsSummary = $cart->details->map(fn ($detail) => $detail->menu->name.' x '.$detail->quantity)->implode(', ');

            $order = Order::create([
                'user_id' => Auth::id(),
                'courier_id' => null,
                'order_code' => 'FZ-'.strtoupper(Str::random(10)),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'items_summary' => $itemsSummary,
                'total_price' => $total,
                'payment_method' => $validated['payment_method'],
                'status' => $validated['payment_method'] === 'COD' ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran',
            ]);

            foreach ($cart->details as $detail) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $detail->menu_id,
                    'menu_name' => $detail->menu->name,
                    'price' => $detail->menu->price,
                    'quantity' => $detail->quantity,
                    'subtotal' => $detail->quantity * $detail->menu->price,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $validated['payment_method'],
                'status' => $validated['payment_method'] === 'COD' ? 'Bayar Saat Diterima' : 'Menunggu Pembayaran',
            ]);

            return $order;
        });

        if ($validated['payment_method'] === 'COD') {
            $cart->details()->delete();

            return redirect()->route('orders.index')->with('success', 'Pesanan COD berhasil dibuat.');
        }

        // Snap Redirect: token dibuat di backend menggunakan Server Key.
        $serverKey = config('services.midtrans.server_key');
        $baseUrl = config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';

        $itemDetails = $order->details->map(fn ($detail) => [
            'id' => (string) $detail->menu_id,
            'price' => (int) $detail->price,
            'quantity' => (int) $detail->quantity,
            'name' => Str::limit($detail->menu_name, 50, ''),
        ])->values()->all();

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_code,
                'gross_amount' => (int) $order->total_price,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->customer_name,
                'email' => Auth::user()->email,
                'phone' => $order->customer_phone,
                'shipping_address' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                    'address' => $order->customer_address,
                ],
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post($baseUrl.'/snap/v1/transactions', $payload);

            if (!$response->successful() || !$response->json('redirect_url') || !$response->json('token')) {
                Log::error('Midtrans Snap token creation failed', [
                    'order_code' => $order->order_code,
                    'http_status' => $response->status(),
                    'response' => $response->json(),
                ]);

                $order->payment()->update(['status' => 'Gagal Membuat Transaksi']);
                $order->update(['status' => 'Menunggu Pembayaran']);

                return redirect()->route('checkout.index')->withInput()->withErrors([
                    'payment_method' => 'Tidak dapat menghubungi Midtrans. Periksa konfigurasi Sandbox dan coba lagi.',
                ]);
            }

            $order->payment()->update([
                'snap_token' => $response->json('token'),
                'status' => 'Menunggu Pembayaran',
            ]);

            $cart->details()->delete();

            return redirect()->away($response->json('redirect_url'));
        } catch (\Throwable $exception) {
            Log::error('Midtrans connection error', [
                'order_code' => $order->order_code,
                'message' => $exception->getMessage(),
            ]);

            $order->payment()->update(['status' => 'Gagal Membuat Transaksi']);

            return redirect()->route('checkout.index')->withErrors([
                'payment_method' => 'Koneksi ke Midtrans gagal. Silakan coba kembali.',
            ]);
        }
    }

    /** Endpoint notifikasi server-to-server dari Midtrans. */
    public function notification(Request $request)
    {
        $notification = $request->all();
        $signatureSecret = config('services.midtrans.signature_key');

        if (!$signatureSecret) {
            Log::error('Midtrans signature secret is not configured.');
            return response()->json(['message' => 'Payment notification is not configured.'], 500);
        }

        $expectedSignature = hash('sha512',
            ($notification['order_id'] ?? '').
            ($notification['status_code'] ?? '').
            ($notification['gross_amount'] ?? '').
            $signatureSecret
        );

        if (!isset($notification['signature_key']) || !hash_equals($expectedSignature, $notification['signature_key'])) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $order = Order::where('order_code', $notification['order_id'] ?? '')->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        $transactionStatus = $notification['transaction_status'] ?? 'pending';
        $fraudStatus = $notification['fraud_status'] ?? null;

        if ($transactionStatus === 'capture' && $fraudStatus === 'challenge') {
            $paymentStatus = 'Menunggu Verifikasi';
            $orderStatus = 'Menunggu Pembayaran';
            $paidAt = null;
        } elseif (in_array($transactionStatus, ['capture', 'settlement'], true)) {
            $paymentStatus = 'Berhasil';
            $orderStatus = 'Menunggu Konfirmasi';
            $paidAt = now();
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'Menunggu Pembayaran';
            $orderStatus = 'Menunggu Pembayaran';
            $paidAt = null;
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            $paymentStatus = 'Gagal';
            $orderStatus = 'Pembayaran Gagal';
            $paidAt = null;
        } else {
            $paymentStatus = 'Menunggu Pembayaran';
            $orderStatus = $order->status;
            $paidAt = null;
        }

        DB::transaction(function () use ($order, $notification, $paymentStatus, $orderStatus, $paidAt, $transactionStatus, $fraudStatus) {
            $payment = $order->payment()->lockForUpdate()->first();
            $alreadyPaid = $payment && $payment->status === 'Berhasil';

            // Abaikan notifikasi lama yang berpotensi menurunkan status transaksi yang sudah lunas.
            if (!$alreadyPaid || $paymentStatus === 'Berhasil') {
                $order->payment()->updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'method' => 'Midtrans',
                        'status' => $paymentStatus,
                        'transaction_id' => $notification['transaction_id'] ?? null,
                        'payment_type' => $notification['payment_type'] ?? null,
                        'transaction_status' => $transactionStatus,
                        'fraud_status' => $fraudStatus,
                        'paid_at' => $paidAt,
                    ]
                );

                $order->update(['status' => $orderStatus]);
            }
        });

        return response()->json(['message' => 'Notification handled.']);
    }
}
