<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");

$mode = $_GET['mode'] ?? 'session';
$allowedModes = ['session', 'cookies', 'mysql'];
if (!in_array($mode, $allowedModes, true)) {
    $mode = 'session';
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$formData = [
    'nama_student' => '',
    'kelas' => '',
    'jabatan' => ''
];

if (!empty($old)) {
    $formData = $old;
} elseif ($mode === 'session') {
    if (!empty($_SESSION['data_session'])) {
        $formData = $_SESSION['data_session'];
    }

} elseif ($mode === 'cookies') {

    $cookieData = json_decode(
        $_COOKIE['data_cookie'] ?? '{}',
        true
    );

    if (is_array($cookieData)) {
        $formData = array_merge($formData, $cookieData);
    }

} elseif ($mode === 'mysql') {



}elseif ($mode === 'mysql') {
    if ($conn) {
        $result = mysqli_query($conn, "SELECT nama_student, kelas, jabatan FROM permohonan ORDER BY id DESC LIMIT 1");
        if ($result && mysqli_num_rows($result) > 0) {
            $formData = mysqli_fetch_assoc($result);
        } elseif (!empty($_SESSION['data_session'])) {
            $formData = $_SESSION['data_session'];
        }
    } elseif (!empty($_SESSION['data_session'])) {
        $formData = $_SESSION['data_session'];
    }
}

$senarai_jabatan = [
    "Jabatan Teknologi Maklumat dan Komunikasi (JTMK)",
    "Jabatan Kejuruteraan Elektrik (JKE)",
    "Jabatan Kejuruteraan Mekanikal (JKM)",
    "Jabatan Perdagangan (JP)"
];

$jabatan_dipilih = $formData['jabatan'] ?? '';
$activeSession = $mode === 'session' ? 'fw-bold text-primary' : 'text-muted';
$activeCookies = $mode === 'cookies' ? 'fw-bold text-primary' : 'text-muted';
$activeMysql   = $mode === 'mysql' ? 'fw-bold text-primary' : 'text-muted';

$infoText = match ($mode) {
    'cookies' => 'Cookies: data hilang selepas tamat tempoh 60 saat (form dikosongkan).',
    'mysql'   => 'MySQL: data kekal (rekod terakhir dimuatkan semula ke dalam form).',
    default   => 'Session: data hilang selepas tutup browser (dipaparkan terus dalam form).',
};

require 'borang.view.php';