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
        if ($event->price() <= 0) {
            return false;
        }
        $deadline = $event->startAt()->modify('-' . self::DAYS_BEFORE . ' days');
        return new DateTimeImmutable() <= $deadline;
    }

    public function price(Event $event): int
    {
        return intdiv($event->price() * (100 - self::DISCOUNT_PERCENT), 100);
    }
}
