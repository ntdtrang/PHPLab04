<?php
declare(strict_types=1);

/** ENTITY Event: một sự kiện của CLB và các quy tắc của nó (encapsulation). */
final class Event
{
    public const CATEGORIES = [
        'academic'  => 'Học thuật',
        'sport'     => 'Thể thao',
        'art'       => 'Văn nghệ',
        'volunteer' => 'Tình nguyện',
    ];
    public const MAX_CAPACITY = 1000;
    public const MAX_PRICE    = 1_000_000;

    private string $title;
    private string $description;
    private string $category;
    private string $location;
    private DateTimeImmutable $startAt;
    private int $capacity;
    private int $price;

    public function __construct(
        string $title,
        string $description,
        string $category,
        string $location,
        DateTimeImmutable $startAt,
        int $capacity,
        int $price,
        private ?int $id = null,
        private ?string $image = null,
        private int $registered = 0,        // số người đã đăng ký (đọc kèm từ DB)
    ) {
        $this->setTitle($title);
        $this->setDescription($description);
        $this->setCategory($category);
        $this->setLocation($location);
        $this->startAt = $startAt;
        $this->setCapacity($capacity);
        $this->setPrice($price);
    }

    public static function fromRow(array $row): self
    {
        return new self(
            $row['title'], $row['description'], $row['category'], $row['location'],
            new DateTimeImmutable($row['start_at']), (int)$row['capacity'], (int)$row['price'],
            (int)$row['id'], $row['image'], (int)($row['registered'] ?? 0),
        );
    }

    /** Dữ liệu form → [Event|null, lỗi]. Ngày giờ phải ở tương lai. */
    public static function fromInput(array $in, ?int $id = null, ?string $image = null, int $registered = 0): array
    {
        $title       = trim((string)($in['title'] ?? ''));
        $description = trim((string)($in['description'] ?? ''));
        $category    = (string)($in['category'] ?? '');
        $location    = trim((string)($in['location'] ?? ''));
        $capacity    = filter_var($in['capacity'] ?? null, FILTER_VALIDATE_INT);
        $price       = filter_var($in['price'] ?? null, FILTER_VALIDATE_INT);
        $startAt     = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', (string)($in['start_at'] ?? ''));
        $dateOk      = $startAt && $startAt->format('Y-m-d\TH:i') === ($in['start_at'] ?? '');

        $errors = array_filter([
            'title'       => self::lengthError($title, 3, 150, 'Tên sự kiện'),
            'description' => self::lengthError($description, 10, 2000, 'Mô tả'),
            'category'    => isset(self::CATEGORIES[$category]) ? null : 'Hãy chọn loại sự kiện.',
            'location'    => self::lengthError($location, 3, 150, 'Địa điểm'),
            // TODO-02a: ngoài định dạng, start_at còn phải ở TƯƠNG LAI (so với new DateTimeImmutable()).
            //           Sai thì báo: 'Thời gian bắt đầu phải ở tương lai.'
            'start_at'    => !$dateOk ? 'Ngày giờ không hợp lệ.' : null,
            'capacity'    => $capacity === false ? 'Sức chứa phải là số nguyên.' : self::capacityError($capacity, $registered),
            'price'       => $price === false ? 'Giá vé phải là số nguyên.' : self::priceError($price),
        ]);
        if ($errors) {
            return [null, $errors];
        }
        return [new self($title, $description, $category, $location, $startAt, $capacity, $price, $id, $image, $registered), []];
    }

    // ---------- getters ----------
    public function id(): ?int                  { return $this->id; }
    public function title(): string             { return $this->title; }
    public function description(): string       { return $this->description; }
    public function category(): string          { return $this->category; }
    public function categoryLabel(): string     { return self::CATEGORIES[$this->category]; }
    public function location(): string          { return $this->location; }
    public function startAt(): DateTimeImmutable { return $this->startAt; }
    public function capacity(): int             { return $this->capacity; }
    public function price(): int                { return $this->price; }
    public function image(): ?string            { return $this->image; }
    public function registered(): int           { return $this->registered; }

    public function seatsLeft(): int
    {
        // TODO-02b: số chỗ còn = capacity - registered, không nhỏ hơn 0 (dùng max()).
        return $this->capacity;
    }

    public function isFull(): bool
    {
        // TODO-02c: hết chỗ khi seatsLeft() bằng 0.
        return false;
    }

    public function hasStarted(?DateTimeImmutable $now = null): bool
    {
        // TODO-02d: đã diễn ra khi startAt <= thời điểm $now (mặc định là hiện tại).
        return false;
    }

    // ---------- setters có kiểm tra ----------
    public function setTitle(string $v): void       { self::guard(self::lengthError($v, 3, 150, 'Tên sự kiện')); $this->title = $v; }
    public function setDescription(string $v): void { self::guard(self::lengthError($v, 10, 2000, 'Mô tả')); $this->description = $v; }
    public function setLocation(string $v): void    { self::guard(self::lengthError($v, 3, 150, 'Địa điểm')); $this->location = $v; }
    public function setImage(?string $v): void      { $this->image = $v; }

    public function setCategory(string $v): void
    {
        self::guard(isset(self::CATEGORIES[$v]) ? null : 'Loại sự kiện không hợp lệ.');
        $this->category = $v;
    }

    public function setCapacity(int $v): void
    {
        self::guard(self::capacityError($v, $this->registered));
        $this->capacity = $v;
    }

    public function setPrice(int $v): void
    {
        self::guard(self::priceError($v));
        $this->price = $v;
    }

    // ---------- quy tắc ----------
    private static function guard(?string $error): void
    {
        if ($error !== null) {
            throw new InvalidArgumentException($error);
        }
    }

    private static function lengthError(string $v, int $min, int $max, string $label): ?string
    {
        $len = mb_strlen($v);
        return $len < $min || $len > $max ? "{$label} dài {$min}–{$max} ký tự." : null;
    }

    private static function capacityError(int $v, int $registered): ?string
    {
        // TODO-02e: trả về thông báo lỗi (string) hoặc null nếu hợp lệ.
        //   - $v ngoài khoảng 1..MAX_CAPACITY   → 'Sức chứa từ 1 đến 1.000 người.'
        //   - $v nhỏ hơn số người đã đăng ký     → "Sức chứa không được nhỏ hơn số người đã đăng ký ($registered)."
        return null;
    }

    private static function priceError(int $v): ?string
    {
        return $v < 0 || $v > self::MAX_PRICE ? 'Giá vé từ 0 đến 1.000.000 đ.' : null;
    }
}
