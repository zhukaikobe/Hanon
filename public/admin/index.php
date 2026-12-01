<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();
require __DIR__ . '/_layout.php';

$counts = Repository::counts();
$labels = [
    'hn_nav' => '导航栏目',
    'hn_banner' => '轮播图',
    'hn_card' => '首页入口',
    'hn_news' => '新闻条目',
    'hn_footer_link' => '页脚链接',
    'hn_image' => '图片资源',
];

admin_header('控制台', 'dashboard');
?>
<div class="stat-grid">
  <?php foreach ($counts as $table => $count): ?>
    <div class="stat"><span><?= e($labels[$table]) ?></span><strong><?= (int) $count ?></strong></div>
  <?php endforeach; ?>
</div>

<div class="admin-card admin-card--spaced">
  <div class="admin-card__head"><h2>快速开始</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>任务</th><th>说明</th><th>操作</th></tr></thead>
      <tbody>
        <tr><td>维护基础信息</td><td>站点名称、SEO、二维码、地址电话、多语言链接</td><td><a class="btn btn--small" href="<?= url('admin/settings.php') ?>">前往</a></td></tr>
        <tr><td>调整栏目与轮播</td><td>导航栏目增删改排序、首页轮播图片与跳转</td><td><a class="btn btn--small" href="<?= url('admin/list.php?entity=nav') ?>">栏目</a> <a class="btn btn--small" href="<?= url('admin/list.php?entity=banner') ?>">轮播</a></td></tr>
        <tr><td>更新新闻与图片</td><td>首页新闻、图片资源库（沿用原站图片 URL）</td><td><a class="btn btn--small" href="<?= url('admin/list.php?entity=news') ?>">新闻</a> <a class="btn btn--small" href="<?= url('admin/list.php?entity=image') ?>">图片</a></td></tr>
      </tbody>
    </table>
  </div>
</div>
<?php
admin_footer();
