<?php
session_set_cookie_params(0);   // session hilang bila browser ditutup
session_start();

// penanda sekali pakai: borang mana nak dipaparkan (refresh = borang kosong)
$sumber  = $_SESSION['papar'] ?? '';
$errors  = $_SESSION['errors'] ?? [];

$nilai = ['nama'=>'','no_matrik'=>'','emel'=>'','tarikh_mula'=>'','tarikh_tamat'=>'','sebab'=>''];

if (!empty($_SESSION['old'])) {
    // lepas error, kekalkan apa yang user dah taip
    $nilai = array_merge($nilai, $_SESSION['old']);
} elseif ($sumber == 'session') {
    $nilai = array_merge($nilai, $_SESSION['data'] ?? []);
} elseif ($sumber == 'cookies') {
    // cookie tamat sendiri selepas 3 minit, kalau dah tamat nilai kosong
    foreach ($nilai as $k => $v) {
        $nilai[$k] = $_COOKIE["borang_$k"] ?? '';
    }
} elseif ($sumber == 'mysql') {
    $conn = mysqli_connect("localhost", "root", "", "db_permohonan");
    $r = mysqli_query($conn, "SELECT * FROM permohonan ORDER BY id LIMIT 1");
    if ($row = mysqli_fetch_assoc($r)) $nilai = array_merge($nilai, $row);
}

// buang penanda sekali pakai (BUKAN $_SESSION['data'], loker session kekal)
unset($_SESSION['papar'], $_SESSION['errors'], $_SESSION['old']);

function e($v) { return htmlspecialchars($v ?? ''); }

// semua logik dah siap, sekarang hidang paparan
require 'borang.view.php';