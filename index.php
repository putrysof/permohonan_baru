<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");

$mode = $_GET['mode'] ?? 'session';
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
    $formData = [
        'nama_student' => '',
        'kelas' => '',
        'jabatan' => ''
    ];
} elseif ($mode === 'mysql') {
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
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Pelajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5" style="max-width: 650px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">

            <div class="text-end mb-3">
                <a href="?mode=session" class="text-decoration-none <?= $mode === 'session' ? 'fw-bold text-primary' : 'text-muted' ?>">[ Session ]</a>
                <a href="?mode=cookies" class="text-decoration-none <?= $mode === 'cookies' ? 'fw-bold text-primary' : 'text-muted' ?>">[ Cookies ]</a>
                <a href="?mode=mysql" class="text-decoration-none <?= $mode === 'mysql' ? 'fw-bold text-primary' : 'text-muted' ?>">[ MySQL ]</a>
            </div>

            <h3 class="text-center mb-4">Borang Permohonan Pelajar</h3>

            <form action="proses.php" method="POST">
                <input type="hidden" name="mode" value="<?= htmlspecialchars($mode) ?>">

                <div class="mb-3">
                    <label for="namaStudent" class="form-label">Nama Pelajar<span class="text-danger">*</span></label>
                    <input type="text"
                           id="namaStudent"
                           name="nama_student"
                           value="<?= htmlspecialchars($formData['nama_student'] ?? '') ?>"
                           placeholder="Contoh: Aisyah Humaira"
                           class="form-control <?= isset($errors['nama_student']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['nama_student'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['nama_student']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label for="kelasInput" class="form-label">Kelas<span class="text-danger">*</span></label>
                    <input type="text"
                           id="kelasInput"
                           name="kelas"
                           value="<?= htmlspecialchars($formData['kelas'] ?? '') ?>"
                           placeholder="Contoh: DDT4A / MK02"
                           class="form-control <?= isset($errors['kelas']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['kelas'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['kelas']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="jabatanSelect" class="form-label">Jabatan<span class="text-danger">*</span></label>
                    <select id="jabatanSelect"
                            name="jabatan"
                            class="form-select <?= isset($errors['jabatan']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih Jabatan --</option>
                        <?php
                        $senarai_jabatan = [
                            "Jabatan Teknologi Maklumat dan Komunikasi (JTMK)",
                            "Jabatan Kejuruteraan Elektrik (JKE)",
                            "Jabatan Kejuruteraan Mekanikal (JKM)",
                            "Jabatan Perdagangan (JP)"
                        ];
                        $jabatan_dipilih = $formData['jabatan'] ?? '';
                        foreach ($senarai_jabatan as $jab):
                        ?>
                            <option value="<?= htmlspecialchars($jab) ?>" <?= $jabatan_dipilih === $jab ? 'selected' : '' ?>>
                                <?= htmlspecialchars($jab) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['jabatan'])): ?>
                        <div class="invalid-feedback"><?= htmlspecialchars($errors['jabatan']) ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary w-100">Hantar</button>
            </form>

            <hr class="my-4">

            <?php if ($mode === 'session'): ?>
                <p class="small text-muted mb-0">Session: data hilang selepas tutup browser (dipaparkan terus dalam form).</p>
            <?php elseif ($mode === 'cookies'): ?>
                <p class="small text-muted mb-0">Cookies: data hilang selepas tamat tempoh 60 saat (form dikosongkan).</p>
            <?php elseif ($mode === 'mysql'): ?>
                <p class="small text-muted mb-0">MySQL: data kekal (rekod terakhir dimuatkan semula ke dalam form).</p>
            <?php endif; ?>

        </div>
    </div>
</div>
</body>
</html>