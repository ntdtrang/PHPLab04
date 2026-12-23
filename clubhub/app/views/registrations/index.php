<section class="page-head"><h1>Sự kiện của tôi</h1></section>
<?php if (!$rows): ?>
  <div class="panel empty">Bạn chưa đăng ký sự kiện nào. <a href="<?= e(url('/events')) ?>">Xem sự kiện</a></div>
<?php else: ?>
  <div class="panel table-wrap">
    <table class="table">
      <tr><th>Sự kiện</th><th>Thời gian</th><th>Địa điểm</th><th>Loại vé</th><th class="num">Giá</th><th></th></tr>
      <?php foreach ($rows as $r): $past = strtotime($r['start_at']) <= time(); ?>
        <tr>
          <td><a href="<?= e(url('/events/' . $r['event_id'])) ?>"><?= e($r['title']) ?></a></td>
          <td><?= e(date('d/m/Y H:i', strtotime($r['start_at']))) ?></td>
          <td><?= e($r['location']) ?></td>
          <td><?= e(Tickets::find($r['pricing'])?->label() ?? $r['pricing']) ?></td>
          <td class="num"><?= money((int)$r['price_paid']) ?></td>
          <td>
            <?php if ($past): ?><span class="muted small">Đã diễn ra</span>
            <?php else: ?>
              <form method="post" action="<?= e(url('/registrations/' . $r['id'] . '/cancel')) ?>" class="inline"
                    onsubmit="return confirm('Huỷ đăng ký sự kiện này?');">
                <?= Csrf::field() ?><button class="btn danger sm">Huỷ</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
<?php endif; ?>
