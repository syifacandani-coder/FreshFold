<?php
// Pengaturan sesi + helper login. Di-include oleh index.php, api.php, login.php, logout.php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Cek password terhadap nilai tersimpan di database. Mendukung:
// bcrypt ($2y$...), MD5 (32 karakter hex), dan teks biasa (data lama).
function verify_password(string $raw, string $stored): bool
{
    if ($stored === '' || $raw === '') return false;
    if (!empty(password_get_info($stored)['algo'])) return password_verify($raw, $stored);
    if (preg_match('/^[a-f0-9]{32}$/i', $stored)) return hash_equals(strtolower($stored), md5($raw));
    return hash_equals($stored, $raw);
}

function is_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

// Untuk halaman biasa: arahkan ke login jika belum masuk
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Untuk API: balas 401 (JSON) jika belum masuk
function require_login_api(): void
{
    if (!is_logged_in()) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'auth'    => false,
            'message' => 'Sesi berakhir, silakan login kembali',
        ]);
        exit;
    }
}
