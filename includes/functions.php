<?php
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . $path); exit; }
function rupiah(int|float|string $value): string { return 'Rp' . number_format((float)$value, 0, ',', '.'); }
function product_image_url(?string $image): string {
    if (!$image) return '';
    if (preg_match('~^https?://~i', $image)) return $image;
    return BASE_URL . '/' . ltrim($image, '/');
}
function csrf_token(): string {
    if (empty($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(32));
    return $_SESSION['_token'];
}
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['_token'] ?? '', $_POST['_token'] ?? '')) {
        http_response_code(419); exit('Sesi formulir kedaluwarsa. Silakan kembali dan coba lagi.');
    }
}
function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) { $_SESSION['_flash'][$key] = $message; return null; }
    $value = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $value;
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('/login.php'); }
function require_admin(): void {
    require_login();
    if ((current_user()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Akses ditolak.'); }
}
function deny_admin_store_access(): void {
    if ((current_user()['role'] ?? '') === 'admin') redirect('/admin/index.php');
}
function cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}
function setting(string $key, string $default = ''): string {
    try {
        $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $stmt->execute([$key]); return (string)($stmt->fetchColumn() ?: $default);
    } catch (Throwable) { return $default; }
}
