<p class="crumb"><a href="<?= e(url('/products')) ?>">← Sản phẩm</a></p>
<section class="panel detail">
  <div class="detail-img">
    <?php if ($product->image()): ?>
      <img src="<?= e(asset('uploads/products/' . $product->image())) ?>" alt="<?= e($product->name()) ?>">
    <?php else: ?>
      <span class="noimg">Chưa có ảnh</span>
    <?php endif; ?>
  </div>
  <div>
    <p class="muted small">Mã sản phẩm #<?= $product->id() ?></p>
    <h1><?= e($product->name()) ?></h1>
    <p class="price big"><?= money($product->price()) ?></p>
    <p><?= $product->inStock() ? 'Còn ' . $product->qty() . ' sản phẩm' : '<span class="out">Hết hàng</span>' ?></p>
  </div>
</section>