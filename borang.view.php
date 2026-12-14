<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Borang Permohonan Cuti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container my-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">

        <!-- 3 butang kanan atas: cuma papar data dari storan -->
        <form action="proses.php" method="POST" class="text-end mb-2">
          <button type="submit" name="papar" value="session" class="btn btn-primary btn-sm">Session</button>
          <button type="submit" name="papar" value="cookies" class="btn btn-warning btn-sm">Cookies</button>
          <button type="submit" name="papar" value="mysql" class="btn btn-success btn-sm">MySQL</button>
        </form>

        <div class="card shadow-sm">
          <div class="card-body p-4">

            <h3 class="text-center mb-4">Borang Permohonan Cuti</h3>

            <form action="proses.php" method="POST" novalidate>

              <div class="mb-3">
                <label class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= e($nilai['nama']) ?>">
                <small class="text-danger"><?= e($errors['nama'] ?? '') ?></small>
              </div>

              <div class="mb-3">
                <label class="form-label">No. Matrik <span class="text-danger">*</span></label>
                <input type="text" name="no_matrik" class="form-control" value="<?= e($nilai['no_matrik']) ?>">
                <small class="text-danger"><?= e($errors['no_matrik'] ?? '') ?></small>
              </div>

              <div class="mb-3">
                <label class="form-label">Emel</label>
                <input type="email" name="emel" class="form-control" value="<?= e($nilai['emel']) ?>">
                <small class="text-danger"><?= e($errors['emel'] ?? '') ?></small>
              </div>

              <div class="mb-3">
                <label class="form-label">Tarikh Mula Cuti</label>
                <input type="date" name="tarikh_mula" class="form-control" value="<?= e($nilai['tarikh_mula']) ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Tarikh Tamat Cuti</label>
                <input type="date" name="tarikh_tamat" class="form-control" value="<?= e($nilai['tarikh_tamat']) ?>">
                <small class="text-danger"><?= e($errors['tarikh_tamat'] ?? '') ?></small>
              </div>

              <div class="mb-3">
                <label class="form-label">Sebab Cuti</label>
                <textarea name="sebab" class="form-control" rows="3"><?= e($nilai['sebab']) ?></textarea>
              </div>

              <button type="submit" class="btn btn-dark">Hantar</button>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>

</body>
</html>