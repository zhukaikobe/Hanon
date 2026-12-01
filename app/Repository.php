<?php
declare(strict_types=1);

final class Repository
{
    private static array $settingsCache = [];

    public static function settings(): array
    {
        if (self::$settingsCache === []) {
            $rows = Database::pdo()->query('SELECT setting_key, setting_value FROM hn_setting')->fetchAll();
            foreach ($rows as $row) {
                self::$settingsCache[$row['setting_key']] = $row['setting_value'];
            }
        }
        return self::$settingsCache;
    }

    public static function setting(string $key, string $default = ''): string
    {
        $settings = self::settings();
        return $settings[$key] ?? $default;
    }

    public static function navTree(): array
    {
        $rows = Database::pdo()->query(
            'SELECT id, parent_id, title, url, target FROM hn_nav WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        $children = [];
        foreach ($rows as $row) {
            $children[(int) $row['parent_id']][] = $row;
        }
        return $children;
    }

    public static function banners(): array
    {
        return Database::pdo()->query(
            'SELECT title, image_url, link_url FROM hn_banner WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    public static function cards(): array
    {
        return Database::pdo()->query(
            'SELECT code, title, subtitle, image_url, links FROM hn_card WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    public static function news(int $limit = 3): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT title, url, image_url, publish_date FROM hn_news WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT ' . $limit
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function footer(): array
    {
        $columns = Database::pdo()->query(
            'SELECT id, title FROM hn_footer_column WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        $links = Database::pdo()->query(
            'SELECT id, column_id, label, url, image_url FROM hn_footer_link WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        $grouped = [];
        foreach ($links as $link) {
            $grouped[(int) $link['column_id']][] = $link;
        }
        foreach ($columns as &$column) {
            $column['links'] = $grouped[(int) $column['id']] ?? [];
        }
        unset($column);
        return $columns;
    }

    public static function images(): array
    {
        return Database::pdo()->query('SELECT * FROM hn_image ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function counts(): array
    {
        $tables = ['hn_nav', 'hn_banner', 'hn_card', 'hn_news', 'hn_footer_link', 'hn_image'];
        $counts = [];
        foreach ($tables as $table) {
            $counts[$table] = (int) Database::pdo()->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
        }
        return $counts;
    }
}
