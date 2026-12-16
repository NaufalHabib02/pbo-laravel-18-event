<?php

namespace App\Domain\Events;

class SeminarEvent extends AbstractEvent
{
    use HasEventMetadata;

    public function getEventType(): string
    {
        return 'Seminar';
    }
}
