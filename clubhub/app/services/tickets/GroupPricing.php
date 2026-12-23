<?php
declare(strict_types=1);

/** Vé nhóm (giá cho 1 người khi đi theo nhóm CLB): giảm 10%, áp dụng cho sự kiện có từ 20 chỗ trở lên. */
final class GroupPricing implements TicketPricing
{
    public const MIN_CAPACITY = 20;

    public function code(): string
    {
        return 'group';
    }

    public function label(): string
    {
        return 'Vé nhóm CLB (−10%)';
    }

    public function isAvailable(Event $event): bool
    {
        // TODO-05c: áp dụng khi sự kiện có thu phí VÀ capacity >= MIN_CAPACITY.
        return false;
    }

    public function price(Event $event): int
    {
        // TODO-05d: giảm 10% (intdiv).
        return $event->price();
    }
}
