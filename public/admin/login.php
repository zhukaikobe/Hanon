<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';

if (defined('DB_ERROR')) {
    http_response_code(503);
    exit('数据库未就绪，请先访问 /install.php 完成安装。');
}
if (Auth::check()) {
    redirect(url('admin/index.php'));
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $error = '表单令牌已过期，请刷新后重试。';
    } else {
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        if ((int) $_SESSION['login_attempts'] > 8) {
            $error = '尝试次数过多，请稍后再试。';
        } elseif (Auth::attempt((string) post('username', ''), (string) post('password', ''))) {
            unset($_SESSION['login_attempts']);
            flash('欢迎回来，' . $_SESSION['admin_name']);
            redirect(url('admin/index.php'));
        } else {
            $error = '账号或密码不正确。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>后台登录 · 海能技术</title>
  <link rel="stylesheet" href="<?= url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head>
<body class="login-page">
  <main class="login-box">
    <h1>海能技术 · 内容管理</h1>
    <p>维护官网基础信息、栏目内容、轮播图与图片资源</p>
    <?php if ($error !== ''): ?><div class="admin-alert admin-alert--error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" autocomplete="on">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="form-field">
          <label for="username">账号</label>
          <input id="username" name="username" type="text" required autocomplete="username" value="<?= e(post('username', '')) ?>">
        </div>
        <div class="form-field">
          <label for="password">密码</label>
          <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
      </div>
      <div class="form-actions"><button class="btn btn--primary" type="submit">登录后台</button></div>
      <p class="hint"><a href="<?= url() ?>">← 返回官网</a></p>
    </form>
  </main>
</body>
</html>
