<p class="crumb"><a href="<?= e(url('/events/' . $event->id())) ?>">← <?= e($event->title()) ?></a></p>
<section class="page-head">
  <div><h1>Người tham gia</h1>
    <p class="muted"><?= count($rows) ?>/<?= $event->capacity() ?> chỗ · Doanh thu vé <?= money($revenue) ?></p></div>
</section>
<?php if (!$rows): ?>
  <div class="panel empty">Chưa có ai đăng ký.</div>
<?php else: ?>
  <div class="panel table-wrap">
    <table class="table">
      <tr><th>#</th><th>Họ tên</th><th>Username</th><th>Email</th><th>Loại vé</th><th class="num">Giá</th><th>Đăng ký lúc</th></tr>
      <?php foreach ($rows as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['email']) ?></td>
          <td><?= e(Tickets::find($r['pricing'])?->label() ?? $r['pricing']) ?></td>
          <td class="num"><?= money((int)$r['price_paid']) ?></td>
          <td><?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>
