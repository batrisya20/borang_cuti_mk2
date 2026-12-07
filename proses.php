<?php
session_start();

$data = [
  'nama'         => trim($_POST['nama'] ?? ''),
  'no_matrik'    => trim($_POST['no_matrik'] ?? ''),
  'emel'         => trim($_POST['emel'] ?? ''),
  'tarikh_mula'  => $_POST['tarikh_mula'] ?? '',
  'tarikh_tamat' => $_POST['tarikh_tamat'] ?? '',
  'sebab'        => trim($_POST['sebab'] ?? '')
];

$simpan = $_POST['simpan'] ?? '';

// 0. Borang kosong + tekan link (bukan Hantar) -> cuma papar data yang dah ada
if ($simpan !== 'hantar' && implode('', $data) === '') {
  unset($_SESSION['errors'], $_SESSION['old']);
  header("Location: index.php?sumber=$simpan");
  exit;
}

// 1. Semak required (Nama dan No. Matrik)
$errors = [];
if ($data['nama'] === '')      $errors['nama']      = 'Nama wajib diisi';
if ($data['no_matrik'] === '') $errors['no_matrik'] = 'No. Matrik wajib diisi';

if (!empty($errors)) {
  $_SESSION['errors'] = $errors;
  $_SESSION['old'] = $data;
  header("Location: index.php");
  exit;
}

// tarikh kosong -> NULL supaya MySQL tak error
$mula  = $data['tarikh_mula']  !== '' ? $data['tarikh_mula']  : null;
$tamat = $data['tarikh_tamat'] !== '' ? $data['tarikh_tamat'] : null;

// 2. Simpan ikut butang / link yang ditekan
if ($simpan == 'session') {
  $_SESSION['data'] = $data;                   // kekal sampai tutup browser

} elseif ($simpan == 'cookies') {
  foreach ($data as $k => $v) {
    setcookie("borang_$k", $v, time() + 300);    // hilang lepas 5 saat
  }

} elseif ($simpan == 'mysql') {
  $conn = mysqli_connect("localhost", "root", "", "db_permohonan");
  $stmt = mysqli_prepare($conn,
    "INSERT INTO permohonan (nama,no_matrik,emel,tarikh_mula,tarikh_tamat,sebab) VALUES (?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "ssssss",
    $data['nama'], $data['no_matrik'], $data['emel'], $mula, $tamat, $data['sebab']);
  mysqli_stmt_execute($stmt);                  // data kekal dalam database

} elseif ($simpan == 'hantar') {
  $conn = mysqli_connect("localhost", "root", "", "db_permohonan");
  $stmt = mysqli_prepare($conn,
    "INSERT INTO permohonan (nama,no_matrik,emel,tarikh_mula,tarikh_tamat,sebab) VALUES (?,?,?,?,?,?)");
  mysqli_stmt_bind_param($stmt, "ssssss",
    $data['nama'], $data['no_matrik'], $data['emel'], $mula, $tamat, $data['sebab']);
  mysqli_stmt_execute($stmt);

  $_SESSION['data_hantar'] = $data;            // supaya data kekal dalam borang
  $_SESSION['berjaya'] = 'Permohonan berjaya dihantar';
  header("Location: index.php?sumber=hantar");
  exit;
}

// 3. Balik ke borang dan papar data
header("Location: index.php?sumber=$simpan");
exit;