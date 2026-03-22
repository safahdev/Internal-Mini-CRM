<?php
// routes/web.php

/**
 * Minimalist front-controller router.
 * Maps URI patterns to Controller@method.
 */
function dispatch(string $uri, string $method): void
{
    $uri = rtrim($uri, '/') ?: '/';

    // ── Auth ────────────────────────────────────
    if ($uri === '/' || $uri === '/login') {
        (new AuthController())->{$method === 'POST' ? 'login' : 'showLogin'}();
        return;
    }
    if ($uri === '/logout') {
        (new AuthController())->logout();
        return;
    }

    // ── Dashboard ───────────────────────────────
    if ($uri === '/dashboard') {
        (new DashboardController())->index();
        return;
    }

    // ── Requests ────────────────────────────────
    if ($uri === '/requests' && $method === 'GET') {
        (new RequestController())->index();
        return;
    }
    if ($uri === '/requests/create' && $method === 'GET') {
        (new RequestController())->create();
        return;
    }
    if ($uri === '/requests' && $method === 'POST') {
        (new RequestController())->store();
        return;
    }
    if (preg_match('#^/requests/(\d+)/edit$#', $uri, $m) && $method === 'GET') {
        (new RequestController())->edit((int) $m[1]);
        return;
    }
    if (preg_match('#^/requests/(\d+)$#', $uri, $m) && $method === 'POST') {
        (new RequestController())->update((int) $m[1]);
        return;
    }

    // ── API ─────────────────────────────────────
    if ($uri === '/api/requests' && $method === 'GET') {
        (new ApiController())->index();
        return;
    }
    if ($uri === '/api/requests' && $method === 'POST') {
        (new ApiController())->store();
        return;
    }

    // ── 404 ─────────────────────────────────────
    http_response_code(404);
    render('errors/404');
}
