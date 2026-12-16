<?php

namespace App\Domain\Events;

abstract class AbstractEvent
{
    private string $title;
    private string $location;

    public function __construct(string $title, string $location)
    {
        $this->title = $title;
        $this->location = $location;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    abstract public function getEventType(): string;

    public function getEventDescription(): string
    {
        return $this->getEventType() . ': ' . $this->title;
    }

    public function __destruct()
    {
        // Objek selesai digunakan.
    }
}
