<?php
declare(strict_types=1);

/** Vé thường: luôn dùng được, giá bằng giá gốc. */
final class StandardPricing implements TicketPricing
{
    public function code(): string
    {
        return 'standard';
    }

    public function label(): string
    {
        return 'Vé thường';
    }

    public function isAvailable(Event $event): bool
    {
        return true;
    }

    public function price(Event $event): int
    {
        return $event->price();
    }
}
