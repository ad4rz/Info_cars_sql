<?php
require __DIR__ . '/../includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $m = array_map('intval', [$_POST['marka'] ?? 0, $_POST['segment'] ?? 0, $_POST['silnik'] ?? 0, $_POST['skrzynia'] ?? 0, $_POST['platforma'] ?? 0, $_POST['klasa'] ?? 0]);
    $model = trim($_POST['model'] ?? ''); $rocznik = (int)($_POST['rocznik'] ?? 0);
    if ($model === '' || in_array(0, $m, true) || !$rocznik) $err = 'Uzupełnij wszystkie pola.';
    elseif (exec_q($con, 'INSERT INTO model (id_marka, nazwa, id_segment, id_silnik, id_skrzynia, id_platforma, id_klasa, rocznik) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            'isiiiiii', [$m[0], $model, $m[1], $m[2], $m[3], $m[4], $m[5], $rocznik])) { header('Location: dodaj_auto_auto.php?ok=1'); exit; }
    else $err = 'Nie udało się zapisać auta.';
}
$silniki = array_map(fn($r) => [$r[0] . ' · ' . $r[1] . ' cm³ · ' . $r[2] . ' KM', $r[3]],
    q($con, 'SELECT si.kod, si.pojemnosc, si.moc_km, si.id_silnik FROM silnik si ORDER BY si.kod'));
$base = '../'; $active = 'auto'; $title = 'Dodaj auto'; $subtitle = 'Krok 5 z 5 — połącz markę, silnik i platformę w model.';
require __DIR__ . '/../includes/header.php';
?>
<?php if (isset($_GET['ok'])): ?><div class="alert ok">Auto zostało dodane.</div><?php endif; ?>
<?php if ($err): ?><div class="alert err"><?= h($err) ?></div><?php endif; ?>
<form method="post" class="card">
  <div class="grid">
    <div class="field"><label for="marka">Marka</label><select id="marka" name="marka" required><?= options(q($con, 'SELECT nazwa, id_marka FROM marka ORDER BY nazwa'), 'Wybierz markę') ?></select></div>
    <div class="field"><label for="model">Model</label><input id="model" type="text" name="model" required></div>
    <div class="field"><label for="segment">Segment</label><select id="segment" name="segment" required><?= options(q($con, 'SELECT rodzaj, id_segment FROM segment'), 'Wybierz segment') ?></select></div>
    <div class="field"><label for="silnik">Silnik</label><select id="silnik" name="silnik" required><?= options($silniki, 'Wybierz silnik') ?></select></div>
    <div class="field"><label for="skrzynia">Skrzynia biegów</label><select id="skrzynia" name="skrzynia" required><?= options(q($con, 'SELECT rodzaj, id_skrzynia_biegow FROM skrzynia_biegow'), 'Wybierz skrzynię') ?></select></div>
    <div class="field"><label for="platforma">Platforma</label><select id="platforma" name="platforma" required><?= options(q($con, 'SELECT nazwa, id_platforma FROM platforma ORDER BY nazwa'), 'Wybierz platformę') ?></select></div>
    <div class="field"><label for="klasa">Klasa</label><select id="klasa" name="klasa" required><?= options(q($con, 'SELECT rodzaj, id_klasa FROM klasa'), 'Wybierz klasę') ?></select></div>
    <div class="field"><label for="rocznik">Rocznik</label><input id="rocznik" type="number" name="rocznik" min="1886" max="2100" required></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Dodaj auto</button><a class="btn ghost" href="../index.php">Znajdź auto</a></div>
</form>
<?php $rows = q($con, "SELECT ma.nazwa, mo.nazwa, se.rodzaj, si.pojemnosc, si.moc_km, pa.rodzaj, sb.rodzaj, pl.nazwa, kl.rodzaj, mo.rocznik
  FROM model mo JOIN marka ma ON mo.id_marka = ma.id_marka JOIN segment se ON mo.id_segment = se.id_segment JOIN silnik si ON mo.id_silnik = si.id_silnik
  JOIN paliwo pa ON si.id_paliwo = pa.id_paliwo JOIN skrzynia_biegow sb ON mo.id_skrzynia = sb.id_skrzynia_biegow
  JOIN platforma pl ON mo.id_platforma = pl.id_platforma JOIN klasa kl ON mo.id_klasa = kl.id_klasa ORDER BY mo.id_model DESC"); ?>
<div class="section-title"><h2>Wszystkie auta</h2><span class="badge"><?= count($rows) ?></span></div>
<?= table(['Marka','Model','Segment','Pojemność','Moc','Paliwo','Skrzynia','Platforma','Klasa','Rocznik'], $rows, [3 => '%s cm³', 4 => '%s KM']) ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
