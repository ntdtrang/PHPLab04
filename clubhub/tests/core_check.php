<?php
declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__));
spl_autoload_register(function (string $c): void {
    foreach (['core', 'models', 'controllers', 'services', 'services/tickets'] as $d) {
        $f = BASE_PATH . "/app/$d/$c.php";
        if (is_file($f)) { require $f; return; }
    }
});
require BASE_PATH . '/app/core/helpers.php';

function check(string $label, callable $fn): void
{
    try { $r = $fn(); echo "[OK]   $label" . ($r !== null ? " → $r" : '') . PHP_EOL; }
    catch (Throwable $e) { echo "[LỖI]  $label → " . get_class($e) . ': ' . $e->getMessage() . PHP_EOL; }
}

check('new Model()  (abstract)', fn() => new Model());
check('new Controller()  (abstract)', fn() => new Controller());
check('new Database()  (constructor private)', fn() => new Database());
check('(new EventModel())->findRow(1)  (protected)', fn() => (new EventModel())->findRow(1));
check('EventModel::$table  (protected static)', fn() => EventModel::$table);
check('Model có lớp con EventModel', fn() => (new EventModel()) instanceof Model ? 'EventModel instanceof Model = true' : 'false');
check('EventModel->delete() dùng static::$table', fn() => (new EventModel())->delete(99999) ? 'xoá được' : 'không có dòng nào (đúng bảng events)');
check('Hai model dùng chung một kết nối?', function () {
    $a = new EventModel(); $b = new RegistrationModel();
    return Database::connection() === Database::connection() ? 'Database::connection() luôn trả cùng một đối tượng PDO' : 'khác nhau';
});