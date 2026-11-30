<?php
// Wymaga: $base ('' lub '../'), $active, $title, opcjonalnie $subtitle
$nav = [
  'index'      => ['Znajdź auto', $base . 'index.php'],
  'koncern'    => ['Koncern',     $base . 'podstrony/dodaj_auto_koncern.php'],
  'marka'      => ['Marka',       $base . 'podstrony/dodaj_auto_marka.php'],
  'platforma'  => ['Platforma',   $base . 'podstrony/dodaj_auto_platforma.php'],
  'silnik'     => ['Silnik',      $base . 'podstrony/dodaj_auto_silnik.php'],
  'auto'       => ['Dodaj auto',  $base . 'podstrony/dodaj_auto_auto.php'],
];
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title) ?> · Baza samochodów</title>
  <link rel="stylesheet" href="<?= $base ?>style/styl1.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-in">
    <a class="brand" href="<?= $base ?>index.php"><img src="<?= $base ?>logo.png" alt="" onerror="this.remove()"><span>Baza <b>samochodów</b></span></a>
    <nav class="nav">
      <?php foreach ($nav as $k => $n): ?>
        <a href="<?= $n[1] ?>" class="<?= $k === $active ? 'active' : '' ?><?= $k === 'auto' ? ' cta' : '' ?>"><?= h($n[0]) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main class="container">
  <div class="page-head"><h1><?= h($title) ?></h1><?php if (!empty($subtitle)): ?><p><?= h($subtitle) ?></p><?php endif; ?></div>
