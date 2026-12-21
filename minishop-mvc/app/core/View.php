<?php
declare(strict_types=1);

/** Biến một file trong app/views thành chuỗi HTML, lồng vào layout chung. */
final class View
{
    /**
     * Tên tham số có tiền tố __ để KHÔNG trùng với biến mà controller truyền sang
     * (ví dụ controller truyền 'data' => [...] thì trong view vẫn có $data đúng nghĩa).
     */
    public static function render(string $__view, array $__vars = [], ?string $__layout = 'layouts/main'): string
    {
        $__file = BASE_PATH . "/app/views/$__view.php";
        if (!is_file($__file)) {
            throw new RuntimeException("Không tìm thấy view: $__view");
        }
        extract($__vars);                  // ['products' => [...]]  →  biến $products trong view
        ob_start();
        require $__file;
        $content = ob_get_clean();         // HTML riêng của trang

        if ($__layout === null) {
            return $content;
        }
        ob_start();
        require BASE_PATH . "/app/views/$__layout.php";   // layout in $content vào giữa header và footer
        return ob_get_clean();
    }
}