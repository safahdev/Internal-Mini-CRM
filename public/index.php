<?php
// public/index.php — Application Entry Point

declare(strict_types=1);

// ── Autoload all layers ──────────────────────────────────────
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

// Models
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/RequestModel.php';

// Controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/RequestController.php';
require_once __DIR__ . '/../app/controllers/ApiController.php';

// Router
require_once __DIR__ . '/../routes/web.php';

// ── Bootstrap session ────────────────────────────────────────
startSession();

// ── Parse request ────────────────────────────────────────────
$rawUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = '/' . ltrim(str_replace(BASE_URL, '', $rawUri), '/');
$uri    = rtrim($uri, '/') ?: '/';
$method = strtoupper($_SERVER['REQUEST_METHOD']);

// ── Dispatch ─────────────────────────────────────────────────
dispatch($uri, $method);
