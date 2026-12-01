<?php
declare(strict_types=1);

final class Crud
{
    public static function spec(string $entity): array
    {
        $specs = require __DIR__ . '/entities.php';
        if (!isset($specs[$entity])) {
            throw new InvalidArgumentException('未知的实体：' . $entity);
        }
        return $specs[$entity];
    }

    public static function all(string $entity): array
    {
        $spec = self::spec($entity);
        return Database::pdo()->query(
            'SELECT * FROM ' . $spec['table'] . ' ORDER BY ' . $spec['order']
        )->fetchAll();
    }

    public static function find(string $entity, int $id): ?array
    {
        $spec = self::spec($entity);
        $stmt = Database::pdo()->prepare('SELECT * FROM ' . $spec['table'] . ' WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function options(string $name, int $selfId = 0): array
    {
        if ($name === 'targets') {
            return [['value' => '_self', 'label' => '当前窗口'], ['value' => '_blank', 'label' => '新窗口']];
        }
        if ($name === 'nav_parents') {
            $stmt = Database::pdo()->prepare(
                'SELECT id, title FROM hn_nav WHERE parent_id = 0 AND id <> ? ORDER BY sort_order ASC'
            );
            $stmt->execute([$selfId]);
            $rows = $stmt->fetchAll();
        } elseif ($name === 'footer_columns') {
            $rows = Database::pdo()->query('SELECT id, title FROM hn_footer_column ORDER BY sort_order ASC')->fetchAll();
        } else {
            return [];
        }
        $options = [['value' => 0, 'label' => '— 无 —']];
        foreach ($rows as $row) {
            $options[] = ['value' => (int) $row['id'], 'label' => $row['title']];
        }
        return $options;
    }

    public static function save(string $entity, array $input, ?int $id): array
    {
        $spec = self::spec($entity);
        $values = [];
        foreach ($spec['fields'] as $key => $field) {
            $type = $field['type'];
            $raw = $input[$key] ?? null;
            if ($type === 'checkbox') {
                $values[$key] = $raw === null ? 0 : 1;
            } elseif ($type === 'lines') {
                $values[$key] = lines_to_links((string) ($raw ?? ''));
            } elseif ($type === 'date') {
                $date = trim((string) ($raw ?? ''));
                $values[$key] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null;
            } elseif ($type === 'number') {
                $values[$key] = (int) ($raw ?? 0);
            } else {
                $text = trim((string) ($raw ?? ''));
                if (!empty($field['max'])) {
                    $text = mb_substr($text, 0, (int) $field['max']);
                }
                if ($type === 'url') {
                    $text = safe_url($text);
                }
                if (!empty($field['required']) && $text === '') {
                    return [false, '请填写：' . $field['label']];
                }
                $values[$key] = $text;
            }
        }

        $pdo = Database::pdo();
        try {
            if ($id === null) {
                $columns = array_keys($values);
                $sql = 'INSERT INTO ' . $spec['table'] . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', array_fill(0, count($columns), '?')) . ')';
                $stmt = $pdo->prepare($sql);
                $stmt->execute(array_values($values));
                return [true, '新增成功', (int) $pdo->lastInsertId()];
            }
            $sets = [];
            foreach (array_keys($values) as $key) {
                $sets[] = $key . ' = ?';
            }
            $sets[] = 'updated_at = NOW(3)';
            $params = array_values($values);
            $params[] = $id;
            $stmt = $pdo->prepare('UPDATE ' . $spec['table'] . ' SET ' . implode(', ', $sets) . ' WHERE id = ?');
            $stmt->execute($params);
            return [true, '保存成功'];
        } catch (PDOException $exception) {
            return [false, '保存失败：' . $exception->getMessage()];
        }
    }

    public static function delete(string $entity, int $id): bool
    {
        $spec = self::spec($entity);
        $stmt = Database::pdo()->prepare('DELETE FROM ' . $spec['table'] . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public static function move(string $entity, int $id, int $direction): bool
    {
        $spec = self::spec($entity);
        $rows = self::all($entity);
        $index = null;
        foreach ($rows as $i => $row) {
            if ((int) $row['id'] === $id) {
                $index = $i;
                break;
            }
        }
        if ($index === null) {
            return false;
        }
        $target = $index + $direction;
        if ($target < 0 || $target >= count($rows)) {
            return false;
        }
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $a = $rows[$index];
            $b = $rows[$target];
            $stmt = $pdo->prepare('UPDATE ' . $spec['table'] . ' SET sort_order = ?, updated_at = NOW(3) WHERE id = ?');
            $stmt->execute([(int) $b['sort_order'], (int) $a['id']]);
            $stmt->execute([(int) $a['sort_order'], (int) $b['id']]);
            $pdo->commit();
            return true;
        } catch (PDOException $exception) {
            $pdo->rollBack();
            return false;
        }
    }
}
