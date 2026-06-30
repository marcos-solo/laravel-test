<?php

namespace App\Data\TicketTier;

use Illuminate\Validation\Rule;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;
use Spatie\LaravelData\Support\Validation\ValidationContext;

class UpdateTicketTierData extends Data
{
    public function __construct(
        public Optional|int $event_id,
        public Optional|string $name,
        public Optional|string $price,
        public Optional|int $quantity,
        public Optional|array|null $sales_channels,
        public Optional|bool $is_published,
        public Optional|bool $is_active,
    ) {
    }

    public static function rules(ValidationContext $context): array
    {
        $routeTier = request()->route('ticket_tier');
        $eventId = $context->payload['event_id'] ?? $routeTier?->event_id;

        return [
            'event_id' => ['sometimes', 'exists:events,id'],
            'name' => [
                'sometimes',
                'string',
                Rule::unique('ticket_tiers')
                    ->where(fn ($query) => $query->where('event_id', $eventId))
                    ->ignore($routeTier?->id),
            ],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'sales_channels' => ['sometimes', 'nullable', 'array'],
            'sales_channels.*' => ['string', 'in:web,box_office'],
            'is_published' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
