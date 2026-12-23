<?php
declare(strict_types=1);

final class RegistrationController extends Controller
{
    private RegistrationModel $registrations;

    public function __construct()
    {
        $this->registrations = new RegistrationModel();
    }

    // POST /events/{id}/register
    public function store(string $id): void
    {
        $me = Auth::requireLogin();
        Csrf::verify();
        $eventId = $this->toId($id);
        if ($eventId === null) {
            abort(404, 'Sự kiện không tồn tại.');
        }

        $pricing = Tickets::find((string)($_POST['ticket'] ?? ''));
        if ($pricing === null) {
            Flash::set('error', 'Hãy chọn loại vé.');
            $this->redirect("/events/$eventId");
        }
        try {
            $this->registrations->register($eventId, $me->id, $pricing);
            Flash::set('success', 'Đăng ký thành công (' . $pricing->label() . ').');
            $this->redirect('/my-events');
        } catch (DomainException $ex) {
            if ($ex->getMessage() === 'Sự kiện không tồn tại.') {
                abort(404, $ex->getMessage());
            }
            Flash::set('error', $ex->getMessage());
            $this->redirect("/events/$eventId");
        }
    }

    // GET /my-events
    public function index(): void
    {
        $me = Auth::requireLogin();
        $this->view('registrations/index', [
            'title' => 'Sự kiện của tôi',
            'rows'  => $this->registrations->listFor($me->id),
        ]);
    }

    // POST /registrations/{id}/cancel
    public function cancel(string $id): void
    {
        // TODO-07: huỷ đăng ký (quy tắc G03):
        //   đăng nhập + CSRF; tìm lượt đăng ký bằng $this->registrations->find(id) — không có → 404;
        //   không phải của người đang đăng nhập → 403 'Bạn không thể huỷ đăng ký của người khác.';
        //   sự kiện đã diễn ra (start_at <= bây giờ) → Flash lỗi 'Sự kiện đã diễn ra, không thể huỷ.' rồi về /my-events;
        //   ngược lại delete, Flash 'Đã huỷ đăng ký "<tên sự kiện>".', redirect /my-events.
        abort(501, 'TODO-07: RegistrationController@cancel');
    }
}
