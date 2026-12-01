<?php
declare(strict_types=1);

function admin_header(string $title, string $active = ''): void
{
    $menu = [
        '概览' => [
            ['key' => 'dashboard', 'label' => '控制台', 'href' => url('admin/index.php')],
        ],
        '内容维护' => [
            ['key' => 'settings', 'label' => '基础信息', 'href' => url('admin/settings.php')],
            ['key' => 'nav', 'label' => '导航栏目', 'href' => url('admin/list.php?entity=nav')],
            ['key' => 'banner', 'label' => '首页轮播', 'href' => url('admin/list.php?entity=banner')],
            ['key' => 'card', 'label' => '三宫格入口', 'href' => url('admin/list.php?entity=card')],
            ['key' => 'news', 'label' => '首页新闻', 'href' => url('admin/list.php?entity=news')],
            ['key' => 'footer_column', 'label' => '页脚栏目', 'href' => url('admin/list.php?entity=footer_column')],
            ['key' => 'footer_link', 'label' => '页脚链接', 'href' => url('admin/list.php?entity=footer_link')],
        ],
        '资源与账户' => [
            ['key' => 'image', 'label' => '图片资源', 'href' => url('admin/list.php?entity=image')],
            ['key' => 'account', 'label' => '修改密码', 'href' => url('admin/account.php')],
        ],
    ];
    ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title><?= e($title) ?> · 海能技术后台</title>
      <link rel="stylesheet" href="<?= url('assets/css/tokens.css') ?>">
      <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
      <script src="<?= url('assets/js/admin.js') ?>" defer></script>
    </head>
    <body>
    <div class="admin-shell">
      <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-logo" href="<?= url('admin/index.php') ?>">
          <span class="admin-logo__mark">H</span>
          <span><strong>海能技术</strong><small>内容管理系统</small></span>
        </a>
        <nav class="admin-menu" aria-label="后台导航">
          <?php foreach ($menu as $group => $items): ?>
            <div class="admin-menu__group">
              <p><?= e($group) ?></p>
              <?php foreach ($items as $item): ?>
                <a href="<?= e($item['href']) ?>" class="<?= $active === $item['key'] ? 'is-active' : '' ?>"><?= e($item['label']) ?></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar__foot">
          <a href="<?= url() ?>" target="_blank" rel="noopener">查看官网 ↗</a>
          <a href="<?= url('admin/logout.php') ?>">退出登录</a>
        </div>
      </aside>
      <div class="admin-main">
        <header class="admin-topbar">
          <button class="admin-menu-toggle" type="button" aria-label="展开菜单" aria-expanded="false">☰</button>
          <h1><?= e($title) ?></h1>
          <span class="admin-user"><?= e($_SESSION['admin_name'] ?? '管理员') ?></span>
        </header>
        <div class="admin-content">
          <?php foreach (take_flash() as $flash): ?>
            <div class="admin-alert admin-alert--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
          <?php endforeach; ?>
    <?php
}

function admin_footer(): void
{
    ?>
        </div>
      </div>
    </div>
    </body>
    </html>
    <?php
}
