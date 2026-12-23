<?php
declare(strict_types=1);

/** Danh sách phương thức thanh toán đang bật. Thêm VNPay = viết class mới + thêm một dòng ở đây. */
final class Payments
{
    /** @return array<string, PaymentMethod> */
    public static function all(): array
    {
        $list = [new CodPayment(), new BankTransferPayment()];
        return array_combine(array_map(fn(PaymentMethod $p) => $p->code(), $list), $list);
    }

    public static function find(string $code): ?PaymentMethod
    {
        return self::all()[$code] ?? null;
    }
}