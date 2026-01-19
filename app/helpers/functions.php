<?php
/**
 * Global Helper Functions
 */

use App\Config\Database;

/**
 * Get base URL
 */
function base_url(string $path = ''): string
{
    return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Redirect to URL
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Redirect to route
 */
function redirect_to(string $path): void
{
    redirect(base_url($path));
}

/**
 * Render view
 */
function view(string $name, array $data = []): void
{
    extract($data);
    
    $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $name) . '.php';
    
    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        throw new Exception("View not found: {$name}");
    }
}

/**
 * Include partial view
 */
function partial(string $name, array $data = []): void
{
    view('partials/' . $name, $data);
}

/**
 * Escape HTML
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Get old input value
 */
function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old_input'][$key] ?? $default;
}

/**
 * Set old input
 */
function set_old_input(array $data): void
{
    $_SESSION['old_input'] = $data;
}

/**
 * Clear old input
 */
function clear_old_input(): void
{
    unset($_SESSION['old_input']);
}

/**
 * Get/set flash message
 */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

/**
 * Check if user is authenticated
 */
function auth(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get authenticated user
 */
function user(): ?array
{
    if (!auth()) return null;
    
    if (!isset($_SESSION['user_data'])) {
        $db = Database::getInstance();
        $user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
        $_SESSION['user_data'] = $user;
    }
    
    return $_SESSION['user_data'];
}

/**
 * Get user ID
 */
function user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Generate CSRF token
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Generate CSRF input field
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . csrf_token() . '">';
}

/**
 * Verify CSRF token
 */
function verify_csrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Generate UUID v4
 */
function uuid(): string
{
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

/**
 * Generate secure random string
 */
function random_string(int $length = 32): string
{
    return bin2hex(random_bytes($length / 2));
}

/**
 * Format date
 */
function format_date(string $date, string $format = 'M d, Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Format datetime
 */
function format_datetime(string $date, string $format = 'M d, Y H:i'): string
{
    return date($format, strtotime($date));
}

/**
 * Time ago format
 */
function time_ago(string $datetime): string
{
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return format_date($datetime);
}

/**
 * JSON response
 */
function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Get request method
 */
function request_method(): string
{
    return $_SERVER['REQUEST_METHOD'];
}

/**
 * Check if request is POST
 */
function is_post(): bool
{
    return request_method() === 'POST';
}

/**
 * Check if request is AJAX
 */
function is_ajax(): bool
{
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Get client IP
 */
function client_ip(): string
{
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    }
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

/**
 * Get input value
 */
function input(string $key, mixed $default = null): mixed
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

/**
 * Get all input
 */
function all_input(): array
{
    return array_merge($_GET, $_POST);
}

/**
 * Encrypt data
 */
function encrypt(string $data): string
{
    $key = APP_KEY;
    $iv = random_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

/**
 * Decrypt data
 */
function decrypt(string $data): string|false
{
    $key = APP_KEY;
    $data = base64_decode($data);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
}

/**
 * Log activity
 */
function log_activity(string $action, ?string $description = null, ?array $metadata = null): void
{
    if (!auth()) return;
    
    $db = Database::getInstance();
    $db->insert('activity_logs', [
        'user_id' => user_id(),
        'action' => $action,
        'description' => $description,
        'ip_address' => client_ip(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        'metadata' => $metadata ? json_encode($metadata) : null,
    ]);
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100, string $suffix = '...'): string
{
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . $suffix;
}

/**
 * Format number with K, M suffix
 */
function format_number(int $number): string
{
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    }
    if ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return (string) $number;
}

/**
 * Check if current URL matches
 */
function is_active(string $path): bool
{
    $currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $basePath = parse_url(APP_URL, PHP_URL_PATH);
    $currentPath = str_replace($basePath, '', $currentPath);
    
    return $currentPath === '/' . ltrim($path, '/');
}

/**
 * Active class helper
 */
function active_class(string $path, string $class = 'sidebar-link-active'): string
{
    return is_active($path) ? $class : '';
}
