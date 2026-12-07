<?php

session_start();

/* DATABASE CONNECTION */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_permohonan"
);

if (!$conn) {
    die("Database connection failed: "
    . mysqli_connect_error());
}


/* PROCESS FORM */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? "");
    $matrik = trim($_POST['matrik'] ?? "");
    $tarikh_mula = $_POST['tarikh_mula'] ?? "";
    $tarikh_akhir = $_POST['tarikh_akhir'] ?? "";
    $sebab = trim($_POST['sebab'] ?? "");

    /* CHECK REQUIRED FIELD */

    if ($nama == "" || $matrik == "") {

        $_SESSION['error'] =
        "Sila isi Nama Penuh dan No. Matrik.";

        header("Location: index.php");
        exit();

    }

    /* INSERT DATA MYSQL */

    $sql = "INSERT INTO permohonan
    (nama, matrik, tarikh_mula, tarikh_akhir, sebab)
    VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    $tarikh_mula = $tarikh_mula ?: null;
    $tarikh_akhir = $tarikh_akhir ?: null;

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $matrik,
        $tarikh_mula,
        $tarikh_akhir,
        $sebab
    );

    if (mysqli_stmt_execute($stmt)) {

        /* SESSION */

        $_SESSION['nama'] = $nama;
        $_SESSION['matrik'] = $matrik;

        /* COOKIES */

        setcookie(
            "nama_pemohon",
            $nama,
            time() + 86400,
            "/"
        );

        header("Location: index.php?berjaya=1");
        exit();

    } else {

        die("Data gagal disimpan: "
        . mysqli_error($conn));

    }

}


/* DISPLAY DATA */

if (isset($_GET['papar'])) {

    $papar = $_GET['papar'];

    echo '<!DOCTYPE html>
    <html lang="ms">

    <head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1">

    <title>Maklumat Permohonan Cuti</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    </head>

    <body class="bg-light">

    <div class="container mt-5">

    <div class="card shadow p-4">';


    /* SESSION */

    if ($papar == "session") {

        echo "<h3>Session Data</h3>";

        if (isset($_SESSION['nama'])) {

            echo "<div class='alert alert-info'>";

            echo "Nama: "
            . htmlspecialchars($_SESSION['nama'])
            . "<br>";

            echo "No. Matrik: "
            . htmlspecialchars($_SESSION['matrik'] ?? '');

            echo "</div>";

        } else {

            echo "<div class='alert alert-warning'>";
            echo "Tiada data Session.";
            echo "</div>";

        }

    }


    /* COOKIES */

    elseif ($papar == "cookies") {

        echo "<h3>Cookies Data</h3>";

        if (isset($_COOKIE['nama_pemohon'])) {

            echo "<div class='alert alert-success'>";

            echo "Nama Pemohon: "
            . htmlspecialchars($_COOKIE['nama_pemohon']);

            echo "</div>";

        } else {

            echo "<div class='alert alert-warning'>";
            echo "Tiada data Cookies.";
            echo "</div>";

        }

    }


    /* MYSQL */

    elseif ($papar == "mysql") {

        echo "<h3>MySQL Data</h3>";

        $result = mysqli_query(
            $conn,
            "SELECT * FROM permohonan
            ORDER BY id DESC LIMIT 1"
        );

        if (mysqli_num_rows($result) > 0) {

            $data = mysqli_fetch_assoc($result);

            echo "<div class='alert alert-warning'>";

            echo "Nama: "
            . htmlspecialchars($data['nama'])
            . "<br>";

            echo "No. Matrik: "
            . htmlspecialchars($data['matrik'])
            . "<br>";

            echo "Tarikh Mula Cuti: "
            . htmlspecialchars($data['tarikh_mula'] ?? '')
            . "<br>";

            echo "Tarikh Akhir Cuti: "
            . htmlspecialchars($data['tarikh_akhir'] ?? '')
            . "<br>";

            echo "Sebab Cuti: "
            . nl2br(htmlspecialchars($data['sebab'] ?? ''));

            echo "</div>";

        } else {

            echo "<div class='alert alert-warning'>";
            echo "Tiada rekod permohonan cuti.";
            echo "</div>";

        }

    }


    echo '<a href="index.php"
    class="btn btn-primary mt-3">
    Kembali ke Borang
    </a>

    </div>
    </div>

    </body>
    </html>';

}

?>