<section class="hero panel">
  <h1>ClubHub — sự kiện của các CLB sinh viên</h1>
  <p class="muted">Xem sự kiện sắp diễn ra, chọn loại vé và đăng ký chỉ với một cú bấm.</p>
  <a class="btn" href="<?= e(url('/events')) ?>">Xem tất cả sự kiện</a>
</section>
<h2>Sắp diễn ra</h2>
<section class="grid">
  <?php foreach ($upcoming as $ev): ?>
    <?php require BASE_PATH . '/app/views/events/_card.php'; ?>
  <?php endforeach; ?>
</section>
