<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;



class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized =  true;
        Config::$is3ds = true;
    }

    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Lo Masih Kosong');
        }

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

        return view('storefront.checkout', compact('cart', 'total'));
    }

    public function store(StoreCheckoutRequest $request)
    {
        $validated = $request->validated();

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang lo masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($validated, $cart) {
                $totalAmount = 0;
                $orderItemsData = [];

                foreach ($cart as $variantId => $item) {
                    $variant = ProductVariant::with('product')->lockForUpdate()->findOrFail($variantId);

                    if ($variant->stock < $item['qty']) {
                        throw new \Exception("Stok untuk {$variant->product->name} tidak mencukupi.");
                    }

                    $subtotal = $item['price'] * $item['qty'];
                    $totalAmount += $subtotal;

                    $orderItemsData[] = [
                        'product_variant_id' => $variant->id,
                        'product_name'       => $item['name'] ?? $variant->product->name,
                        'size'               => $variant->size,
                        'price'              => $item['price'],
                        'quantity'           => $item['qty'],
                    ];


                    $variant->decrement('stock', $item['qty']);
                }

                $orderNumber = 'NOIRV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

                $fullAddress = "{$validated['shipping_address']}, {$validated['city']} {$validated['postal_code']}";

                $order = Order::create([
                    'user_id'          => Auth::id(),
                    'order_number'     => $orderNumber,
                    'total_amount'     => $totalAmount,
                    'status'           => 'pending',
                    'shipping_name'    => $validated['recipient_name'],
                    'shipping_phone'   => $validated['recipient_phone'],
                    'shipping_address' => $fullAddress,
                ]);

                $order->items()->createMany($orderItemsData);

                $params = [
                    'transaction_details' => [
                        'order_id'     => $order->order_number,
                        'gross_amount' => (int) $order->total_amount,
                    ],
                    'customer_details' => [
                        'first_name' => $order->shipping_name,
                        'email'      => Auth::user()->email,
                        'phone'      => $order->shipping_phone,
                    ],
                ];


                $snapToken = Snap::getSnapToken($params);
                $order->update(['snap_token' => $snapToken]);

                session()->forget('cart');

                return $order;
            });

            return redirect()->route('order.show', $order);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items');

        return view('storefront.orders.show', compact('order'));
    }

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::with('items')->where('order_number', $request->order_id)->first();

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->transaction_status;

        DB::transaction(function () use ($order, $transactionStatus) {
            if (in_array($transactionStatus, ['capture', 'settlement'])) {
                $order->update([
                    'status' => 'paid',
                ]);
            } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny'])) {
                if ($order->status !== 'cancelled') {
                    $order->update([
                        'status' => 'cancelled',
                    ]);

                    foreach ($order->items as $item) {
                        ProductVariant::where('id', $item->product_variant_id)
                            ->increment('stock', $item->quantity);
                    }
                }
            }
        });

        return response()->json(['message' => 'Callback processed']);
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');

        $query = Order::where('user_id', Auth::id())
            ->with('items')
            ->latest();

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        
        $orders = $query->paginate(10)->withQueryString();

        return view('storefront.orders.index', compact('orders', 'status'));
    }
}
