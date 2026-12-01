<?php
declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        return BASE_URL . ltrim($path, '/');
    }
}

if (!function_exists('link_url')) {
    function link_url(string $url): string
    {
        $url = trim($url);
        if ($url === '' || $url[0] === '#') {
            return $url === '' ? '#' : $url;
        }
        if (preg_match('#^https?://#i', $url) === 1 || str_starts_with($url, 'mailto:')) {
            return $url;
        }
        return url($url);
    }
}

if (!function_exists('post')) {
    function post(string $key, mixed $default = ''): mixed
    {
        return $_POST[$key] ?? $default;
    }
}

if (!function_exists('get')) {
    function get(string $key, mixed $default = ''): mixed
    {
        return $_GET[$key] ?? $default;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_check')) {
    function csrf_check(): bool
    {
        $token = (string) post('csrf_token', '');
        return $token !== '' && hash_equals((string) ($_SESSION['csrf_token'] ?? ''), $token);
    }
}

if (!function_exists('flash')) {
    function flash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'][] = ['message' => $message, 'type' => $type];
    }
}

if (!function_exists('take_flash')) {
    function take_flash(): array
    {
        $items = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $items;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('safe_url')) {
    function safe_url(string $url): string
    {
        $url = trim($url);
        if ($url === '' || $url === '#') {
            return $url;
        }
        if (preg_match('#^(https?://|/|mailto:)#i', $url) === 1) {
            return $url;
        }
        return '/' . ltrim($url, '/');
    }
}

if (!function_exists('lines_to_links')) {
    function lines_to_links(string $text): string
    {
        $links = [];
        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = explode('|', $line, 2);
            $label = trim($parts[0]);
            $target = safe_url(trim($parts[1] ?? '#'));
            if ($label === '') {
                continue;
            }
            $links[] = ['label' => $label, 'url' => $target];
        }
        return json_encode($links, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
    }
}

if (!function_exists('links_to_lines')) {
    function links_to_lines(string $json): string
    {
        $links = json_decode($json, true);
        if (!is_array($links)) {
            return '';
        }
        $lines = [];
        foreach ($links as $link) {
            $lines[] = ($link['label'] ?? '') . '|' . ($link['url'] ?? '#');
        }
        return implode("\n", $lines);
    }
}

if (!function_exists('active_class')) {
    function active_class(bool $active, string $class = 'is-active'): string
    {
        return $active ? $class : '';
    }
}
