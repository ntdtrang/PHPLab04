<?php
// Chạy: php tests/event_check.php   (không cần web server, không cần database)
declare(strict_types=1);
require __DIR__ . '/../app/models/Event.php';

date_default_timezone_set('Asia/Ho_Chi_Minh');
$future = new DateTimeImmutable('+10 days');

function check(string $label, callable $fn): void
{
    try {
        $r = $fn();
        echo "[OK]   $label" . ($r !== null ? " → $r" : '') . PHP_EOL;
    } catch (Throwable $e) {
        echo "[LỖI]  $label → " . get_class($e) . ': ' . $e->getMessage() . PHP_EOL;
    }
}

$make = fn(int $cap = 50, int $price = 100000, int $registered = 0) =>
    new Event('Hackathon 24h', 'Cuộc thi lập trình 24 giờ', 'academic', 'Hội trường A', $future, $cap, $price, 1, null, $registered);

check('Tạo sự kiện hợp lệ', fn() => $make()->title());
check('Giá -5 (setPrice)', fn() => $make()->setPrice(-5));
check('Sức chứa 0 (setCapacity)', fn() => $make()->setCapacity(0));
check('Sức chứa 1001', fn() => $make()->setCapacity(1001));
check('Sức chứa 5 khi đã có 8 người đăng ký', fn() => $make(50, 0, 8)->setCapacity(5));
check('Loại sự kiện "xyz"', fn() => $make()->setCategory('xyz'));
check('Gán thẳng $e->price = 1', function () use ($make) { $e = $make(); $e->price = 1; });
check('seatsLeft: 2 chỗ, 2 người đăng ký', fn() => (string)$make(2, 0, 2)->seatsLeft());
check('isFull: 2 chỗ, 2 người đăng ký', fn() => var_export($make(2, 0, 2)->isFull(), true));
check('isFull: 50 chỗ, 3 người đăng ký', fn() => var_export($make(50, 0, 3)->isFull(), true));
check('hasStarted: sự kiện 10 ngày nữa', fn() => var_export($make()->hasStarted(), true));
check('hasStarted: tại thời điểm +11 ngày', fn() => var_export($make()->hasStarted(new DateTimeImmutable('+11 days')), true));

echo PHP_EOL . '--- fromInput ---' . PHP_EOL;
$good = ['title' => 'Đêm nhạc', 'description' => 'Đêm nhạc acoustic cuối kỳ', 'category' => 'art', 'location' => 'Sân trường',
         'start_at' => $future->format('Y-m-d\TH:i'), 'capacity' => '100', 'price' => '30000'];
[$ev, $err] = Event::fromInput($good);
echo 'Hợp lệ: ' . ($ev ? 'tạo được, ' . count($err) . ' lỗi' : 'lỗi ' . json_encode($err, JSON_UNESCAPED_UNICODE)) . PHP_EOL;

$bad = $good;
$bad['start_at'] = (new DateTimeImmutable('-1 day'))->format('Y-m-d\TH:i');
$bad['capacity'] = '0';
$bad['price'] = '-5';
[$ev, $err] = Event::fromInput($bad);
echo 'Ngày quá khứ + sức chứa 0 + giá -5: ' . json_encode($err, JSON_UNESCAPED_UNICODE) . PHP_EOL;

$low = $good;
$low['capacity'] = '5';
[$ev, $err] = Event::fromInput($low, 5, null, 8);
echo 'Sức chứa 5 khi đã có 8 người: ' . json_encode($err, JSON_UNESCAPED_UNICODE) . PHP_EOL;