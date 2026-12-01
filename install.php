<?php
declare(strict_types=1);
session_start();

$configFile = __DIR__ . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('站点尚未配置：请把 config/config.example.php 复制为 config/config.php，并填写数据库账号与站点信息。');
}
$config = require $configFile;
$db = $config['db'];
define('BASE_URL', '/');
require_once __DIR__ . '/app/helpers.php';

if (empty($_SESSION['install_token'])) {
    $_SESSION['install_token'] = bin2hex(random_bytes(16));
}

$message = '';
$error = '';

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;port=%d;charset=%s', $db['host'], (int) $db['port'], $db['charset']),
        $db['user'],
        $db['pass'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $exception) {
    $pdo = null;
    $error = '无法连接 MySQL：' . $exception->getMessage();
}

$installed = false;
if ($pdo !== null) {
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name = ?'
    );
    $stmt->execute([$db['name'], 'hn_admin_user']);
    $installed = (int) $stmt->fetchColumn() > 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['token'] ?? '');
    if (!hash_equals($_SESSION['install_token'], $token)) {
        $error = '安装令牌校验失败，请刷新页面重试。';
    } elseif ($pdo === null) {
        $error = '数据库不可用， installation 中止。';
    } elseif ($installed) {
        $error = '站点已安装，请勿重复执行。请删除 install.php 以保证安全。';
    } else {
        try {
            $runSql = static function (PDO $connection, string $file): void {
                $sql = file_get_contents($file);
                if ($sql === false) {
                    throw new RuntimeException('无法读取 SQL 文件：' . $file);
                }
                foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [] as $statement) {
                    $statement = trim($statement);
                    if ($statement !== '') {
                        $connection->exec($statement);
                    }
                }
            };
            $runSql($pdo, __DIR__ . '/database/schema.sql');
            $runSql($pdo, __DIR__ . '/database/seed.sql');
            $insert = $pdo->prepare(
                'INSERT INTO hn_admin_user (username, password_hash, real_name) VALUES (?, ?, ?)'
            );
            $insert->execute([
                $config['default_admin']['username'],
                password_hash($config['default_admin']['password'], PASSWORD_DEFAULT),
                '站点管理员',
            ]);
            $message = '安装完成。请立即删除 install.php，然后使用账号 admin / ' . $config['default_admin']['password'] . ' 登录后台。';
            $installed = true;
        } catch (Throwable $exception) {
            $error = '安装失败：' . $exception->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>站点安装 · 海能技术官网</title>
  <link rel="stylesheet" href="/assets/css/tokens.css">
  <style>
    body { margin: 0; background: var(--color-bg-alt); color: var(--color-text); font: 16px/1.7 var(--font-body); }
    main { max-width: 40rem; margin: 8vh auto; padding: 2rem; background: var(--color-surface); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); }
    h1 { font: 700 1.75rem var(--font-display); margin: 0 0 1rem; }
    code { background: var(--color-bg-alt); padding: 0.1rem 0.35rem; border-radius: var(--radius-xs); }
    button { margin-top: 1.5rem; padding: 0.75rem 1.5rem; border: 0; border-radius: var(--radius-sm); background: var(--color-primary); color: #fff; font-weight: 700; cursor: pointer; }
    .msg { padding: 1rem; border-radius: var(--radius-sm); background: var(--color-primary-soft); }
    .err { padding: 1rem; border-radius: var(--radius-sm); background: var(--color-danger); color: #fff; }
    li { margin-bottom: 0.5rem; }
  </style>
</head>
<body>
<main>
  <h1>海能技术官网 · 初始化安装</h1>
  <?php if ($message !== ''): ?><p class="msg"><?= e($message) ?></p><?php endif; ?>
  <?php if ($error !== ''): ?><p class="err"><?= e($error) ?></p><?php endif; ?>
  <?php if ($installed): ?>
    <p>站点数据库已就绪。为安全起见，请删除项目根目录下的 <code>install.php</code>。</p>
    <p><a href="/admin/login.php">前往后台登录 →</a></p>
  <?php else: ?>
    <p>本操作将创建数据库 <code><?= e($db['name']) ?></code>、全部数据表并写入初始内容（含原站栏目、轮播、新闻、页脚与图片 URL）。</p>
    <ul>
      <li>MySQL 账号：<code><?= e($db['user']) ?></code></li>
      <li>目标数据库：<code><?= e($db['name']) ?></code></li>
      <li>后台初始账号：<code><?= e($config['default_admin']['username']) ?></code></li>
    </ul>
    <form method="post">
      <input type="hidden" name="token" value="<?= e($_SESSION['install_token']) ?>">
      <button type="submit">开始安装</button>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
