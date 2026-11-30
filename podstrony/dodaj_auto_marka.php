<?php
require __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koncern = (int)($_POST['koncern'] ?? 0); $klasa = (int)($_POST['klasa'] ?? 0);
    $nazwa = trim($_POST['nazwa'] ?? ''); $siedziba = trim($_POST['siedziba'] ?? '');
    if ($nazwa === '' || !$koncern || !$klasa) $err = 'Wybierz koncern i klasę oraz podaj nazwę marki.';
    elseif (exec_q($con, 'INSERT INTO marka (id_koncern, nazwa, id_klasa, siedziba) VALUES (?, ?, ?, ?)', 'isis', [$koncern, $nazwa, $klasa, $siedziba])) { header('Location: dodaj_auto_marka.php?ok=1'); exit; }
    else $err = 'Nie udało się zapisać marki.';
}
$base = '../'; $active = 'marka'; $title = 'Dodaj markę'; $subtitle = 'Krok 2 z 5 — marka należy do koncernu.';
require __DIR__ . '/../includes/header.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Marka została dodana.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card">
  <div class="grid">
    <div class="field"><label for="koncern">Koncern</label><select id="koncern" name="koncern" required><?= options(q($con, 'SELECT Nazwa, id_koncern FROM koncern ORDER BY Nazwa'), 'Wybierz koncern') ?></select></div>
    <div class="field"><label for="nazwa">Nazwa</label><input id="nazwa" type="text" name="nazwa" required></div>
    <div class="field"><label for="klasa">Klasa</label><select id="klasa" name="klasa" required><?= options(q($con, 'SELECT rodzaj, id_klasa FROM klasa'), 'Wybierz klasę') ?></select></div>
    <div class="field"><label for="siedziba">Siedziba</label><input id="siedziba" type="text" name="siedziba"></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Dodaj markę</button></div>
</form>
<div class="hint"><span>Marka, którą chcesz dodać, już istnieje?</span><a class="btn ghost" href="dodaj_auto_platforma.php">Dalej →</a></div>
<?php $rows = q($con, 'SELECT ko.Nazwa, ma.nazwa, kl.rodzaj, ma.siedziba FROM marka ma JOIN koncern ko ON ma.id_koncern = ko.id_koncern JOIN klasa kl ON ma.id_klasa = kl.id_klasa ORDER BY ma.nazwa'); ?>
<div class="section-title"><h2>Marki</h2><span class="badge"><?= count($rows) ?></span></div>
<?= table(['Koncern', 'Marka', 'Klasa', 'Siedziba'], $rows) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
