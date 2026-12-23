<?php
declare(strict_types=1);

/** Vé sớm: giảm 20%, chỉ khi đăng ký trước giờ bắt đầu ít nhất 7 ngày và sự kiện có thu phí. */
final class EarlyBirdPricing implements TicketPricing
{
    public const DAYS_BEFORE = 7;
    public const DISCOUNT_PERCENT = 20;

    public function code(): string
    {
        return 'early';
    }

    public function label(): string
    {
        return 'Vé sớm (−' . self::DISCOUNT_PERCENT . '%)';
    }

    public function isAvailable(Event $event): bool
    {
        // TODO-05a: chỉ áp dụng khi sự kiện có thu phí (price > 0) VÀ hiện tại <= (giờ bắt đầu - DAYS_BEFORE ngày).
        //           Gợi ý: $event->startAt()->modify('-' . self::DAYS_BEFORE . ' days')
        return false;
    }

    public function price(Event $event): int
    {
        // TODO-05b: giảm DISCOUNT_PERCENT %. Dùng intdiv để ra số nguyên (100000 → 80000).
        return $event->price();
    }
}
