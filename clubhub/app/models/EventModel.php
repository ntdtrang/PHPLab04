<?php
declare(strict_types=1);

final class EventModel extends Model
{
    protected static string $table = 'events';

    public const SORTS = [
        'soonest'    => ['Sắp diễn ra', 'e.start_at ASC'],
        'newest'     => ['Mới đăng', 'e.id DESC'],
        'price_asc'  => ['Giá vé tăng dần', 'e.price ASC'],
    ];

    /** Cột "registered" = số lượt đăng ký, đếm bằng subquery. */
    private const SELECT = 'SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered FROM events e';

    /** @return array{items: Event[], total: int, page: int, pages: int} */
    public function search(string $q, string $category, bool $upcoming, string $sort, int $page, int $perPage): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $where[] = '(e.title LIKE :q OR e.location LIKE :q2)';
            $params[':q'] = $params[':q2'] = '%' . $q . '%';
        }
        if ($category !== '') {
            $where[] = 'e.category = :cat';
            $params[':cat'] = $category;
        }
        if ($upcoming) {
            $where[] = 'e.start_at > NOW()';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $order = (self::SORTS[$sort] ?? self::SORTS['soonest'])[1];

        $count = $this->db->prepare("SELECT COUNT(*) FROM events e $whereSql");
        $count->execute($params);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));
        $page  = min(max(1, $page), $pages);

        $stmt = $this->db->prepare(self::SELECT . " $whereSql ORDER BY $order LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
        $stmt->execute();
        return [
            'items' => array_map([Event::class, 'fromRow'], $stmt->fetchAll()),
            'total' => $total, 'page' => $page, 'pages' => $pages,
        ];
    }

    /** @return Event[] */
    public function upcoming(int $limit): array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE e.start_at > NOW() ORDER BY e.start_at ASC LIMIT ?');
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([Event::class, 'fromRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?Event
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE e.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Event::fromRow($row) : null;
    }

    public function create(Event $e, int $userId): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO events (title, description, category, location, start_at, capacity, price, image, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$e->title(), $e->description(), $e->category(), $e->location(),
                        $e->startAt()->format('Y-m-d H:i:s'), $e->capacity(), $e->price(), $e->image(), $userId]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Event $e): void
    {
        $stmt = $this->db->prepare(
            'UPDATE events SET title = ?, description = ?, category = ?, location = ?, start_at = ?,
                               capacity = ?, price = ?, image = ? WHERE id = ?'
        );
        $stmt->execute([$e->title(), $e->description(), $e->category(), $e->location(),
                        $e->startAt()->format('Y-m-d H:i:s'), $e->capacity(), $e->price(), $e->image(), $e->id()]);
    }

    /** Danh sách người đã đăng ký một sự kiện (cho admin). */
    public function attendees(int $eventId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, u.username, u.full_name, u.email
             FROM registrations r
             JOIN users u ON u.id = r.user_id
             WHERE r.event_id = ?
             ORDER BY r.id'
        );
        $stmt->execute([$eventId]);
        return $stmt->fetchAll();
    }
}
