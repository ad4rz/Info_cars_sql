<?php
require __DIR__ . '/includes/db.php';

$f = [
  'marka' => $_GET['marka'] ?? '', 'segment' => $_GET['segment'] ?? '', 'skrzynia' => $_GET['skrzynia'] ?? '',
  'paliwo' => $_GET['paliwo'] ?? '', 'poj1' => $_GET['poj1'] ?? '', 'poj2' => $_GET['poj2'] ?? '',
  'rok1' => $_GET['rok1'] ?? '', 'rok2' => $_GET['rok2'] ?? '', 'sortuj' => $_GET['sortuj'] ?? '',
];

$where = []; $types = ''; $params = [];
$add = function ($cond, $t, $v) use (&$where, &$types, &$params) { $where[] = $cond; $types .= $t; $params[] = $v; };
if ($f['marka'] !== '')    $add('ma.id_marka = ?', 'i', (int)$f['marka']);
if ($f['segment'] !== '')  $add('se.id_segment = ?', 'i', (int)$f['segment']);
if ($f['skrzynia'] !== '') $add('sb.id_skrzynia_biegow = ?', 'i', (int)$f['skrzynia']);
if ($f['paliwo'] !== '')   $add('pa.id_paliwo = ?', 'i', (int)$f['paliwo']);
if ($f['poj1'] !== '')     $add('si.pojemnosc >= ?', 'i', (int)$f['poj1']);
if ($f['poj2'] !== '')     $add('si.pojemnosc <= ?', 'i', (int)$f['poj2']);
if ($f['rok1'] !== '')     $add('mo.rocznik >= ?', 'i', (int)$f['rok1']);
if ($f['rok2'] !== '')     $add('mo.rocznik <= ?', 'i', (int)$f['rok2']);

$sorts = [
  'nazwa_asc'  => ['Marka A → Z', 'ma.nazwa ASC, mo.nazwa ASC'],
  'nazwa_desc' => ['Marka Z → A', 'ma.nazwa DESC, mo.nazwa DESC'],
  'moc_asc'    => ['Moc rosnąco', 'CAST(si.moc_km AS UNSIGNED) ASC'],
  'moc_desc'   => ['Moc malejąco', 'CAST(si.moc_km AS UNSIGNED) DESC'],
  'rok_desc'   => ['Najnowsze', 'mo.rocznik DESC'],
  'rok_asc'    => ['Najstarsze', 'mo.rocznik ASC'],
];
$order = isset($sorts[$f['sortuj']]) ? ' ORDER BY ' . $sorts[$f['sortuj']][1] : ' ORDER BY ma.nazwa ASC, mo.nazwa ASC';

$sql = "SELECT ma.nazwa, mo.nazwa, se.rodzaj, si.pojemnosc, si.moc_km, pa.rodzaj, sb.rodzaj, pl.nazwa, kl.rodzaj, mo.rocznik
        FROM model mo
        JOIN marka ma ON mo.id_marka = ma.id_marka
        JOIN segment se ON mo.id_segment = se.id_segment
        JOIN silnik si ON mo.id_silnik = si.id_silnik
        JOIN paliwo pa ON si.id_paliwo = pa.id_paliwo
        JOIN skrzynia_biegow sb ON mo.id_skrzynia = sb.id_skrzynia_biegow
        JOIN platforma pl ON mo.id_platforma = pl.id_platforma
        JOIN klasa kl ON mo.id_klasa = kl.id_klasa"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . $order;
$rows = q($con, $sql, $types, $params);

$base = ''; $active = 'index'; $title = 'Znajdź auto'; $subtitle = 'Filtruj bazę samochodów po marce, segmencie, silniku i roczniku.';
require __DIR__ . '/includes/header.php';
?>
<form method="get" class="card">
  <div class="grid">
    <div class="field"><label for="marka">Marka</label>
      <select id="marka" name="marka"><?= options(q($con, 'SELECT nazwa, id_marka FROM marka ORDER BY nazwa'), 'Wszystkie', $f['marka']) ?></select></div>
    <div class="field"><label for="segment">Segment</label>
      <select id="segment" name="segment"><?= options(q($con, 'SELECT rodzaj, id_segment FROM segment'), 'Wszystkie', $f['segment']) ?></select></div>
    <div class="field"><label for="skrzynia">Skrzynia biegów</label>
      <select id="skrzynia" name="skrzynia"><?= options(q($con, 'SELECT rodzaj, id_skrzynia_biegow FROM skrzynia_biegow'), 'Wszystkie', $f['skrzynia']) ?></select></div>
    <div class="field"><label for="paliwo">Rodzaj paliwa</label>
      <select id="paliwo" name="paliwo"><?= options(q($con, 'SELECT rodzaj, id_paliwo FROM paliwo'), 'Wszystkie', $f['paliwo']) ?></select></div>
    <div class="field"><span class="lbl">Pojemność silnika (cm³)</span>
      <div class="range"><input type="number" name="poj1" placeholder="od" value="<?= h($f['poj1']) ?>"><input type="number" name="poj2" placeholder="do" value="<?= h($f['poj2']) ?>"></div></div>
    <div class="field"><span class="lbl">Okres produkcji</span>
      <div class="range"><input type="number" name="rok1" placeholder="od" value="<?= h($f['rok1']) ?>"><input type="number" name="rok2" placeholder="do" value="<?= h($f['rok2']) ?>"></div></div>
    <div class="field"><label for="sortuj">Sortuj po</label>
      <select id="sortuj" name="sortuj"><option value="">Domyślnie</option>
        <?php foreach ($sorts as $k => $s): ?><option value="<?= $k ?>"<?= $f['sortuj'] === $k ? ' selected' : '' ?>><?= h($s[0]) ?></option><?php endforeach; ?>
      </select></div>
  </div>
  <div class="actions"><button class="btn" type="submit">Szukaj</button><a class="btn ghost" href="index.php">Wyczyść filtry</a></div>
</form>

<div class="section-title"><h2>Wyniki</h2><span class="badge"><?= count($rows) ?> <?= count($rows) === 1 ? 'auto' : 'aut' ?></span></div>
<?= table(['Marka','Model','Segment','Pojemność','Moc','Paliwo','Skrzynia','Platforma','Klasa','Rocznik'], $rows, [3 => '%s cm³', 4 => '%s KM']) ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
