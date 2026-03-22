<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-600: #2563eb;
            --brand-700: #1d4ed8;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f0f4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 2.5rem 2.25rem;
            box-shadow: 0 4px 24px rgba(37,99,235,.10);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-logo .icon-wrap {
            width: 56px; height: 56px;
            background: var(--brand-600);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: .75rem;
        }

        .login-logo h1 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .login-logo p {
            font-size: .82rem;
            color: #64748b;
        }

        .form-label { font-size: .82rem; font-weight: 600; color: #374151; }

        .form-control {
            border-radius: 8px;
            border-color: #d1d5db;
            font-size: .87rem;
        }

        .form-control:focus {
            border-color: var(--brand-600);
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .btn-login {
            background: var(--brand-600);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: .9rem;
            padding: .65rem;
            transition: background .15s;
        }

        .btn-login:hover { background: var(--brand-700); }

        .demo-accounts {
            margin-top: 1.5rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem 1.1rem;
        }

        .demo-accounts h6 {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: #94a3b8;
            font-weight: 700;
            margin-bottom: .65rem;
        }

        .demo-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .3rem 0;
            font-size: .8rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .demo-row:last-child { border: 0; }

        .demo-email { color: #1e293b; font-weight: 500; font-family: 'DM Mono', monospace; }

        .btn-fill {
            font-size: .72rem;
            padding: .2rem .55rem;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-logo">
            <div class="icon-wrap"><i class="bi bi-layers-half"></i></div>
            <h1><?= APP_NAME ?></h1>
            <p>Internal Request & CRM System</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-sm py-2 mb-3" role="alert">
                <?php foreach ($errors as $err): ?>
                    <div><i class="bi bi-exclamation-circle me-1"></i><?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/login" method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-envelope text-secondary"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control border-start-0 ps-0"
                        placeholder="nama@crm.dev"
                        value="<?= e($email ?? '') ?>"
                        autocomplete="email"
                        required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-lock text-secondary"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control border-start-0 ps-0"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <!-- Demo accounts -->
        <div class="demo-accounts">
            <h6><i class="bi bi-info-circle me-1"></i>Demo Accounts (password: password123)</h6>
            <?php
            $demos = [
                ['email' => 'admin@crm.dev', 'role' => 'Admin', 'color' => 'danger'],
                ['email' => 'budi@crm.dev',  'role' => 'Staff', 'color' => 'primary'],
            ];
            foreach ($demos as $d):
            ?>
            <div class="demo-row">
                <span class="demo-email"><?= $d['email'] ?></span>
                <span class="badge bg-<?= $d['color'] ?> bg-opacity-10 text-<?= $d['color'] ?> fw-semibold small"><?= $d['role'] ?></span>
                <button class="btn btn-sm btn-outline-secondary btn-fill"
                        onclick="document.getElementById('email').value='<?= $d['email'] ?>';
                                 document.getElementById('password').value='password123';">
                    Fill
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
