<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id || !is_customer() || ($_SESSION['last_order'] ?? 0) !== $id) {
    redirect('index.php');
}
$pageTitle = 'Order placed';
require __DIR__ . '/includes/header.php';
?>
<section class="block narrow center">
  <h1 class="page-title">Thank you. Your order is in.</h1>
  <p>Your order number is <strong>#<?= (int)$id ?></strong>. We will call you shortly to confirm delivery.</p>
  <p><a class="btn" href="<?= e(url('products.php')) ?>">Keep shopping</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
