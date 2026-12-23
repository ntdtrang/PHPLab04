<?php /** Thẻ sự kiện. Cần biến $ev (Event). */ ?>
<article class="card">
  <a class="thumb" href="<?= e(url('/events/' . $ev->id())) ?>">
    <?php if ($ev->image()): ?>
      <img src="<?= e(asset('uploads/events/' . $ev->image())) ?>" alt="<?= e($ev->title()) ?>">
    <?php else: ?>
      <span class="noimg">Chưa có ảnh</span>
    <?php endif; ?>
  </a>
  <div class="card-body">
    <span class="chip chip-<?= e($ev->category()) ?>"><?= e($ev->categoryLabel()) ?></span>
    <h3><a href="<?= e(url('/events/' . $ev->id())) ?>"><?= e($ev->title()) ?></a></h3>
    <p class="muted small">🗓 <?= e($ev->startAt()->format('d/m/Y H:i')) ?> · 📍 <?= e($ev->location()) ?></p>
    <p class="price"><?= $ev->price() > 0 ? money($ev->price()) : 'Miễn phí' ?></p>
    <p class="muted small">
      <?php if ($ev->hasStarted()): ?><span class="out">Đã diễn ra</span>
      <?php elseif ($ev->isFull()): ?><span class="out">Hết chỗ</span>
      <?php else: ?>Còn <?= $ev->seatsLeft() ?>/<?= $ev->capacity() ?> chỗ<?php endif; ?>
    </p>
  </div>
</article>
