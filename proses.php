<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_student = trim($_POST['nama_student'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $mode = $_POST['mode'] ?? 'session';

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

    $rekod = [
        'nama_student' => $nama_student,
        'kelas' => $kelas,
        'jabatan' => $jabatan
    ];

    if ($mode === 'session') {
        $_SESSION['data_session'] = $rekod;
    } elseif ($mode === 'cookies') {
        setcookie("data_cookie", json_encode($rekod), time() + 60, "/");
    } elseif ($mode === 'mysql' && $conn) {
        $check = mysqli_query($conn, "SELECT id FROM permohonan ORDER BY id DESC LIMIT 1");
        if ($check && mysqli_num_rows($check) > 0) {
            $row = mysqli_fetch_assoc($check);
            $id = (int) $row['id'];

            $stmt = mysqli_prepare($conn, "UPDATE permohonan SET nama_student = ?, kelas = ?, jabatan = ? WHERE id = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssi", $nama_student, $kelas, $jabatan, $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (nama_student, kelas, jabatan) VALUES (?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sss", $nama_student, $kelas, $jabatan);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }
    }

    header("Location: index.php?mode=" . urlencode($mode));
    exit();
}
?>