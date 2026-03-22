<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: DM Sans + DM Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --bs-font-sans-serif: 'DM Sans', sans-serif;
            --brand-50:  #eff6ff;
            --brand-100: #dbeafe;
            --brand-500: #3b82f6;
            --brand-600: #2563eb;
            --brand-700: #1d4ed8;
            --sidebar-w: 250px;
            --topbar-h:  60px;
            --surface:   #f8fafc;
            --card-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --card-shadow-hover: 0 8px 24px rgba(0,0,0,.10);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            min-height: 100vh;
            color: #1e293b;
        }

        /* ── Topbar ── */
        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            gap: 1rem;
        }

        .topbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--brand-600);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: .45rem;
            width: var(--sidebar-w);
        }

        .topbar-brand .dot {
            width: 8px; height: 8px;
            background: var(--brand-500);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: .5; transform: scale(1.3); }
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: .5rem;
            background: var(--brand-50);
            border: 1px solid var(--brand-100);
            border-radius: 2rem;
            padding: .3rem .85rem .3rem .4rem;
            font-size: .82rem;
            font-weight: 500;
            color: var(--brand-700);
        }

        .user-chip .avatar {
            width: 26px; height: 26px;
            background: var(--brand-600);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .7rem;
            font-weight: 700;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: var(--topbar-h);
            left: 0;
            width: var(--sidebar-w);
            height: calc(100vh - var(--topbar-h));
            background: #fff;
            border-right: 1px solid #e2e8f0;
            overflow-y: auto;
            z-index: 1020;
            padding: 1rem .75rem;
        }

        .sidebar-section {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: #94a3b8;
            padding: .75rem .6rem .35rem;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .55rem .75rem;
            border-radius: 8px;
            color: #475569;
            text-decoration: none;
            font-size: .88rem;
            font-weight: 500;
            transition: all .15s ease;
            margin-bottom: 2px;
        }

        .nav-item-link:hover {
            background: var(--brand-50);
            color: var(--brand-600);
        }

        .nav-item-link.active {
            background: var(--brand-600);
            color: #fff;
        }

        .nav-item-link i { font-size: 1rem; width: 20px; text-align: center; }

        /* ── Main content ── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            margin-top: var(--topbar-h);
            padding: 1.75rem;
            min-height: calc(100vh - var(--topbar-h));
        }

        /* ── Cards ── */
        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.25rem 1.4rem;
            box-shadow: var(--card-shadow);
            transition: box-shadow .2s ease, transform .2s ease;
        }

        .stat-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .stat-number {
            font-size: 1.9rem;
            font-weight: 700;
            line-height: 1.1;
            color: #0f172a;
        }

        .stat-label {
            font-size: .78rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ── Table ── */
        .data-table {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .data-table .table {
            margin-bottom: 0;
        }

        .data-table thead th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: .74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: #64748b;
            padding: .85rem 1.1rem;
            white-space: nowrap;
        }

        .data-table tbody td {
            padding: .9rem 1.1rem;
            vertical-align: middle;
            border-color: #f1f5f9;
            font-size: .87rem;
        }

        .data-table tbody tr:hover { background: #fafbfc; }

        /* ── Badges ── */
        .badge {
            font-size: .72rem;
            font-weight: 600;
            padding: .3em .65em;
            border-radius: 6px;
        }

        .badge-pending {
            background: #fef9c3;
            color: #854d0e;
            border: 1px solid #fde047;
        }

        .badge-urgent {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .badge-approved {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        /* ── Page header ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .page-subtitle {
            font-size: .82rem;
            color: #64748b;
            margin-top: .15rem;
        }

        /* ── Forms ── */
        .form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
        }

        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: #374151;
        }

        .form-control, .form-select {
            font-size: .87rem;
            border-color: #d1d5db;
            border-radius: 8px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--brand-500);
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }

        /* ── Buttons ── */
        .btn-primary {
            background: var(--brand-600);
            border-color: var(--brand-600);
            font-weight: 600;
            font-size: .87rem;
        }

        .btn-primary:hover {
            background: var(--brand-700);
            border-color: var(--brand-700);
        }

        /* ── Flash messages ── */
        .flash-wrap {
            position: fixed;
            top: calc(var(--topbar-h) + 12px);
            right: 16px;
            z-index: 2000;
            width: 340px;
        }

        .flash-alert {
            animation: slideIn .3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(24px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ── Filter bar ── */
        .filter-bar {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
            box-shadow: var(--card-shadow);
        }

        /* ── Pagination ── */
        .pagination .page-link {
            font-size: .82rem;
            color: #475569;
            border-color: #e2e8f0;
        }

        .pagination .page-item.active .page-link {
            background: var(--brand-600);
            border-color: var(--brand-600);
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrap { margin-left: 0; padding: 1rem; }
            .topbar-brand { width: auto; }
        }

        /* ── Misc ── */
        .text-mono { font-family: 'DM Mono', monospace; }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #94a3b8;
        }
        .empty-state i { font-size: 2.5rem; margin-bottom: .75rem; display: block; }
    </style>
</head>
<body>

<!-- ══════════════ TOPBAR ══════════════ -->
<header class="topbar">
    <a href="<?= BASE_URL ?>/dashboard" class="topbar-brand">
        <i class="bi bi-layers-half fs-5"></i>
        <span><?= APP_NAME ?></span>
        <span class="dot"></span>
    </a>

    <div class="topbar-right">
        <?php if (isAdmin()): ?>
            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fw-semibold">
                <i class="bi bi-shield-check me-1"></i>Admin
            </span>
        <?php endif; ?>

        <div class="user-chip">
            <div class="avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
            <?= e(explode(' ', $_SESSION['user_name'] ?? 'User')[0]) ?>
        </div>

        <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-secondary" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>
</header>

<!-- ══════════════ SIDEBAR ══════════════ -->
<aside class="sidebar">
    <div class="sidebar-section">Menu</div>

    <?php
    $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $navItems = [
        ['href' => '/dashboard',        'icon' => 'bi-grid-1x2',    'label' => 'Dashboard'],
        ['href' => '/requests',         'icon' => 'bi-inbox',       'label' => 'Semua Request'],
        ['href' => '/requests/create',  'icon' => 'bi-plus-circle', 'label' => 'Buat Request'],
    ];
    foreach ($navItems as $item):
        $active = str_starts_with($currentUri, BASE_URL . $item['href']) ? 'active' : '';
    ?>
        <a href="<?= BASE_URL . $item['href'] ?>" class="nav-item-link <?= $active ?>">
            <i class="bi <?= $item['icon'] ?>"></i>
            <?= $item['label'] ?>
        </a>
    <?php endforeach; ?>

    <?php if (isAdmin()): ?>
        <div class="sidebar-section mt-3">API</div>
        <a href="<?= BASE_URL ?>/api/requests" target="_blank" class="nav-item-link">
            <i class="bi bi-braces"></i> REST API Docs
        </a>
    <?php endif; ?>

    <div class="sidebar-section mt-3">Account</div>
    <a href="<?= BASE_URL ?>/logout" class="nav-item-link text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</aside>

<!-- ══════════════ FLASH MESSAGES ══════════════ -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash-wrap">
    <?php $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger'; ?>
    <div class="alert <?= $alertClass ?> alert-dismissible fade show flash-alert shadow-sm" role="alert">
        <?= $flash['message'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<script>
    setTimeout(() => {
        const el = document.querySelector('.flash-alert');
        if (el) el.classList.remove('show');
    }, 4000);
</script>
<?php endif; ?>

<!-- ══════════════ MAIN CONTENT ══════════════ -->
<main class="main-wrap">
