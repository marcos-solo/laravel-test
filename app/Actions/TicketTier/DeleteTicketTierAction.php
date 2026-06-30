<?php

namespace App\Actions\TicketTier;

use App\Models\TicketTier;

class DeleteTicketTierAction
{
    public function execute(TicketTier $ticketTier): void
    {
        $this->delete($ticketTier);
    }

    private function delete(TicketTier $ticketTier): void
    {
        $ticketTier->delete();
    }
}
