<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        $products = Product::active()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = collect();
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (!$product) {
                continue;
            }

            $quantity = (int) $quantity;
            $lineTotal = (float) $product->price * $quantity;
            $subtotal += $lineTotal;

            $items->push(compact(
                'product',
                'quantity',
                'lineTotal'
            ));
        }

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Produk tidak tersedia.');
        }

        $shippingServices = ShippingService::where('is_active', true)
            ->orderBy('courier')
            ->get();

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'shippingServices'
        ));
    }

    public function store(CheckoutRequest $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja kosong.');
        }

        $data = $request->validated();

        $order = DB::transaction(function () use ($cart, $data, $request) {

            $shipping = ShippingService::whereKey(
                $data['shipping_service_id']
            )
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$shipping) {
                throw ValidationException::withMessages([
                    'shipping_service_id' => 'Layanan ekspedisi tidak tersedia.'
                ]);
            }

            $products = Product::whereIn('id', array_keys($cart))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada produk yang sudah tidak tersedia.'
                ]);
            }

            $subtotal = 0;

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $quantity = (int) $quantity;

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Produk tidak tersedia.'
                    ]);
                }

                if ($quantity < 1 || $quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi."
                    ]);
                }

                $subtotal += (float) $product->price * $quantity;
            }

            $subtotal = round($subtotal, 2);
            $shippingCost = (float) $shipping->cost;

            $order = Order::create([
                'code' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'user_id' => $request->user()->id,
                'shipping_service_id' => $shipping->id,
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'shipping_courier' => $shipping->courier,
                'shipping_service' => $shipping->service,
                'shipping_eta' => $shipping->eta,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'grand_total' => $subtotal + $shippingCost,
                'status' => 'pending',
                'ordered_at' => now(),
            ]);

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $quantity = (int) $quantity;
                $price = (float) $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $price * $quantity,
                ]);

                $product->decrement('stock', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'OUT',
                    'quantity' => $quantity,
                    'unit_cost' => $price,
                    'reference' => $order->code,
                    'note' => 'Penjualan melalui checkout',
                    'movement_at' => now(),
                ]);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Checkout berhasil!');
    }
}
