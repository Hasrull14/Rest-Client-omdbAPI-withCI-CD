<?php
$allowed = ['movie', 'series', 'episode'];
?>
<div class="container mt-4">
  <form action="index.php" method="GET">
    <input type="hidden" name="q" value="<?= htmlspecialchars($query) ?>">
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
