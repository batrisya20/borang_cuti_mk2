<?php
session_start();

$error = $_SESSION['error'] ?? "";
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Cuti</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow p-4">

        <!-- TAJUK -->
        <h2 class="text-center mb-4">
            BORANG PERMOHONAN CUTI
        </h2>

       <!-- 3 BUTTON -->
<div class="text-end mb-4">

    <a href="proses.php?papar=session"
    class="btn btn-link text-decoration-none text-dark p-1">
        [Session]
    </a>

    <a href="proses.php?papar=cookies"
    class="btn btn-link text-decoration-none text-dark p-1">
        [Cookies]
    </a>

    <a href="proses.php?papar=mysql"
    class="btn btn-link text-decoration-none text-dark p-1">
        [MySQL]
    </a>

</div>

        <!-- ERROR MESSAGE -->
        <?php if ($error != ""): ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <!-- SUCCESS MESSAGE -->
        <?php if (isset($_GET['berjaya'])): ?>

            <div class="alert alert-success">
                Permohonan cuti berjaya dihantar!
            </div>

        <?php endif; ?>


        <!-- BORANG -->
        <form action="proses.php" method="POST">

            <!-- 1. NAMA -->
            <div class="mb-3">

                <label class="form-label">
                    Nama Penuh *
                </label>

                <input type="text"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama penuh"
                required>

            </div>


            <!-- 2. NO MATRIK -->
            <div class="mb-3">

                <label class="form-label">
                    No. Matrik *
                </label>

                <input type="text"
                name="matrik"
                class="form-control"
                placeholder="Masukkan nombor matrik"
                required>

            </div>


            <!-- 3. TARIKH MULA -->
            <div class="mb-3">

                <label class="form-label">
                    Tarikh Mula Cuti
                </label>

                <input type="date"
                name="tarikh_mula"
                class="form-control">

            </div>


            <!-- 4. TARIKH AKHIR -->
            <div class="mb-3">

                <label class="form-label">
                    Tarikh Akhir Cuti
                </label>

                <input type="date"
                name="tarikh_akhir"
                class="form-control">

            </div>


            <!-- 5. SEBAB CUTI -->
            <div class="mb-3">

                <label class="form-label">
                    Sebab Permohonan Cuti
                </label>

                <textarea name="sebab"
                class="form-control"
                rows="3"
                placeholder="Nyatakan sebab permohonan cuti"></textarea>

            </div>


            <!-- BUTTON SUBMIT DAN RESET -->
            <div class="d-grid gap-2">

                <button type="submit"
                class="btn btn-primary">
                    Hantar Permohonan
                </button>

                <button type="reset"
                class="btn btn-secondary">
                    Reset
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>