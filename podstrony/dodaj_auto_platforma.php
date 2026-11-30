<?php
require __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koncern = (int)($_POST['koncern'] ?? 0); $klasa = (int)($_POST['klasa'] ?? 0); $nazwa = trim($_POST['nazwa'] ?? '');
    if ($nazwa === '' || !$koncern || !$klasa) $err = 'Wybierz koncern i klasę oraz podaj nazwę platformy.';
    elseif (exec_q($con, 'INSERT INTO platforma (id_koncern, id_klasa, nazwa) VALUES (?, ?, ?)', 'iis', [$koncern, $klasa, $nazwa])) { header('Location: dodaj_auto_platforma.php?ok=1'); exit; }
    else $err = 'Nie udało się zapisać platformy.';
}
$base = '../'; $active = 'platforma'; $title = 'Dodaj platformę'; $subtitle = 'Krok 3 z 5 — platforma konstrukcyjna koncernu.';
require __DIR__ . '/../includes/header.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Platforma została dodana.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card">
  <div class="grid">
    <div class="field"><label for="koncern">Koncern</label><select id="koncern" name="koncern" required><?= options(q($con, 'SELECT Nazwa, id_koncern FROM koncern ORDER BY Nazwa'), 'Wybierz koncern') ?></select></div>
    <div class="field"><label for="klasa">Klasa</label><select id="klasa" name="klasa" required><?= options(q($con, 'SELECT rodzaj, id_klasa FROM klasa'), 'Wybierz klasę') ?></select></div>
    <div class="field"><label for="nazwa">Nazwa</label><input id="nazwa" type="text" name="nazwa" required></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Dodaj platformę</button></div>
</form>
<div class="hint"><span>Platforma, którą chcesz dodać, już istnieje?</span><a class="btn ghost" href="dodaj_auto_silnik.php">Dalej →</a></div>
<?php $rows = q($con, 'SELECT ko.Nazwa, kl.rodzaj, pl.nazwa FROM platforma pl JOIN koncern ko ON pl.id_koncern = ko.id_koncern JOIN klasa kl ON pl.id_klasa = kl.id_klasa ORDER BY ko.Nazwa, pl.nazwa'); ?>
<div class="section-title"><h2>Platformy</h2><span class="badge"><?= count($rows) ?></span></div>
<?= table(['Koncern', 'Klasa', 'Platforma'], $rows) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
