<?php

namespace App\Domain\Events;

class WorkshopEvent extends AbstractEvent
{
    use HasEventMetadata;

    public function getEventType(): string
    {
        return 'Workshop';
    }
}
