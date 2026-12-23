<?php
declare(strict_types=1);

/** Danh sách loại vé đang bật. Thêm loại mới = viết class + thêm một dòng ở đây. */
final class Tickets
{
    /** @return array<string, TicketPricing> */
    public static function all(): array
    {
        $list = [new StandardPricing(), new EarlyBirdPricing(), new GroupPricing()];
        return array_combine(array_map(fn(TicketPricing $t) => $t->code(), $list), $list);
    }

    public static function find(string $code): ?TicketPricing
    {
        return self::all()[$code] ?? null;
    }

    /** Các loại vé dùng được cho một sự kiện. @return array<string, TicketPricing> */
    public static function availableFor(Event $event): array
    {
        return array_filter(self::all(), fn(TicketPricing $t) => $t->isAvailable($event));
    }
}
