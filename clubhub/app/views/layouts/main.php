<?php $me = Auth::user(); ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'ClubHub') ?> · ClubHub</title>
<link rel="stylesheet" href="<?= e(asset('assets/style.css')) ?>">
</head>
<body>
<header class="topbar">
  <div class="wrap topbar-inner">
    <a class="brand" href="<?= e(url('/')) ?>">🎉 ClubHub</a>
    <nav class="nav">
      <a href="<?= e(url('/events')) ?>">Sự kiện</a>
      <?php if ($me): ?><a href="<?= e(url('/my-events')) ?>">Sự kiện của tôi</a><?php endif; ?>
      <?php if ($me?->isAdmin()): ?><a href="<?= e(url('/events/create')) ?>">+ Tạo sự kiện</a><?php endif; ?>
    </nav>
    <div class="account">
      <?php if ($me): ?>
        <span class="me">
          <span class="avatar sm initial"><?= e($me->initial()) ?></span>
          <span><?= e($me->username) ?></span>
          <span class="role role-<?= e($me->role) ?>"><?= e($me->role) ?></span>
        </span>
        <form method="post" action="<?= e(url('/logout')) ?>" class="inline">
          <?= Csrf::field() ?>
          <button class="btn ghost sm">Đăng xuất</button>
        </form>
      <?php else: ?>
        <a class="btn ghost sm" href="<?= e(url('/login')) ?>">Đăng nhập</a>
        <a class="btn sm" href="<?= e(url('/register')) ?>">Đăng ký</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="wrap">
<?php foreach (Flash::take() as $f): ?>
  <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
<?php endforeach; ?>
<?= $content ?>
</main>
<footer class="foot wrap">ClubHub · PHPLab04 Requirement · OOP · MVC · Routing</footer>
</body>
</html>
