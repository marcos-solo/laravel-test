<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\EventResource;

class TicketTierResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'event_id' => $this->whenHas('event_id', $this->event_id),
            'name' => $this->whenHas('name', $this->name),
            'price' => $this->whenHas('price', $this->price),
            'quantity' => $this->whenHas('quantity', $this->quantity),
            'sales_channels' => $this->whenHas('sales_channels', $this->sales_channels),
            'is_published' => $this->whenHas('is_published', $this->is_published),
            'is_active' => $this->whenHas('is_active', $this->is_active),
            'created_at' => $this->whenHas('created_at', $this->created_at),
            'updated_at' => $this->whenHas('updated_at', $this->updated_at),
            'deleted_at' => $this->whenHas('deleted_at', $this->deleted_at),
            'event' => new EventResource($this->whenLoaded('event')),
        ];
    }
}
