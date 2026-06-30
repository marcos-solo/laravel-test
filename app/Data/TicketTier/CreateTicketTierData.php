<?php

namespace App\Data\TicketTier;

use Illuminate\Validation\Rule;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Support\Validation\ValidationContext;

class CreateTicketTierData extends Data
{
    public function __construct(
        public int $event_id,
        public string $name,
        public string $price,
        public int $quantity,
        public ?array $sales_channels = null,
        public bool $is_published = false,
        public bool $is_active = true,
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        return [
            'event_id' => ['required', 'exists:events,id'],
            'name' => [
                'required',
                'string',
                Rule::unique('ticket_tiers')->where(fn ($query) => $query->where(
                    'event_id',
                    $context->payload['event_id'] ?? request('event_id')
                )),
            ],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
            'sales_channels' => ['nullable', 'array'],
            'sales_channels.*' => ['string', 'in:web,box_office'],
            'is_published' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
