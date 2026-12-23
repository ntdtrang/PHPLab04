<?php
$err = fn(string $k) => isset($errors[$k]) ? '<p class="err">' . e($errors[$k]) . '</p>' : '';
?>
<section class="page-head"><h1><?= e($title) ?></h1></section>
<form class="panel form narrow" method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" novalidate>
  <?= Csrf::field() ?>
  <label>Tên sự kiện <input name="title" value="<?= e($data['title'] ?? '') ?>"></label><?= $err('title') ?>
  <label>Mô tả <textarea name="description" rows="4"><?= e($data['description'] ?? '') ?></textarea></label><?= $err('description') ?>
  <div class="row2">
    <div>
      <label>Loại sự kiện
        <select name="category">
          <option value="">— Chọn —</option>
          <?php foreach (Event::CATEGORIES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= ($data['category'] ?? '') === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </label><?= $err('category') ?>
    </div>
    <div><label>Địa điểm <input name="location" value="<?= e($data['location'] ?? '') ?>"></label><?= $err('location') ?></div>
  </div>
  <div class="row2">
    <div><label>Bắt đầu lúc <input type="datetime-local" name="start_at" value="<?= e($data['start_at'] ?? '') ?>"></label><?= $err('start_at') ?></div>
    <div class="row2">
      <div><label>Sức chứa <input type="number" name="capacity" value="<?= e($data['capacity'] ?? '') ?>"></label><?= $err('capacity') ?></div>
      <div><label>Giá vé (đ) <input type="number" name="price" step="1000" value="<?= e($data['price'] ?? '') ?>"></label><?= $err('price') ?></div>
    </div>
  </div>
  <label>Ảnh bìa (JPG/PNG/WEBP, tối đa 2 MB) <input type="file" name="image" accept="image/*"></label><?= $err('image') ?>
  <?php if ($event?->image()): ?>
    <div class="current-image">
      <img src="<?= e(asset('uploads/events/' . $event->image())) ?>" alt="Ảnh hiện tại">
      <span class="muted small">Ảnh hiện tại. Chọn file mới để thay.</span>
    </div>
  <?php endif; ?>
  <div class="actions">
    <button class="btn"><?= $event ? 'Lưu thay đổi' : 'Tạo sự kiện' ?></button>
    <a class="btn ghost" href="<?= e(url($event ? '/events/' . $event->id() : '/events')) ?>">Huỷ</a>
  </div>
</form>
