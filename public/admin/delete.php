<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    http_response_code(403);
    exit('请求无效');
}

$entity = (string) post('entity', '');
$id = (int) post('id', 0);

try {
    $spec = Crud::spec($entity);
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('未知的栏目类型');
}

if ($id > 0 && Crud::delete($entity, $id)) {
    flash($spec['label'] . '已删除。');
} else {
    flash('删除失败，请确认条目是否存在。', 'error');
}
redirect(url('admin/list.php?entity=' . $entity));
