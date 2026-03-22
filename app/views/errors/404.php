<?php
$pageTitle = '404 – Halaman Tidak Ditemukan';
require __DIR__ . '/../layout/header.php';
?>

<div class="d-flex align-items-center justify-content-center" style="min-height:60vh;">
    <div class="text-center">
        <div style="font-size:5rem;line-height:1;margin-bottom:1rem;">🧭</div>
        <h1 class="fw-bold" style="font-size:3rem;color:#0f172a;">404</h1>
        <p class="fw-semibold fs-5 text-secondary mb-1">Halaman Tidak Ditemukan</p>
        <p class="text-secondary mb-4" style="font-size:.88rem;">
            URL yang Anda akses tidak tersedia atau sudah dipindahkan.
        </p>
        <div class="d-flex gap-2 justify-content-center">
            <a href="<?= BASE_URL ?>/dashboard" class="btn btn-primary">
                <i class="bi bi-house me-1"></i> Ke Dashboard
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
