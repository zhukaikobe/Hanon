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
$direction = (int) post('direction', 0);

try {
    $spec = Crud::spec($entity);
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('未知的栏目类型');
}

if (!Crud::move($entity, $id, $direction)) {
    flash('排序未变更（已到边界或条目不存在）。', 'error');
}
redirect(url('admin/list.php?entity=' . $entity));
