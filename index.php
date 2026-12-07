<?php
session_start();

$sumber = $_GET['sumber'] ?? '';

// kalau tak pilih apa-apa, tapi data session ada -> papar data session
if ($sumber == '' && isset($_SESSION['data'])) {
    $sumber = 'session';
}

$nilai = ['nama'=>'','no_matrik'=>'','emel'=>'','tarikh_mula'=>'','tarikh_tamat'=>'','sebab'=>''];
$errors = $_SESSION['errors'] ?? [];
$berjaya = $_SESSION['berjaya'] ?? '';

if (!empty($_SESSION['old'])) {
    // lepas error, kekalkan apa user dah taip
    $nilai = array_merge($nilai, $_SESSION['old']);
} elseif ($sumber == 'hantar' && isset($_SESSION['data_hantar'])) {
    // lepas tekan Hantar, data kekal dalam borang
    $nilai = $_SESSION['data_hantar'];
} elseif ($sumber == 'session' && isset($_SESSION['data'])) {
    $nilai = $_SESSION['data'];
} elseif ($sumber == 'cookies') {
    foreach ($nilai as $k => $v) {
        $nilai[$k] = $_COOKIE["borang_$k"] ?? '';
    }
} elseif ($sumber == 'mysql') {
    $conn = mysqli_connect("localhost", "root", "", "db_permohonan");
    $r = mysqli_query($conn, "SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($r)) $nilai = $row;
}
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['berjaya']);

function e($v) { return htmlspecialchars($v ?? ''); }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Borang Permohonan Cuti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- lebar borang: tukar 600px kalau nak lebih kecil / besar -->
  <div class="container my-4" style="max-width: 600px;">

    <div class="text-end mb-2">
      [ <a href="#" onclick="simpanKe('session'); return false;">Session</a> ]
      [ <a href="#" onclick="simpanKe('cookies'); return false;">Cookies</a> ]
      [ <a href="#" onclick="simpanKe('mysql'); return false;">MySQL</a> ]
    </div>

    <div class="card shadow-sm">
      <div class="card-body p-4">

        <h3 class="text-center mb-4">Borang Permohonan Cuti</h3>

        <?php if ($berjaya): ?>
          <div class="alert alert-success"><?= e($berjaya) ?></div>
        <?php endif; ?>

        <form id="borang" action="proses.php" method="POST">

          <input type="hidden" name="simpan" id="simpan" value="">

          <div class="mb-3">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control" value="<?= e($nilai['nama']) ?>">
            <small class="text-danger"><?= $errors['nama'] ?? '' ?></small>
          </div>

          <div class="mb-3">
            <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
            <input type="text" name="no_matrik" class="form-control" value="<?= e($nilai['no_matrik']) ?>">
            <small class="text-danger"><?= $errors['no_matrik'] ?? '' ?></small>
          </div>

          <div class="mb-3">
            <label class="form-label">Emel</label>
            <input type="email" name="emel" class="form-control" value="<?= e($nilai['emel']) ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Tarikh Mula Cuti</label>
            <input type="date" name="tarikh_mula" class="form-control" value="<?= e($nilai['tarikh_mula']) ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Tarikh Tamat Cuti</label>
            <input type="date" name="tarikh_tamat" class="form-control" value="<?= e($nilai['tarikh_tamat']) ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Sebab Cuti</label>
            <textarea name="sebab" class="form-control" rows="3"><?= e($nilai['sebab']) ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary"
                  onclick="document.getElementById('simpan').value='hantar';">Hantar</button>

        </form>

      </div>
    </div>

  </div>

  <script>
    // link atas kanan tekan -> isi jenis simpan -> hantar borang
    function simpanKe(jenis) {
      document.getElementById('simpan').value = jenis;
      document.getElementById('borang').submit();
    }
  </script>

  <?php if ($sumber == 'cookies'): ?>
  <script>
    // lepas 5 saat (5000 milisaat), data dalam borang hilang
    setTimeout(function () {
      document.querySelectorAll('#borang input[type=text], #borang input[type=email], #borang input[type=date], #borang textarea').forEach(function (el) {
        el.value = '';
      });
    }, 5000);
  </script>
  <?php endif; ?>

</body>
</html>