<p class="crumb"><a href="<?= e(url('/events')) ?>">← Sự kiện</a></p>
<section class="panel detail">
  <div class="detail-img">
    <?php if ($event->image()): ?>
      <img src="<?= e(asset('uploads/events/' . $event->image())) ?>" alt="<?= e($event->title()) ?>">
    <?php else: ?><span class="noimg">Chưa có ảnh</span><?php endif; ?>
  </div>
  <div>
    <span class="chip chip-<?= e($event->category()) ?>"><?= e($event->categoryLabel()) ?></span>
    <h1><?= e($event->title()) ?></h1>
    <p>🗓 <?= e($event->startAt()->format('d/m/Y H:i')) ?> · 📍 <?= e($event->location()) ?></p>
    <p class="price big"><?= $event->price() > 0 ? money($event->price()) : 'Miễn phí' ?></p>
    <p>Đã đăng ký <b><?= $event->registered() ?>/<?= $event->capacity() ?></b> · còn <?= $event->seatsLeft() ?> chỗ</p>
    <p class="desc"><?= nl2br(e($event->description())) ?></p>

    <?php if ($mine): ?>
      <div class="alert alert-success">Bạn đã đăng ký (<?= e(Tickets::find($mine['pricing'])?->label() ?? $mine['pricing']) ?>, <?= money((int)$mine['price_paid']) ?>).
        <a href="<?= e(url('/my-events')) ?>">Xem sự kiện của tôi</a></div>
    <?php elseif ($event->hasStarted()): ?>
      <p class="out">Sự kiện đã diễn ra.</p>
    <?php elseif ($event->isFull()): ?>
      <p class="out">Sự kiện đã hết chỗ.</p>
    <?php elseif (!Auth::user()): ?>
      <p><a class="btn" href="<?= e(url('/login')) ?>">Đăng nhập để đăng ký</a></p>
    <?php else: ?>
      <form method="post" action="<?= e(url('/events/' . $event->id() . '/register')) ?>" class="form ticket-form">
        <?= Csrf::field() ?>
        <p class="label">Chọn loại vé</p>
        <?php $first = true; foreach ($tickets as $code => $t): ?>
          <label class="check radio">
            <input type="radio" name="ticket" value="<?= e($code) ?>" <?= $first ? 'checked' : '' ?>>
            <?= e($t->label()) ?> — <b><?= money($t->price($event)) ?></b>
          </label>
        <?php $first = false; endforeach; ?>
        <div class="actions"><button class="btn">Đăng ký tham gia</button></div>
      </form>
    <?php endif; ?>

    <?php if (Auth::isAdmin()): ?>
      <div class="actions admin-actions">
        <a class="btn ghost" href="<?= e(url('/events/' . $event->id() . '/attendees')) ?>">Người tham gia</a>
        <?php if (!$event->hasStarted()): ?>
          <a class="btn ghost" href="<?= e(url('/events/' . $event->id() . '/edit')) ?>">Sửa</a>
        <?php endif; ?>
        <form method="post" action="<?= e(url('/events/' . $event->id() . '/delete')) ?>" class="inline"
              onsubmit="return confirm('Xoá sự kiện này?');">
          <?= Csrf::field() ?>
          <button class="btn danger">Xoá</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>
