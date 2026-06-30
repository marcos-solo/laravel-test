<?php

namespace App\Actions\TicketTier;

use App\Data\TicketTier\UpdateTicketTierData;
use App\Models\TicketTier;

class UpdateTicketTierAction
{
    public function execute(TicketTier $ticketTier, UpdateTicketTierData $data): TicketTier
    {
        $ticketTier->update($this->payload($data));

        return $ticketTier;
    }

    private function payload(UpdateTicketTierData $data): array
    {
        return $data->toArray();
    }
}
