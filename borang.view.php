<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Pelajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    
<div class="d-flex justify-content-end gap-2 mb-3">

    <a href="?mode=session"
       class="btn btn-sm <?= $mode === 'session' ? 'btn-primary' : 'btn-outline-primary' ?>">
        Session
    </a>

    <a href="?mode=cookies"
       class="btn btn-sm <?= $mode === 'cookies' ? 'btn-primary' : 'btn-outline-primary' ?>">
        Cookies
    </a>

    <a href="?mode=mysql"
       class="btn btn-sm <?= $mode === 'mysql' ? 'btn-primary' : 'btn-outline-primary' ?>">
        MySQL
    </a>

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
                                <?php foreach ($senarai_jabatan as $jab): ?>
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

                

</div>
</div>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>