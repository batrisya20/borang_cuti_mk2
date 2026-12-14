<?php
session_set_cookie_params(0);   // session hilang bila browser ditutup
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: index.php");
  exit;
}

// A. Butang atas kanan (Session / Cookies / MySQL): cuma papar data, tak simpan
if (isset($_POST['papar'])) {
  if (in_array($_POST['papar'], ['session', 'cookies', 'mysql'])) {
    $_SESSION['papar'] = $_POST['papar'];
  }
  header("Location: index.php");
  exit;
}

// B. Butang Hantar
$data = [
  'nama'         => trim($_POST['nama'] ?? ''),
  'no_matrik'    => trim($_POST['no_matrik'] ?? ''),
  'emel'         => trim($_POST['emel'] ?? ''),
  'tarikh_mula'  => $_POST['tarikh_mula'] ?? '',
  'tarikh_tamat' => $_POST['tarikh_tamat'] ?? '',
  'sebab'        => trim($_POST['sebab'] ?? '')
];

// 1. Semak data (mesej error dari PHP)
$errors = [];

if ($data['nama'] === '') {
  $errors['nama'] = 'Sila isi nama penuh';
}

if ($data['no_matrik'] === '') {
  $errors['no_matrik'] = 'Sila isi no. matrik';
} elseif (!preg_match('/^[A-Za-z0-9]+$/', $data['no_matrik'])) {
  $errors['no_matrik'] = 'No. matrik mesti huruf dan nombor sahaja';
} elseif (strlen($data['no_matrik']) !== 12) {
  $errors['no_matrik'] = 'No. matrik mestilah 12 aksara';
}

if ($data['emel'] !== '' && !filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
  $errors['emel'] = 'E-mel anda tidak lengkap';
}

if ($data['tarikh_mula'] !== '' && $data['tarikh_tamat'] !== ''
    && $data['tarikh_tamat'] < $data['tarikh_mula']) {
  $errors['tarikh_tamat'] = 'Tarikh tamat tidak boleh sebelum tarikh mula';
}

if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old'] = $data;
  header("Location: index.php");
  exit;
}

// 2. Simpan ke 3 tempat sekali gus

// 2a. Session: hilang bila tutup browser
$_SESSION['data'] = $data;

// 2b. Cookies: ada tempoh tamat 3 minit (180 saat)
foreach ($data as $k => $v) {
  setcookie("borang_$k", $v, time() + 180, '/');
}

// 2c. MySQL: hanya 1 data. Belum ada -> INSERT, dah ada -> UPDATE
$mula  = $data['tarikh_mula']  !== '' ? $data['tarikh_mula']  : null;
$tamat = $data['tarikh_tamat'] !== '' ? $data['tarikh_tamat'] : null;

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
$r = mysqli_query($conn, "SELECT id FROM permohonan ORDER BY id LIMIT 1");
$ada = mysqli_fetch_assoc($r);

if ($ada) {
  $stmt = mysqli_prepare($conn,
    "UPDATE permohonan SET nama=?, no_matrik=?, emel=?, tarikh_mula=?, tarikh_tamat=?, sebab=? WHERE id=?");
  mysqli_stmt_bind_param($stmt, "ssssssi",
    $data['nama'], $data['no_matrik'], $data['emel'], $mula, $tamat, $data['sebab'], $ada['id']);
} else {
  $stmt = mysqli_prepare($conn,
    "INSERT INTO permohonan (nama,no_matrik,emel,tarikh_mula,tarikh_tamat,sebab) VALUES (?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "ssssss",
    $data['nama'], $data['no_matrik'], $data['emel'], $mula, $tamat, $data['sebab']);
}
mysqli_stmt_execute($stmt);

// 3. Balik ke borang, papar data yang baru disimpan
$_SESSION['papar'] = 'session';
header("Location: index.php");
exit;