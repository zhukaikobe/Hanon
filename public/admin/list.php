<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();
require __DIR__ . '/_layout.php';

$entity = (string) get('entity', '');
try {
    $spec = Crud::spec($entity);
} catch (InvalidArgumentException $exception) {
    http_response_code(404);
    exit('未知的栏目类型');
}

$rows = Crud::all($entity);
$columnTitles = [
    'title' => '标题', 'code' => '标识', 'subtitle' => '副标题', 'url' => '链接',
    'image_url' => '图片 URL', 'link_url' => '跳转链接', 'publish_date' => '日期',
    'sort_order' => '排序', 'is_active' => '状态', 'column_id' => '所属栏目', 'label' => '名称',
    'category' => '分类',
];
$footerColumns = [];
if ($entity === 'footer_link') {
    foreach (Database::pdo()->query('SELECT id, title FROM hn_footer_column')->fetchAll() as $column) {
        $footerColumns[(int) $column['id']] = $column['title'];
    }
}

admin_header($spec['label'], $entity);
?>
<section class="admin-card">
  <div class="admin-card__head">
    <h2><?= e($spec['label']) ?>（<?= count($rows) ?>）</h2>
    <a class="btn btn--primary" href="<?= url('admin/edit.php?entity=' . $entity) ?>">+ 新增</a>
  </div>
  <?php if ($rows === []): ?>
    <p class="hint">暂无内容，点击右上角新增。</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <?php foreach ($spec['columns'] as $column): ?>
              <th><?= e($columnTitles[$column] ?? $column) ?></th>
            <?php endforeach; ?>
            <th>操作</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <?php foreach ($spec['columns'] as $column): ?>
                <td<?= str_ends_with($column, '_url') ? ' class="cell-image"' : '' ?>>
                  <?php if ($column === 'is_active'): ?>
                    <span class="badge<?= (int) $row[$column] === 0 ? ' badge--off' : '' ?>"><?= (int) $row[$column] === 1 ? '启用' : '停用' ?></span>
                  <?php elseif ($column === 'column_id'): ?>
                    <?= e($footerColumns[(int) $row[$column]] ?? '未知栏目') ?>
                  <?php elseif ($column === 'sort_order'): ?>
                    <?= (int) $row[$column] ?>
                  <?php else: ?>
                    <?= e($row[$column]) ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td class="cell-actions">
                <a class="btn btn--small" href="<?= url('admin/edit.php?entity=' . $entity . '&id=' . (int) $row['id']) ?>">编辑</a>
                <form method="post" action="<?= url('admin/move.php') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="entity" value="<?= e($entity) ?>">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button class="btn btn--small" type="submit" name="direction" value="-1" aria-label="上移">↑</button>
                  <button class="btn btn--small" type="submit" name="direction" value="1" aria-label="下移">↓</button>
                </form>
                <form method="post" action="<?= url('admin/delete.php') ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="entity" value="<?= e($entity) ?>">
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                  <button class="btn btn--small btn--danger" type="submit" data-confirm="确定删除「<?= e($row['title'] ?? $row['label'] ?? '此项') ?>」吗？此操作不可撤销。">删除</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
<?php
admin_footer();
