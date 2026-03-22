<?php $pageTitle = 'Dashboard'; require __DIR__ . '/../layout/header.php'; ?>

<!-- ─── Page Header ─── -->
<div class="page-header">
    <div>
        <h1 class="page-title">👋 Selamat datang, <?= e(explode(' ', $_SESSION['user_name'])[0]) ?>!</h1>
        <p class="page-subtitle"><?= date('l, d F Y') ?> · <?= $isAdmin ? 'Tampilan Admin — semua request' : 'Tampilan Anda' ?></p>
    </div>
    <a href="<?= BASE_URL ?>/requests/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Buat Request
    </a>
</div>

<!-- ─── Stats Cards ─── -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        [
            'label' => 'Total Request',
            'value' => $stats['total']    ?? 0,
            'icon'  => 'bi-collection',
            'color' => '#6366f1',
            'bg'    => '#eef2ff',
        ],
        [
            'label' => 'Pending',
            'value' => $stats['pending']  ?? 0,
            'icon'  => 'bi-clock',
            'color' => '#d97706',
            'bg'    => '#fef9c3',
        ],
        [
            'label' => 'Urgent',
            'value' => $stats['urgent']   ?? 0,
            'icon'  => 'bi-exclamation-circle',
            'color' => '#dc2626',
            'bg'    => '#fee2e2',
        ],
        [
            'label' => 'Approved',
            'value' => $stats['approved'] ?? 0,
            'icon'  => 'bi-check-circle',
            'color' => '#16a34a',
            'bg'    => '#dcfce7',
        ],
    ];
    foreach ($cards as $card):
    ?>
    <div class="col-6 col-md-3">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:<?= $card['bg'] ?>; color:<?= $card['color'] ?>">
                <i class="bi <?= $card['icon'] ?>"></i>
            </div>
            <div>
                <div class="stat-number"><?= number_format((int)$card['value']) ?></div>
                <div class="stat-label"><?= $card['label'] ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- ─── Latest Requests Table ─── -->
<div class="d-flex align-items-center justify-content-between mb-2">
    <h5 class="fw-bold mb-0" style="font-size:.95rem; color:#0f172a;">
        <i class="bi bi-clock-history me-2 text-secondary"></i>Request Terbaru
    </h5>
    <a href="<?= BASE_URL ?>/requests" class="btn btn-sm btn-outline-secondary">
        Lihat semua <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

<div class="data-table">
    <?php if (empty($latest)): ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada request. <a href="<?= BASE_URL ?>/requests/create">Buat sekarang</a>.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <?php if ($isAdmin): ?><th>Dibuat oleh</th><?php endif; ?>
                    <th>Waktu</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $req): ?>
                <tr>
                    <td class="text-mono text-secondary" style="font-size:.75rem;">#<?= $req['id'] ?></td>
                    <td>
                        <div class="fw-semibold text-dark" style="font-size:.87rem;"><?= e(truncate($req['title'], 55)) ?></div>
                        <div class="text-secondary" style="font-size:.75rem;"><?= e(truncate($req['description'], 70)) ?></div>
                    </td>
                    <td><?= priorityBadge($req['priority']) ?></td>
                    <td><?= statusBadge($req['status']) ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <span class="d-flex align-items-center gap-1" style="font-size:.82rem;">
                            <span class="avatar-xs bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width:22px;height:22px;font-size:.68rem;font-weight:700;">
                                <?= strtoupper(substr($req['creator_name'], 0, 1)) ?>
                            </span>
                            <?= e(explode(' ', $req['creator_name'])[0]) ?>
                        </span>
                    </td>
                    <?php endif; ?>
                    <td>
                        <span title="<?= e($req['created_at']) ?>" style="font-size:.78rem; color:#94a3b8;">
                            <i class="bi bi-clock me-1"></i><?= timeAgo($req['created_at']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>/requests/<?= $req['id'] ?>/edit" class="btn btn-sm btn-outline-secondary py-0 px-2">
                            <i class="bi bi-pencil"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
