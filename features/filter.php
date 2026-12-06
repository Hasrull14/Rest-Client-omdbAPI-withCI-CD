<?php
// Fitur: Filter Movie Type (Issue #2)
// Cara pakai (oleh maintainer): include 'features/filter.php';
// lalu panggil fetchMovies($apiKey, $q, $type, $page) dari includes/api.php

$q       = trim($_GET['q'] ?? '');
$allowed = ['movie', 'series', 'episode'];
$type    = in_array($_GET['type'] ?? '', $allowed, true) ? $_GET['type'] : '';
?>
<div class="container mt-4">
  <form method="GET">
    <input type="hidden" name="q" value="<?= htmlspecialchars($q) ?>">
    <select name="type">
      <option value="">Semua</option>
      <?php foreach ($allowed as $t): ?>
        <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>>
          <?= ucfirst($t) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
  </form>
</div>
