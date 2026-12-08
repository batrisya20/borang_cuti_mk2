<?php
session_set_cookie_params(0);   // session hilang bila browser ditutup
session_start();

// papar data SEKALI je (lepas tu refresh = borang kosong)
$sumber = $_SESSION['papar'] ?? '';

$nilai = ['nama'=>'','no_matrik'=>'','emel'=>'','tarikh_mula'=>'','tarikh_tamat'=>'','sebab'=>''];
$errors = $_SESSION['errors'] ?? [];
$berjaya = $_SESSION['berjaya'] ?? '';

if (!empty($_SESSION['old'])) {
    // lepas error, kekalkan apa user dah taip
    $nilai = array_merge($nilai, $_SESSION['old']);
} elseif ($sumber == 'hantar' && isset($_SESSION['data_hantar'])) {
    $nilai = $_SESSION['data_hantar'];
} elseif ($sumber == 'session' && isset($_SESSION['data'])) {
    $nilai = $_SESSION['data'];
} elseif ($sumber == 'cookies') {
    // papar data cookies hanya kalau belum tamat 3 minit
    if (($_COOKIE['borang_tamat'] ?? 0) > time()) {
        foreach ($nilai as $k => $v) {
            $nilai[$k] = $_COOKIE["borang_$k"] ?? '';
        }
    }
} elseif ($sumber == 'mysql') {
    $conn = mysqli_connect("localhost", "root", "", "db_permohonan");
    $r = mysqli_query($conn, "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($r)) $nilai = $row;
}

// buang tanda sekali pakai (BUKAN $_SESSION['data'], loker session kekal)
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['berjaya'], $_SESSION['papar'], $_SESSION['data_hantar']);

function e($v) { return htmlspecialchars($v ?? ''); }

// semua logik dah siap, sekarang hidang paparan
require 'borang.view.php';