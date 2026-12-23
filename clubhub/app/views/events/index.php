<section class="page-head">
  <div>
    <h1>Sự kiện</h1>
    <p class="muted"><?= $total ?> sự kiện<?= $q !== '' ? ' khớp với “' . e($q) . '”' : '' ?></p>
  </div>
  <?php if (Auth::isAdmin()): ?><a class="btn" href="<?= e(url('/events/create')) ?>">+ Tạo sự kiện</a><?php endif; ?>
</section>

<form class="panel toolbar" method="get" action="<?= e(url('/events')) ?>">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên hoặc địa điểm...">
  <select name="category">
    <option value="">Mọi loại</option>
    <?php foreach (Event::CATEGORIES as $key => $label): ?>
      <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="when">
    <option value="upcoming" <?= $when === 'upcoming' ? 'selected' : '' ?>>Sắp diễn ra</option>
    <option value="all" <?= $when === 'all' ? 'selected' : '' ?>>Tất cả</option>
  </select>
  <select name="sort">
    <?php foreach (EventModel::SORTS as $key => [$label]): ?>
      <option value="<?= e($key) ?>" <?= $sort === $key ? 'selected' : '' ?>><?= e($label) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Lọc</button>
</form>

<?php if (!$items): ?>
  <div class="panel empty">Không có sự kiện nào phù hợp.</div>
<?php else: ?>
  <section class="grid">
    <?php foreach ($items as $ev): ?>
      <?php require __DIR__ . '/_card.php'; ?>
    <?php endforeach; ?>
  </section>
  <?php if ($pages > 1): ?>
    <nav class="pager">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === $page ? 'current' : '' ?>"
           href="<?= e(url('/events') . '?' . http_build_query(compact('q', 'category', 'when', 'sort') + ['page' => $i])) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
