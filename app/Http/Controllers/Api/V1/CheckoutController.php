<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CheckoutApiRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(CheckoutApiRequest $request): JsonResponse
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data, $request) {

            $shipping = ShippingService::query()
                ->whereKey($data['shipping_service_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $shipping) {
                throw ValidationException::withMessages([
                    'shipping_service_id' => 'Layanan pengiriman tidak tersedia.',
                ]);
            }

            $productIds = collect($data['items'])
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $productIds->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Ada produk yang tidak ditemukan.',
                ]);
            }

            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $quantity = (int) $item['quantity'];

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak tersedia.',
                    ]);
                }

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi.",
                    ]);
                }

                $subtotal += round((float) $product->price * $quantity, 2);
            }

            $subtotal = round($subtotal, 2);
            $shippingCost = (float) $shipping->cost;

            $order = Order::create([
                'code' => 'ORD-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(4)),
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

            foreach ($data['items'] as $item) {
                $product = $products->get((int) $item['product_id']);
                $quantity = (int) $item['quantity'];
                $price = (float) $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => round($price * $quantity, 2),
                ]);

                $product->decrement('stock', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'OUT',
                    'quantity' => $quantity,
                    'unit_cost' => $price,
                    'reference' => $order->code,
                    'note' => 'Penjualan melalui checkout API',
                    'movement_at' => now(),
                ]);
            }

            return $order->load(['items', 'user']);
        });

        return response()->json([
            'message' => 'Checkout API berhasil.',
            'data' => new OrderResource($order),
        ], 201);
    }
}
