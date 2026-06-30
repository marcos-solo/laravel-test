<?php

namespace App\Actions\TicketTier;

use App\Data\TicketTier\CreateTicketTierData;
use App\Models\TicketTier;

class CreateTicketTierAction
{
    public function execute(CreateTicketTierData $data): TicketTier
    {
        return TicketTier::create($this->payload($data));
    }

    private function payload(CreateTicketTierData $data): array
    {
        return $data->toArray();
    }
}
