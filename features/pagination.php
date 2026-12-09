<?php
// Fitur: Pagination (Sliding Window 4 halaman + Page Jump Input)
// Cara pakai (oleh maintainer):
// 1. Ambil $page = min(100, max(1, (int) ($_GET['page'] ?? 1)));
// 2. Hitung $totalPages = min(100, (int) ceil(((int) ($data['totalResults'] ?? 0)) / 10));
// 3. Panggil include __DIR__ . '/features/pagination.php'; di bawah daftar film

/** @var int $page */
/** @var int $totalPages */

if ($totalPages <= 1) {
    return;
}

// Hitung rentang 4 halaman (contoh: page 7 -> tampil 6, 7, 8, 9)
$startPage = max(1, $page - 1);
$endPage   = min($totalPages, $startPage + 3);
$startPage = max(1, $endPage - 3);

// Pertahankan parameter search (q) dan filter (type) jika ada
$baseParams = array_filter([
    'q'    => trim($_GET['q'] ?? ''),
    'type' => $_GET['type'] ?? '',
], fn($v) => $v !== '');
?>

<nav class="d-flex justify-content-center align-items-center flex-wrap gap-2 mt-5" aria-label="Pagination">

    <!-- Tombol Previous -->
    <a
        href="?<?= htmlspecialchars(http_build_query(array_merge($baseParams, ['page' => max(1, $page - 1)])), ENT_QUOTES, 'UTF-8') ?>"
        class="btn btn-sm btn-dark border-secondary<?= $page <= 1 ? ' disabled' : '' ?>">
        &lsaquo;
    </a>

    <!-- 4 Nomor Halaman -->
    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
        <a
            href="?<?= htmlspecialchars(http_build_query(array_merge($baseParams, ['page' => $i])), ENT_QUOTES, 'UTF-8') ?>"
            class="btn btn-sm <?= $i === $page ? 'btn-primary fw-bold' : 'btn-dark border-secondary' ?>">
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <!-- Titik-titik jika belum sampai halaman terakhir -->
    <?php if ($endPage < $totalPages): ?>
        <span class="text-secondary px-1">.....</span>
    <?php endif; ?>

    <!-- Kotak Input [page saat ini / page terakhir] -->
    <form method="GET" class="d-inline-flex align-items-center bg-dark border border-secondary rounded px-2 py-1 gap-1">
        <?php foreach ($baseParams as $key => $val): ?>
            <input type="hidden" name="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>">
        <?php endforeach; ?>

        <input
            type="number"
            name="page"
            min="1"
            max="<?= $totalPages ?>"
            value="<?= $page ?>"
            class="form-control form-control-sm bg-transparent text-white border-0 text-center p-0 shadow-none"
            style="width: 48px;"
            aria-label="Nomor halaman"
            title="Ketik nomor halaman lalu tekan Enter">

        <span class="text-secondary small">/ <?= $totalPages ?></span>
    </form>

    <!-- Tombol Next -->
    <a
        href="?<?= htmlspecialchars(http_build_query(array_merge($baseParams, ['page' => min($totalPages, $page + 1)])), ENT_QUOTES, 'UTF-8') ?>"
        class="btn btn-sm btn-dark border-secondary<?= $page >= $totalPages ? ' disabled' : '' ?>">
        &rsaquo;
    </a>

</nav>