<?php
mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect('127.0.0.1', 'root', '', 'auto');
if (!$con) { http_response_code(500); die('Brak połączenia z bazą danych.'); }
mysqli_set_charset($con, 'utf8mb4');

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

/** Zwraca wszystkie wiersze zapytania (opcjonalnie z parametrami). */
function q($con, $sql, $types = '', $params = []) {
    $st = mysqli_prepare($con, $sql);
    if (!$st) return [];
    if ($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_NUM) : [];
    mysqli_stmt_close($st);
    return $rows;
}

/** Wykonuje INSERT; zwraca true/false. */
function exec_q($con, $sql, $types, $params) {
    $st = mysqli_prepare($con, $sql);
    if (!$st) return false;
    mysqli_stmt_bind_param($st, $types, ...$params);
    $ok = mysqli_stmt_execute($st);
    mysqli_stmt_close($st);
    return $ok;
}

/** <option> dla selectów: [[etykieta, wartość], ...] */
function options($rows, $placeholder, $sel = '') {
    $o = '<option value="">' . h($placeholder) . '</option>';
    foreach ($rows as $r) {
        $s = ((string)$r[1] === (string)$sel && $sel !== '') ? ' selected' : '';
        $o .= '<option value="' . h($r[1]) . '"' . $s . '>' . h($r[0]) . '</option>';
    }
    return $o;
}

/** Tabela wyników. $fmt = [indeks kolumny => format z %s] */
function table($cols, $rows, $fmt = []) {
    if (!$rows) return '<div class="empty">Brak wyników do wyświetlenia.</div>';
    $o = '<div class="table-wrap"><table><thead><tr>';
    foreach ($cols as $c) $o .= '<th>' . h($c) . '</th>';
    $o .= '</tr></thead><tbody>';
    foreach ($rows as $r) {
        $o .= '<tr>';
        foreach ($r as $i => $v) {
            $t = h($v);
            if (isset($fmt[$i])) $t = sprintf($fmt[$i], $t);
            $o .= '<td>' . $t . '</td>';
        }
        $o .= '</tr>';
    }
    return $o . '</tbody></table></div>';
}
