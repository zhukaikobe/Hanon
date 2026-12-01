<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();
require __DIR__ . '/_layout.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = '表单令牌已过期，请刷新后重试。';
    } else {
        [$ok, $message] = Auth::changePassword((string) post('old_password', ''), (string) post('new_password', ''));
        if (!$ok) {
            $error = $message;
        }
    }
}

admin_header('修改密码', 'account');
?>
<?php if ($message !== ''): ?><div class="admin-alert admin-alert--success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="admin-alert admin-alert--error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="admin-card admin-card--narrow">
  <?= csrf_field() ?>
  <div class="form-grid">
    <div class="form-field form-field--full">
      <label for="old_password">原密码</label>
      <input id="old_password" type="password" name="old_password" required autocomplete="current-password">
    </div>
    <div class="form-field form-field--full">
      <label for="new_password">新密码</label>
      <input id="new_password" type="password" name="new_password" required minlength="8" autocomplete="new-password">
      <span class="hint">至少 8 位，建议使用大小写字母与数字组合。</span>
    </div>
  </div>
  <div class="form-actions"><button class="btn btn--primary" type="submit">更新密码</button></div>
</form>
<?php
admin_footer();
