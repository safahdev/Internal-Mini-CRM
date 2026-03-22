<?php $pageTitle = 'Edit Request #' . $request['id']; require __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <i class="bi bi-pencil-square me-2 text-secondary"></i>Edit Request
            <span class="text-mono text-secondary ms-1" style="font-size:1rem;">#<?= $request['id'] ?></span>
        </h1>
        <p class="page-subtitle">Perbarui informasi request di bawah ini.</p>
    </div>
    <a href="<?= BASE_URL ?>/requests" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <!-- Status chip -->
        <div class="d-flex align-items-center gap-2 mb-3 p-3 rounded-3" style="background:#fff;border:1px solid #e2e8f0;">
            <span style="font-size:.8rem;color:#64748b;font-weight:600;">Status saat ini:</span>
            <?= statusBadge($request['status']) ?>
            <?= priorityBadge($request['priority']) ?>
            <span class="ms-auto text-secondary" style="font-size:.75rem;">
                <i class="bi bi-clock me-1"></i>Dibuat <?= timeAgo($request['created_at']) ?>
            </span>
        </div>

        <!-- Error alert -->
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mb-3">
            <?php foreach ($errors as $err): ?>
                <div><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="form-card">
            <form action="<?= BASE_URL ?>/requests/<?= $request['id'] ?>" method="POST" novalidate>

                <!-- Title -->
                <div class="mb-4">
                    <label class="form-label" for="title">Judul Request <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title"
                           class="form-control"
                           value="<?= e($old['title'] ?? $request['title']) ?>"
                           maxlength="200" required>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="form-label" for="description">Deskripsi <span class="text-danger">*</span></label>
                    <textarea id="description" name="description"
                              class="form-control" rows="5" required><?= e($old['description'] ?? $request['description']) ?></textarea>
                    <div class="d-flex justify-content-between mt-1">
                        <div class="form-text">Minimal 10 karakter.</div>
                        <div class="form-text fw-semibold">
                            <span id="charNum">0</span>/200 (urgent threshold)
                        </div>
                    </div>
                    <div id="urgentWarn" class="alert alert-warning py-1 mt-2 d-none" style="font-size:.8rem;">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Deskripsi melebihi 200 karakter — status akan otomatis <strong>Urgent</strong>!
                    </div>
                </div>

                <!-- Priority -->
                <div class="mb-4">
                    <label class="form-label">Prioritas <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3">
                        <?php
                        $priorities = [
                            'low'    => ['label' => '🟢 Low',    'color' => 'success'],
                            'medium' => ['label' => '🟡 Medium', 'color' => 'warning'],
                            'high'   => ['label' => '🔴 High',   'color' => 'danger'],
                        ];
                        $selectedPriority = $old['priority'] ?? $request['priority'];
                        foreach ($priorities as $val => $opt):
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                   name="priority" id="pri_<?= $val ?>" value="<?= $val ?>"
                                   <?= $selectedPriority === $val ? 'checked' : '' ?>>
                            <label class="form-check-label fw-semibold text-<?= $opt['color'] ?>"
                                   for="pri_<?= $val ?>"><?= $opt['label'] ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Admin-only: manual status override -->
                <?php if (isAdmin()): ?>
                <div class="mb-4 p-3 rounded-3" style="background:#f8fafc;border:1px dashed #cbd5e1;">
                    <label class="form-label">
                        <i class="bi bi-shield-check me-1 text-danger"></i>
                        <strong>Admin Override:</strong> Status Manual
                    </label>
                    <select name="status" class="form-select">
                        <?php foreach (['pending','urgent','approved'] as $s): ?>
                            <option value="<?= $s ?>" <?= $request['status'] === $s ? 'selected' : '' ?>>
                                <?= ucfirst($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">
                        ⚠️ Override ini akan mengabaikan smart logic. Kosongkan untuk menggunakan logika otomatis.
                    </div>
                </div>
                <?php endif; ?>

                <hr class="my-3">

                <div class="d-flex gap-2 justify-content-end">
                    <a href="<?= BASE_URL ?>/requests" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2 me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const descArea   = document.getElementById('description');
    const charNum    = document.getElementById('charNum');
    const urgentWarn = document.getElementById('urgentWarn');
    const THRESHOLD  = 200;

    function updateCharCount() {
        const len = descArea.value.length;
        charNum.textContent = len;
        charNum.className   = len > THRESHOLD ? 'text-danger fw-bold' : '';
        urgentWarn.classList.toggle('d-none', len <= THRESHOLD);
    }

    descArea.addEventListener('input', updateCharCount);
    updateCharCount();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
