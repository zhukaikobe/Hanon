<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();
require __DIR__ . '/_layout.php';

$groups = [
    'basic' => ['title' => '站点基础', 'fields' => [
        'site_name' => '站点名称', 'site_slogan' => '站点标语',
    ]],
    'seo' => ['title' => 'SEO 信息', 'fields' => [
        'seo_title' => '页面标题', 'seo_keywords' => '关键词', 'seo_description' => '页面描述',
    ]],
    'topbar' => ['title' => '顶部工具栏', 'fields' => [
        'brand_cn' => '品牌文字', 'brand_number' => '品牌编号', 'email_url' => '邮箱入口链接', 'language_text' => '语言按钮文字',
    ]],
    'function' => ['title' => '功能地址', 'fields' => [
        'search_action' => '搜索提交地址',
    ]],
    'language' => ['title' => '多语言链接', 'fields' => [
        'lang_cn_url' => '中文站点地址', 'lang_cn_flag' => '中文旗帜图', 'lang_en_url' => '英文站点地址', 'lang_en_flag' => '英文旗帜图', 'lang_ru_url' => '俄文站点地址', 'lang_ru_flag' => '俄文旗帜图',
    ]],
    'image' => ['title' => '图片与二维码', 'fields' => [
        'logo_url' => '站点 Logo', 'email_icon' => '邮箱图标', 'phone_icon' => '电话图标', 'wechat_icon' => '微信图标', 'qr_phone' => '官网移动端二维码', 'qr_wechat' => '官方微信二维码', 'more_icon' => '了解更多图标',
    ]],
    'footer' => ['title' => '页脚信息', 'fields' => [
        'phone' => '联系电话', 'address' => '联系地址（可用 &lt;br&gt; 换行）', 'icp' => '备案号', 'copyright' => '版权信息',
    ]],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        flash('表单令牌已过期，请刷新后重试。', 'error');
    } else {
        $pdo = Database::pdo();
        $stmt = $pdo->prepare(
            'INSERT INTO hn_setting (setting_key, setting_value, group_name, sort_order) VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), group_name = VALUES(group_name)'
        );
        $order = 0;
        foreach ($groups as $groupKey => $group) {
            foreach ($group['fields'] as $key => $label) {
                $order += 10;
                $stmt->execute([$key, trim((string) post($key, '')), $groupKey, $order]);
            }
        }
        Repository::settings();
        flash('基础信息已保存。');
    }
    redirect(url('admin/settings.php'));
}

$settings = Repository::settings();
admin_header('基础信息', 'settings');
?>
<form method="post">
  <?= csrf_field() ?>
  <?php foreach ($groups as $groupKey => $group): ?>
    <section class="admin-card">
      <div class="admin-card__head"><h2><?= e($group['title']) ?></h2></div>
      <div class="form-grid">
        <?php foreach ($group['fields'] as $key => $label): ?>
          <div class="form-field">
            <label for="field-<?= e($key) ?>"><?= $label ?></label>
            <input id="field-<?= e($key) ?>" type="text" name="<?= e($key) ?>" value="<?= e($settings[$key] ?? '') ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
  <div class="form-actions"><button class="btn btn--primary" type="submit">保存全部设置</button></div>
</form>
<?php
admin_footer();
