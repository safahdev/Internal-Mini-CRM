<?php $pageTitle = 'Semua Request'; require __DIR__ . '/../layout/header.php'; ?>

<!-- ─── Page Header ─── -->
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-inbox me-2 text-secondary"></i>Semua Request</h1>
        <p class="page-subtitle">
            <?= number_format($total) ?> request ditemukan
            <?php if (!empty($filters['search'])): ?> untuk "<?= e($filters['search']) ?>"<?php endif; ?>
        </p>
    </div>
    <a href="<?= BASE_URL ?>/requests/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Buat Request
    </a>
</div>

<!-- ─── Filter Bar ─── -->
<form method="GET" action="<?= BASE_URL ?>/requests" class="filter-bar">
    <div class="row g-2 align-items-end">
        <div class="col-12 col-md-4">
            <label class="form-label mb-1 small">🔍 Cari Judul</label>
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Ketik judul request..."
                   value="<?= e($filters['search']) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label mb-1 small">📊 Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <?php foreach (['pending','urgent','approved'] as $s): ?>
                    <option value="<?= $s ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label mb-1 small">⚡ Prioritas</label>
            <select name="priority" class="form-select form-select-sm">
                <option value="">Semua Prioritas</option>
                <?php foreach (['low','medium','high'] as $p): ?>
                    <option value="<?= $p ?>" <?= $filters['priority'] === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm flex-fill">
                <i class="bi bi-funnel me-1"></i>Filter
            </button>
            <a href="<?= BASE_URL ?>/requests" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </div>
</form>

<!-- ─── Table ─── -->
<div class="data-table">
    <?php if (empty($data)): ?>
        <div class="empty-state">
            <i class="bi bi-search"></i>
            <p class="fw-semibold mb-1">Tidak ada request ditemukan</p>
            <p class="small">Coba ubah filter atau <a href="<?= BASE_URL ?>/requests/create">buat request baru</a>.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul & Deskripsi</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <?php if (isAdmin()): ?><th>Dibuat oleh</th><?php endif; ?>
                    <th>Waktu</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $req): ?>
                <tr>
                    <td class="text-mono text-secondary" style="font-size:.75rem;">#<?= $req['id'] ?></td>
                    <td style="max-width:320px;">
                        <div class="fw-semibold" style="font-size:.87rem; color:#1e293b;"><?= e(truncate($req['title'], 60)) ?></div>
                        <div class="text-secondary mt-1" style="font-size:.76rem; line-height:1.4;"><?= e(truncate($req['description'], 90)) ?></div>
                    </td>
                    <td><?= priorityBadge($req['priority']) ?></td>
                    <td><?= statusBadge($req['status']) ?></td>
                    <?php if (isAdmin()): ?>
                    <td>
                        <div class="d-flex align-items-center gap-1" style="font-size:.82rem;">
                            <span style="width:22px;height:22px;background:#e2e8f0;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:.68rem;font-weight:700;">
                                <?= strtoupper(substr($req['creator_name'], 0, 1)) ?>
                            </span>
                            <span><?= e(explode(' ', $req['creator_name'])[0]) ?></span>
                        </div>
                    </td>
                    <?php endif; ?>
                    <td>
                        <span title="<?= e($req['created_at']) ?>" class="d-block" style="font-size:.78rem;color:#94a3b8;white-space:nowrap;">
                            <i class="bi bi-clock me-1"></i><?= timeAgo($req['created_at']) ?>
                        </span>
                        <?php if ($req['updated_at'] !== $req['created_at']): ?>
                        <span class="d-block" style="font-size:.72rem;color:#cbd5e1;">edited</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="<?= BASE_URL ?>/requests/<?= $req['id'] ?>/edit"
                           class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ─── Pagination ─── -->
    <?php if ($last_page > 1): ?>
    <div class="d-flex align-items-center justify-content-between px-3 py-2 border-top" style="background:#f8fafc;">
        <span class="text-secondary" style="font-size:.8rem;">
            Halaman <?= $current_page ?> dari <?= $last_page ?> (<?= $total ?> total)
        </span>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= pageUrl($current_page - 1, $filters) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php
                $start = max(1, $current_page - 2);
                $end   = min($last_page, $current_page + 2);
                for ($p = $start; $p <= $end; $p++):
                ?>
                <li class="page-item <?= $p === $current_page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= pageUrl($p, $filters) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $current_page >= $last_page ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= pageUrl($current_page + 1, $filters) ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
