<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $cur  = (string)($_POST['current'] ?? '');
    $new  = (string)($_POST['new'] ?? '');
    $conf = (string)($_POST['confirm'] ?? '');

    $st = $pdo->prepare('SELECT * FROM admins WHERE id = ?');
    $st->execute([$_SESSION['admin_id']]);
    $row = $st->fetch();

    if (!$row || !password_verify($cur, $row['password_hash'])) {
        flash('error', 'Your current password is incorrect.');
    } elseif (strlen($new) < 8) {
        flash('error', 'Use at least 8 characters for the new password.');
    } elseif ($new !== $conf) {
        flash('error', 'The new passwords do not match.');
    } else {
        $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $row['id']]);
        session_regenerate_id(true);
        flash('success', 'Password changed.');
    }
    redirect('admin/account.php');
}

$pageTitle = 'Account';
require __DIR__ . '/../includes/admin_header.php';
?>
<div class="admin-head"><h1 class="page-title">Account</h1></div>
<p class="muted">Signed in as <strong><?= e($_SESSION['admin_user'] ?? '') ?></strong>.</p>
<form method="post" class="stack narrow-form">
  <?= csrf_field() ?>
  <label>Current password<input type="password" name="current" autocomplete="current-password" required></label>
  <label>New password<input type="password" name="new" autocomplete="new-password" minlength="8" required></label>
  <label>Confirm new password<input type="password" name="confirm" autocomplete="new-password" minlength="8" required></label>
  <button class="btn btn-solid" type="submit">Change password</button>
</form>
<?php require __DIR__ . '/../includes/admin_footer.php'; ?>
