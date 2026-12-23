<?php
declare(strict_types=1);

/**
 * INTERFACE: hợp đồng mà mọi phương thức thanh toán phải ký.
 * OrderController chỉ biết "đây là một PaymentMethod", không cần biết là COD hay chuyển khoản.
 */
interface PaymentMethod
{
    /** Mã lưu vào DB, ví dụ 'cod'. */
    public function code(): string;

    /** Tên hiển thị cho người dùng. */
    public function label(): string;

    /** Phí phụ thu theo tạm tính của đơn. */
    public function fee(int $subtotal): int;

    /** Hướng dẫn thanh toán hiện ở trang chi tiết đơn. */
    public function instructions(int $orderId, int $total): string;
}