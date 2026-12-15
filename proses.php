
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_student = trim($_POST['nama_student'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $mode = $_POST['mode'] ?? 'session';

    $allowedModes = ['session', 'cookies', 'mysql'];

    if (!in_array($mode, $allowedModes, true)) {
        $mode = 'session';
    }

    $errors = [];

    if ($nama_student === '') {
        $errors['nama_student'] = "Nama pelajar wajib diisi.";
    }

    if ($kelas === '') {
        $errors['kelas'] = "Kelas wajib diisi.";
    }

    if ($jabatan === '') {
        $errors['jabatan'] = "Sila pilih jabatan.";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;

        $_SESSION['old'] = [
            'nama_student' => $nama_student,
            'kelas' => $kelas,
            'jabatan' => $jabatan
        ];

        header("Location: index.php?mode=" . urlencode($mode));
        exit();
    }

    // Data pelajar
    $rekod = [
        'nama_student' => $nama_student,
        'kelas' => $kelas,
        'jabatan' => $jabatan
    ];

    // 1. SIMPAN KE SESSION
    $_SESSION['data_session'] = $rekod;

    // 2. SIMPAN KE COOKIES (60 saat)
    setcookie(
        "data_cookie",
        json_encode($rekod),
        time() + 60,
        "/"
    );

    // 3. SIMPAN KE MYSQL
    if ($conn) {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO permohonan
            (nama_student, kelas, jabatan)
            VALUES (?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $nama_student,
                $kelas,
                $jabatan
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($conn);

    // Kembali ke index mengikut butang yang dipilih
    header("Location: index.php?mode=" . urlencode($mode));
    exit();
}
?>
