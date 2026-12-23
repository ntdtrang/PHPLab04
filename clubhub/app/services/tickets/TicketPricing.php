<?php
declare(strict_types=1);

/** INTERFACE: mọi loại vé phải biết tên mình, khi nào được dùng và giá bao nhiêu. */
interface TicketPricing
{
    public function code(): string;

    public function label(): string;

    /** Loại vé này có được chọn cho sự kiện này (tại thời điểm hiện tại) không? */
    public function isAvailable(Event $event): bool;

    /** Giá phải trả cho sự kiện (đồng). */
    public function price(Event $event): int;
}
