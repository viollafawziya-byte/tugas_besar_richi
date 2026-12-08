
<?php
// Mengambil nilai role dari URL
$role = isset($_GET['role']) ? $_GET['role'] : '';

// Menentukan judul form
$title = "Form Tambah User";

if ($role === 'Siswa') {
    $title = "Form Tambah User (Siswa)";
} elseif ($role === 'Guru') {
    $title = "Form Tambah User (Guru)";
} elseif ($role === 'Admin') {
    $title = "Form Tambah User (Admin)";
}

// Menampilkan navbar
require_once 'navbar.php';

// Mengembalikan role sesuai URL form
$role = isset($_GET['role']) ? $_GET['role'] : '';
?>

<style>
    :root {
        --color-primary: #3B2418;
        --color-secondary: #795548;
        --color-accent: #C6A15B;
        --color-beige: #E8D8C3;
        --color-background: #F5EBDD;

        /* Text */
        --color-heading: #2B211B;
        --color-text: #66564A;

        /* UI */
        --color-card: #FFFCF6;
        --color-border: #D6C5AE;
        --color-hover: #5D4037;
    }

    body {
        background-color: var(--color-background) !important;
        color: var(--color-text);
    }

    .form-brown {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(59, 36, 24, 0.08);
    }

    .header-brown {
        background-color: var(--color-primary);
        color: var(--color-card);
        border-bottom: 3px solid var(--color-accent);
        padding: 15px 20px;
    }

    .form-brown .card-body {
        padding: 24px;
    }

    .form-brown h5 {
        color: var(--color-heading);
        font-weight: 700;
    }

    .form-label {
        color: var(--color-heading);
        font-weight: 600;
    }

    .form-control,
    .form-select {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 10px 12px;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: var(--color-card);
        color: var(--color-heading);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .form-control::placeholder {
        color: #9A8878;
    }

    .form-select option {
        background-color: var(--color-card);
        color: var(--color-heading);
    }

    .form-check-input {
        border-color: var(--color-border);
    }

    .form-check-input:checked {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
    }

    .form-check-input:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .form-check-label {
        color: var(--color-text);
    }

    .btn-simpan {
        background-color: var(--color-primary);
        border: 1px solid var(--color-primary);
        color: var(--color-card);
        border-radius: 8px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-simpan:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    .btn-kembali {
        background-color: var(--color-beige);
        border: 1px solid var(--color-border);
        color: var(--color-primary);
        border-radius: 8px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-kembali:hover {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }

    hr {
        border-color: var(--color-border);
        opacity: 1;
        margin: 20px 0;
    }

    .text-muted {
        color: var(--color-text) !important;
    }

    @media (max-width: 576px) {
        .form-brown .card-body {
            padding: 18px;
        }

        .header-brown {
            padding: 13px 18px;
        }
    }
</style>

<div class="container py-4" style="max-width: 550px;">
    <div class="card shadow-sm form-brown">

        <div class="card-header header-brown fw-bold fs-5">
            <?= htmlspecialchars($title); ?>
        </div>

        <div class="card-body">

            <form action="aksi_tambah_user.php" method="POST">

                <input type="hidden" name="role"
                       value="<?= htmlspecialchars($role); ?>">

                <?php if ($role === 'Siswa'): ?>

                    <h5 class="mb-3">Data Profil Siswa</h5>

                    <div class="mb-3">
                        <label class="form-label">NIS:</label>
                        <input type="text" name="nis"
                               class="form-control"
                               placeholder="Contoh: 1234567890"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap:</label>
                        <input type="text" name="nama_lengkap"
                               class="form-control"
                               placeholder="Nama Lengkap Siswa"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas:</label>
                        <input type="text" name="kelas"
                               class="form-control"
                               placeholder="Contoh: XI-RPL-1"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Jenis Kelamin:</label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="jenis_kelamin"
                                   id="laki-laki-siswa"
                                   value="L" required>
                            <label class="form-check-label"
                                   for="laki-laki-siswa">
                                Laki-laki
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="jenis_kelamin"
                                   id="perempuan-siswa"
                                   value="P" required>
                            <label class="form-check-label"
                                   for="perempuan-siswa">
                                Perempuan
                            </label>
                        </div>
                    </div>

                    <hr>

                <?php elseif ($role === 'Guru'): ?>

                    <h5 class="mb-3">Data Profil Guru</h5>

                    <div class="mb-3">
                        <label class="form-label">NIP:</label>
                        <input type="text" name="nip"
                               class="form-control"
                               placeholder="Nomor Induk Pegawai"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap Guru:</label>
                        <input type="text" name="nama_guru"
                               class="form-control"
                               placeholder="Nama Lengkap Guru"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Jenis Kelamin:</label>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="jenis_kelamin"
                                   id="laki-laki-guru"
                                   value="L" required>
                            <label class="form-check-label"
                                   for="laki-laki-guru">
                                Laki-laki
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="radio"
                                   name="jenis_kelamin"
                                   id="perempuan-guru"
                                   value="P" required>
                            <label class="form-check-label"
                                   for="perempuan-guru">
                                Perempuan
                            </label>
                        </div>
                    </div>

                    <hr>

                <?php endif; ?>

                <h5 class="mb-3">Data Akun User</h5>

                <div class="mb-3">
                    <label class="form-label">Username Akun:</label>
                    <input type="text" name="username"
                           class="form-control"
                           placeholder="Contoh: ujang123"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Akun:</label>
                    <input type="password" name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Role</label>

                    <select name="role" class="form-select"
                            onchange="this.form.action='form_all.php'; this.form.method='GET'; this.form.submit();"
                            required>

                        <option value="" disabled
                            <?= empty($role) ? 'selected' : ''; ?>>
                            Pilih Role
                        </option>

                        <option value="Siswa"
                            <?= ($role === 'Siswa') ? 'selected' : ''; ?>>
                            Siswa
                        </option>

                        <option value="Guru"
                            <?= ($role === 'Guru') ? 'selected' : ''; ?>>
                            Guru
                        </option>

                        <option value="Admin"
                            <?= ($role === 'Admin') ? 'selected' : ''; ?>>
                            Admin
                        </option>

                    </select>

                    <small class="text-muted d-block mt-1">
                        Pilih Siswa atau Guru untuk menampilkan data profil.
                    </small>
                </div>

                <div class="mt-4">
                    <button type="submit" name="tambah"
                            class="btn btn-simpan px-4 me-2">
                        Simpan Data
                    </button>

                    <a href="daftar_siswa.php"
                       class="btn btn-kembali px-4">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
