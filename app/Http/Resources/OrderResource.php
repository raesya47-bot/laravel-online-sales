<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'recipient_name' => $this->recipient_name,
            'phone' => $this->phone,
            'address' => $this->address,

            'shipping' => [
                'courier' => $this->shipping_courier,
                'service' => $this->shipping_service,
                'eta' => $this->shipping_eta,
                'cost' => (float) $this->shipping_cost,
            ],

            'subtotal' => (float) $this->subtotal,
            'grand_total' => (float) $this->grand_total,
            'status' => $this->status,
            'ordered_at' => $this->ordered_at?->toISOString(),

            'items' => OrderItemResource::collection(
                $this->whenLoaded('items')
            ),

            'customer' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),
        ];
    }
}
