
<?php
require_once 'navbar.php';
?>

<style>
    :root {
        /* Main Colors */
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
        background-color: var(--color-background);
        color: var(--color-text);
    }

    /* Card Form */
    .form-card {
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        background-color: var(--color-card);
        box-shadow: 0 2px 8px rgba(59, 36, 24, 0.08);
    }

    /* Card Header */
    .form-card .card-header {
        background-color: var(--color-primary);
        color: var(--color-card);
        border-bottom: 1px solid var(--color-border);
        padding: 12px 15px;
    }

    .form-card .card-header h5 {
        font-weight: bold;
        margin: 0;
    }

    /* Card Body */
    .form-card .card-body {
        padding: 20px;
    }

    .form-card .card-body h5 {
        font-weight: bold;
        margin-bottom: 18px;
        color: var(--color-primary);
    }

    /* Label */
    .form-label {
        color: var(--color-heading);
        font-weight: 600;
    }

    /* Input */
    .form-card .form-control {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 8px;
    }

    .form-card .form-control::placeholder {
        color: var(--color-text);
        opacity: 0.65;
    }

    .form-card .form-control:focus {
        background-color: var(--color-card);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Radio Button */
    .form-card .form-check-input {
        border-color: var(--color-border);
    }

    .form-card .form-check-input:checked {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
    }

    .form-card .form-check-input:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .form-check-label {
        color: var(--color-text);
    }

    /* Garis Pemisah */
    .form-card hr {
        border-color: var(--color-border);
        opacity: 1;
        margin: 25px 0;
    }

    /* Tombol Simpan */
    .btn-simpan {
        background-color: var(--color-primary);
        border: 1px solid var(--color-primary);
        color: white;
        transition: 0.3s;
    }

    .btn-simpan:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    /* Tombol Kembali */
    .btn-kembali {
        background-color: var(--color-beige);
        border: 1px solid var(--color-border);
        color: var(--color-primary);
        transition: 0.3s;
    }

    .btn-kembali:hover {
        background-color: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .form-card .card-body {
            padding: 15px;
        }
    }
</style>

<!-- Awal Content -->
<div class="container mt-4 mb-4">

    <!-- Awal Kolom -->
    <div class="row justify-content-center">

        <div class="col-md-8">

            <!-- Awal Card -->
            <div class="card form-card">

                <div class="card-header">
                    <h5>Form Tambah User (Siswa)</h5>
                </div>

                <div class="card-body">

                    <h5>Data Profil User 2</h5>

                    <form action="aksi_tambah_user.php" method="POST">

                        <div class="mb-3">
                            <label for="nis" class="form-label">NIS:</label>

                            <input type="text"
                                   class="form-control"
                                   id="nis"
                                   name="nis"
                                   placeholder="Nomor Induk Siswa | Contoh: 1234567890"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap:</label>

                            <input type="text"
                                   class="form-control"
                                   id="nama_lengkap"
                                   name="nama_lengkap"
                                   placeholder="Nama Lengkap Siswa | Contoh: Ujang Asep"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas:</label>

                            <input type="text"
                                   class="form-control"
                                   id="kelas"
                                   name="kelas"
                                   placeholder="Kelas Siswa | Contoh: XI-RPL-1"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin:</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       id="laki"
                                       value="L"
                                       required>

                                <label class="form-check-label" for="laki">
                                    Laki-laki
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       id="perempuan"
                                       value="P">

                                <label class="form-check-label" for="perempuan">
                                    Perempuan
                                </label>
                            </div>
                        </div>

                        <hr>

                        <h5>Data Kredensial Akun</h5>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username:</label>

                            <input type="text"
                                   class="form-control"
                                   id="username"
                                   name="username"
                                   placeholder="Username Akun | Contoh: ujang123"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Akun:</label>

                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   placeholder="Password Akun | Contoh: password123"
                                   required>
                        </div>

                        <div class="mb-3">
                            <input type="text"
                                   class="form-control"
                                   name="role"
                                   value="siswa"
                                   readonly hidden>
                        </div>

                        <button type="submit"
                                name="tambah"
                                class="btn btn-simpan">
                            Simpan Data
                        </button>

                        <a href="daftar_siswa.php"
                           class="btn btn-kembali">
                            Kembali
                        </a>

                    </form>

                </div>
            </div>
            <!-- Akhir Card -->

        </div>

    </div>
    <!-- Akhir Kolom -->

</div>
<!-- Akhir Content -->

<?php
require_once 'footer.php';
?>
