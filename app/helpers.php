<?php
// app/helpers.php

// ─────────────────────────────────────────────────────────────
//  Session helpers
// ─────────────────────────────────────────────────────────────

function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => false,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

function isAdmin(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect('/login');
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        setFlash('error', 'Akses ditolak. Halaman ini hanya untuk admin.');
        redirect('/dashboard');
    }
}

// ─────────────────────────────────────────────────────────────
//  Flash messages
// ─────────────────────────────────────────────────────────────

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): array|null
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// ─────────────────────────────────────────────────────────────
//  Redirect & render
// ─────────────────────────────────────────────────────────────

function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function render(string $view, array $data = []): void
{
    extract($data);
    $viewFile = __DIR__ . '/views/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(500);
        die("View not found: $view");
    }
    require $viewFile;
}

// ─────────────────────────────────────────────────────────────
//  UI helpers
// ─────────────────────────────────────────────────────────────

/**
 * Returns Bootstrap badge class + icon for a request status.
 */
function statusBadge(string $status): string
{
    return match($status) {
        'pending'  => '<span class="badge badge-pending"><i class="bi bi-clock me-1"></i>Pending</span>',
        'urgent'   => '<span class="badge badge-urgent"><i class="bi bi-exclamation-circle me-1"></i>Urgent</span>',
        'approved' => '<span class="badge badge-approved"><i class="bi bi-check-circle me-1"></i>Approved</span>',
        default    => '<span class="badge bg-secondary">' . htmlspecialchars($status) . '</span>',
    };
}

/**
 * Returns Bootstrap badge for priority.
 */
function priorityBadge(string $priority): string
{
    return match($priority) {
        'high'   => '<span class="badge bg-danger bg-opacity-15 text-danger border border-danger border-opacity-25 fw-semibold">🔴 High</span>',
        'medium' => '<span class="badge bg-warning bg-opacity-15 text-warning border border-warning border-opacity-25 fw-semibold">🟡 Medium</span>',
        'low'    => '<span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 fw-semibold">🟢 Low</span>',
        default  => '<span class="badge bg-secondary">' . htmlspecialchars($priority) . '</span>',
    };
}

/**
 * Human-readable "time ago".
 */
function timeAgo(string $datetime): string
{
    $now   = new DateTime();
    $past  = new DateTime($datetime);
    $diff  = $now->diff($past);

    if ($diff->y > 0) return $diff->y . ' tahun lalu';
    if ($diff->m > 0) return $diff->m . ' bulan lalu';
    if ($diff->d > 0) return $diff->d . ' hari lalu';
    if ($diff->h > 0) return $diff->h . ' jam lalu';
    if ($diff->i > 0) return $diff->i . ' menit lalu';
    return 'Baru saja';
}

/**
 * Escape HTML output.
 */
function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Truncate a string.
 */
function truncate(string $str, int $len = 80): string
{
    return mb_strlen($str) > $len ? mb_substr($str, 0, $len) . '…' : $str;
}

/**
 * Pagination URL builder.
 */
function pageUrl(int $page, array $filters = []): string
{
    $q = array_filter(array_merge($filters, ['page' => $page]));
    return BASE_URL . '/requests?' . http_build_query($q);
}
