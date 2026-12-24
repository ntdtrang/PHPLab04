<?php
declare(strict_types=1);

final class EventController extends Controller
{
    private EventModel $events;
    private ImageUploader $uploader;

    public function __construct()
    {
        $this->events = new EventModel();
        $this->uploader = new ImageUploader(BASE_PATH . '/public/uploads/events', config('upload_max_bytes'));
    }

    // GET /events?q=&category=&when=upcoming|all&sort=&page=
    public function index(): void
    {
        $q        = trim((string)($_GET['q'] ?? ''));
        $category = array_key_exists($_GET['category'] ?? '', Event::CATEGORIES) ? $_GET['category'] : '';
        $when     = ($_GET['when'] ?? 'upcoming') === 'all' ? 'all' : 'upcoming';
        $sort     = array_key_exists($_GET['sort'] ?? '', EventModel::SORTS) ? $_GET['sort'] : 'soonest';
        $page     = max(1, (int)($_GET['page'] ?? 1));

        $result = $this->events->search($q, $category, $when === 'upcoming', $sort, $page, config('per_page'));
        $this->view('events/index', [
            'title' => 'Sự kiện', 'q' => $q, 'category' => $category, 'when' => $when, 'sort' => $sort,
        ] + $result);
    }

    // GET /events/{id}
    public function show(string $id): void
    {
        $event = $this->findOr404($id);
        $me = Auth::user();
        $this->view('events/show', [
            'title'   => $event->title(),
            'event'   => $event,
            'mine'    => $me ? (new RegistrationModel())->findFor($event->id(), $me->id) : null,
            'tickets' => Tickets::availableFor($event),
        ]);
    }

    // GET /events/create
    public function create(): void
    {
        Auth::requireRole('admin');
        $this->form('Tạo sự kiện', '/events', null, [
            'title' => '', 'description' => '', 'category' => '', 'location' => '',
            'start_at' => '', 'capacity' => '30', 'price' => '0',
        ], []);
    }

    // POST /events
    public function store(): void
    {
        $me = Auth::requireRole('admin');
        Csrf::verify();
        [$event, $errors] = Event::fromInput($_POST);
        if (!$errors) {
            try {
                $event->setImage($this->uploader->save($_FILES['image'] ?? null));
            } catch (RuntimeException $ex) {
                $errors['image'] = $ex->getMessage();
            }
        }
        if ($errors) {
            $this->form('Tạo sự kiện', '/events', null, $_POST, $errors, 422);
            return;
        }
        $id = $this->events->create($event, $me->id);
        Flash::set('success', "Đã tạo sự kiện #$id.");
        $this->redirect("/events/$id");
    }

    // GET /events/{id}/edit
    public function edit(string $id): void
    {
        Auth::requireRole('admin');
        $event = $this->findOr404($id);
        $this->guardNotStarted($event);
        $this->form('Sửa sự kiện', '/events/' . $event->id(), $event, [
            'title' => $event->title(), 'description' => $event->description(),
            'category' => $event->category(), 'location' => $event->location(),
            'start_at' => $event->startAt()->format('Y-m-d\TH:i'),
            'capacity' => (string)$event->capacity(), 'price' => (string)$event->price(),
        ], []);
    }

    // POST /events/{id}
    public function update(string $id): void
    {
        // TODO-04b: admin + CSRF; tìm sự kiện; guardNotStarted;
        //   Event::fromInput($_POST, id cũ, ảnh cũ, số người đã đăng ký) — truyền registered để kiểm tra sức chứa (E05);
        //   upload ảnh mới (nếu có) → lỗi thì 422; lưu; xoá ảnh cũ SAU khi lưu; flash + redirect 303 /events/{id}.
        abort(501, 'TODO-04b: EventController@update');
    }

    // POST /events/{id}/delete
    public function destroy(string $id): void
    {
        // TODO-04c: admin + CSRF; tìm sự kiện;
        //   nếu registered() > 0 → Flash lỗi 'Không thể xoá: sự kiện đã có N người đăng ký.' và redirect về /events/{id};
        //   ngược lại xoá (Model::delete), xoá file ảnh, flash, redirect /events.
        abort(501, 'TODO-04c: EventController@destroy');
    }

    // GET /events/{id}/attendees
    public function attendees(string $id): void
    {
        // TODO-04d: admin; tìm sự kiện; lấy $rows = $this->events->attendees(id);
        //   doanh thu = tổng cột price_paid (array_sum + array_column); render view 'events/attendees'
        //   với các biến: title, event, rows, revenue.
        abort(501, 'TODO-04d: EventController@attendees');
    }

    private function form(string $title, string $action, ?Event $event, array $data, array $errors, int $status = 200): void
    {
        $this->view('events/form', compact('title', 'action', 'event', 'data', 'errors'), $status);
    }

    private function guardNotStarted(Event $event): void
    {
        if ($event->hasStarted()) {
            Flash::set('error', 'Sự kiện đã diễn ra, không thể sửa.');
            $this->redirect('/events/' . $event->id());
        }
    }

    private function findOr404(string $rawId): Event
    {
        $id = $this->toId($rawId);
        $event = $id ? $this->events->find($id) : null;
        if ($event === null) {
            abort(404, 'Sự kiện không tồn tại.');
        }
        return $event;
    }
}
