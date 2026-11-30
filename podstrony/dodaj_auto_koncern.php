<?php
require __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nazwa = trim($_POST['nazwa'] ?? ''); $siedziba = trim($_POST['siedziba'] ?? '');
    if ($nazwa === '') $err = 'Podaj nazwę koncernu.';
    elseif (exec_q($con, 'INSERT INTO koncern (Nazwa, Siedziba) VALUES (?, ?)', 'ss', [$nazwa, $siedziba])) { header('Location: dodaj_auto_koncern.php?ok=1'); exit; }
    else $err = 'Nie udało się zapisać koncernu.';
}
$base = '../'; $active = 'koncern'; $title = 'Dodaj koncern'; $subtitle = 'Krok 1 z 5 — koncern jest właścicielem marek, platform i silników.';
require __DIR__ . '/../includes/header.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Koncern został dodany.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card">
  <div class="grid">
    <div class="field"><label for="nazwa">Nazwa</label><input id="nazwa" type="text" name="nazwa" required></div>
    <div class="field"><label for="siedziba">Siedziba</label><input id="siedziba" type="text" name="siedziba"></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Dodaj koncern</button></div>
</form>
<div class="hint"><span>Koncern, który chcesz dodać, już istnieje?</span><a class="btn ghost" href="dodaj_auto_marka.php">Dalej →</a></div>
<?php $rows = q($con, 'SELECT Nazwa, Siedziba FROM koncern ORDER BY Nazwa'); ?>
<div class="section-title"><h2>Koncerny</h2><span class="badge"><?= count($rows) ?></span></div>
<?= table(['Nazwa', 'Siedziba'], $rows) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
