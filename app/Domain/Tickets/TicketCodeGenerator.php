<?php

namespace App\Domain\Tickets;

final class TicketCodeGenerator
{
    public static function generate(string $prefix = 'LEX'): string
    {
        return strtoupper($prefix) . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
