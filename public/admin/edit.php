<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();
require __DIR__ . '/_layout.php';

$entity = (string) get('entity', (string) post('entity', ''));
try {
    $spec = Crud::spec($entity);
} catch (InvalidArgumentException $exception) {
    http_response_code(404);
    exit('未知的栏目类型');
}
$id = (int) (get('id', post('id', 0)) ?: 0);
$row = $id > 0 ? Crud::find($entity, $id) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        flash('表单令牌已过期，请刷新后重试。', 'error');
    } else {
        [$ok, $message] = Crud::save($entity, $_POST, $id > 0 ? $id : null);
        flash($message, $ok ? 'success' : 'error');
        if ($ok) {
            redirect(url('admin/list.php?entity=' . $entity));
        }
    }
}

admin_header(($row ? '编辑' : '新增') . $spec['label'], $entity);
?>
<form method="post">
  <?= csrf_field() ?>
  <?php if ($id > 0): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
  <section class="admin-card">
    <div class="form-grid">
      <?php foreach ($spec['fields'] as $key => $field): ?>
        <?php
        $type = $field['type'];
        $value = $row[$key] ?? ($field['default'] ?? '');
        $full = in_array($type, ['lines', 'textarea'], true) ? ' form-field--full' : '';
        $required = !empty($field['required']) ? ' required' : '';
        ?>
        <?php if ($type === 'checkbox'): ?>
          <div class="form-field form-field--check">
            <input id="field-<?= e($key) ?>" type="checkbox" name="<?= e($key) ?>" value="1"<?= (int) $value === 1 ? ' checked' : '' ?>>
            <label for="field-<?= e($key) ?>"><?= e($field['label']) ?></label>
          </div>
        <?php elseif ($type === 'select'): ?>
          <div class="form-field">
            <label for="field-<?= e($key) ?>"><?= e($field['label']) ?></label>
            <select id="field-<?= e($key) ?>" name="<?= e($key) ?>"<?= $required ?>>
              <?php foreach (Crud::options((string) ($field['options'] ?? ''), $id) as $option): ?>
                <option value="<?= (int) $option['value'] ?>"<?= (int) $value === (int) $option['value'] ? ' selected' : '' ?>><?= e($option['label']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php elseif ($type === 'lines'): ?>
          <div class="form-field<?= $full ?>">
            <label for="field-<?= e($key) ?>"><?= e($field['label']) ?></label>
            <textarea id="field-<?= e($key) ?>" name="<?= e($key) ?>"><?= e(links_to_lines((string) ($value ?? ''))) ?></textarea>
            <span class="hint">示例：产品中心|/yiqi/yiqitj，每行一个入口。</span>
          </div>
        <?php else: ?>
          <div class="form-field">
            <label for="field-<?= e($key) ?>"><?= e($field['label']) ?></label>
            <input id="field-<?= e($key) ?>" type="<?= e($type === 'number' ? 'number' : ($type === 'date' ? 'date' : ($type === 'url' ? 'url' : 'text'))) ?>" name="<?= e($key) ?>" value="<?= e($value) ?>"<?= str_contains($key, 'url') ? ' data-image-preview="#preview-' . e($key) . '"' : '' ?><?= $required ?>>
            <?php if (str_contains($key, 'url')): ?>
              <div class="image-preview">
                <img id="preview-<?= e($key) ?>" src="<?= e($value) ?>" alt="图片预览" data-placeholder="<?= url('assets/images/placeholder.svg') ?>">
                <span class="hint">支持原站远程 URL 或站点内路径</span>
              </div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <div class="form-actions">
      <button class="btn btn--primary" type="submit">保存</button>
      <a class="btn" href="<?= url('admin/list.php?entity=' . $entity) ?>">返回列表</a>
    </div>
  </section>
</form>
<?php
admin_footer();
