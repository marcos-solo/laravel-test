<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->whenHas('name', $this->name),
            'created_at' => $this->whenHas('created_at', $this->created_at),
            'updated_at' => $this->whenHas('updated_at', $this->updated_at),
        ];
    }
}
