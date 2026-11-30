<?php
require __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $koncern = (int)($_POST['koncern'] ?? 0); $paliwo = (int)($_POST['paliwo'] ?? 0);
    $kod = trim($_POST['nazwa'] ?? ''); $poj = (int)($_POST['pojemnosc'] ?? 0); $moc = trim($_POST['moc'] ?? '');
    if ($kod === '' || !$koncern || !$paliwo) $err = 'Wybierz koncern i paliwo oraz podaj kod silnika.';
    elseif (exec_q($con, 'INSERT INTO silnik (id_koncern, kod, pojemnosc, moc_km, id_paliwo) VALUES (?, ?, ?, ?, ?)', 'isisi', [$koncern, $kod, $poj, $moc, $paliwo])) { header('Location: dodaj_auto_silnik.php?ok=1'); exit; }
    else $err = 'Nie udało się zapisać silnika.';
}
$base = '../'; $active = 'silnik'; $title = 'Dodaj silnik'; $subtitle = 'Krok 4 z 5 — jednostka napędowa.';
require __DIR__ . '/../includes/header.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Silnik został dodany.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card">
  <div class="grid">
    <div class="field"><label for="koncern">Koncern</label><select id="koncern" name="koncern" required><?= options(q($con, 'SELECT Nazwa, id_koncern FROM koncern ORDER BY Nazwa'), 'Wybierz koncern') ?></select></div>
    <div class="field"><label for="nazwa">Kod silnika</label><input id="nazwa" type="text" name="nazwa" required></div>
    <div class="field"><label for="pojemnosc">Pojemność (cm³)</label><input id="pojemnosc" type="number" name="pojemnosc" min="0"></div>
    <div class="field"><label for="moc">Moc (KM)</label><input id="moc" type="number" name="moc" min="1"></div>
    <div class="field"><label for="paliwo">Rodzaj paliwa</label><select id="paliwo" name="paliwo" required><?= options(q($con, 'SELECT rodzaj, id_paliwo FROM paliwo'), 'Wybierz paliwo') ?></select></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Dodaj silnik</button></div>
</form>
<div class="hint"><span>Silnik, który chcesz dodać, już istnieje?</span><a class="btn ghost" href="dodaj_auto_auto.php">Dalej →</a></div>
<?php $rows = q($con, 'SELECT ko.Nazwa, si.kod, si.pojemnosc, si.moc_km, pa.rodzaj FROM silnik si JOIN koncern ko ON si.id_koncern = ko.id_koncern JOIN paliwo pa ON si.id_paliwo = pa.id_paliwo ORDER BY ko.Nazwa, si.kod'); ?>
<div class="section-title"><h2>Silniki</h2><span class="badge"><?= count($rows) ?></span></div>
<?= table(['Koncern', 'Kod silnika', 'Pojemność', 'Moc', 'Paliwo'], $rows, [2 => '%s cm³', 3 => '%s KM']) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
