<?php $pageTitle = 'Buat Request Baru'; require __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-secondary"></i>Buat Request Baru</h1>
        <p class="page-subtitle">Isi form di bawah untuk mengajukan permintaan baru.</p>
    </div>
    <a href="<?= BASE_URL ?>/requests" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">

        <!-- Error alert -->
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger mb-3">
            <?php foreach ($errors as $err): ?>
                <div><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Smart status hint -->
        <div class="alert alert-info alert-sm py-2 mb-3 d-flex align-items-center gap-2" style="font-size:.82rem;">
            <i class="bi bi-magic fs-5 text-primary"></i>
            <div>
                <strong>Smart Status:</strong> Request otomatis menjadi
                <span class="badge badge-urgent">Urgent</span> jika prioritas = <strong>High</strong>
                atau deskripsi lebih dari <strong>200 karakter</strong>.
            </div>
        </div>

        <div class="form-card">
            <form action="<?= BASE_URL ?>/requests" method="POST" novalidate id="requestForm">

                <!-- Title -->
                <div class="mb-4">
                    <label class="form-label" for="title">
                        Judul Request <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="title" name="title"
                           class="form-control"
                           placeholder="Contoh: Pengadaan Laptop untuk Tim Engineering"
                           value="<?= e($old['title'] ?? '') ?>"
                           maxlength="200" required>
                    <div class="form-text">Minimal 5 karakter, maksimal 200 karakter.</div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="form-label" for="description">
                        Deskripsi <span class="text-danger">*</span>
                    </label>
                    <textarea id="description" name="description"
                              class="form-control"
                              rows="5"
                              placeholder="Jelaskan kebutuhan Anda secara detail..."
                              required><?= e($old['description'] ?? '') ?></textarea>

                    <div class="d-flex justify-content-between mt-1">
                        <div class="form-text">Minimal 10 karakter.</div>
                        <div id="charCount" class="form-text fw-semibold">
                            <span id="charNum">0</span>/200 (urgent threshold)
                        </div>
                    </div>

                    <!-- Live urgent warning -->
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
                        $selectedPriority = $old['priority'] ?? 'medium';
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
                    <div id="highWarn" class="alert alert-danger py-1 mt-2 d-none" style="font-size:.8rem;">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Prioritas <strong>High</strong> — status akan otomatis <strong>Urgent</strong>!
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex gap-2 justify-content-end">
                    <a href="<?= BASE_URL ?>/requests" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i> Kirim Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const descArea  = document.getElementById('description');
    const charNum   = document.getElementById('charNum');
    const urgentWarn = document.getElementById('urgentWarn');
    const highWarn  = document.getElementById('highWarn');
    const THRESHOLD = 200;

    function updateCharCount() {
        const len = descArea.value.length;
        charNum.textContent = len;
        charNum.className   = len > THRESHOLD ? 'text-danger' : 'text-secondary';
        urgentWarn.classList.toggle('d-none', len <= THRESHOLD);
    }

    function updatePriority() {
        const high = document.getElementById('pri_high').checked;
        highWarn.classList.toggle('d-none', !high);
    }

    descArea.addEventListener('input', updateCharCount);
    document.querySelectorAll('input[name="priority"]')
            .forEach(r => r.addEventListener('change', updatePriority));

    updateCharCount();
    updatePriority();
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>
