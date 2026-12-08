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

    /* Card */
    .brown-card {
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        background-color: var(--color-card);
        box-shadow: 0 2px 8px rgba(59, 36, 24, 0.08);
    }

    /* Card Header */
    .brown-card .card-header {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border-bottom: 1px solid var(--color-border);
        padding: 10px 15px;
    }

    .brown-card .card-header h5 {
        font-weight: bold;
        margin: 0;
        color: var(--color-heading);
    }

    /* Card Body */
    .brown-card .card-body {
        padding: 20px;
    }

    .brown-card .card-body h5 {
        font-weight: bold;
        margin-bottom: 18px;
        color: var(--color-heading);
    }

    /* Label */
    .brown-card .form-label,
    .brown-card .form-check-label {
        color: var(--color-text);
        font-weight: 500;
    }

    /* Input */
    .brown-card .form-control {
        background-color: var(--color-card);
        color: var(--color-text);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 9px 12px;
    }

    .brown-card .form-control::placeholder {
        color: #A18D7A;
    }

    .brown-card .form-control:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Radio Button */
    .brown-card .form-check-input {
        border-color: var(--color-secondary);
        cursor: pointer;
    }

    .brown-card .form-check-input:checked {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
    }

    .brown-card .form-check-input:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Garis Pemisah */
    .brown-card hr {
        border-color: var(--color-border);
        opacity: 1;
    }

    /* Tombol Daftar */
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
        background-color: var(--color-accent);
        border: 1px solid var(--color-accent);
        color: var(--color-primary);
        transition: 0.3s;
    }

    .btn-kembali:hover {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }
</style>

<div class="container mt-4 mb-4">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card brown-card">

                <div class="card-header">
                    <h5>Register Siswa</h5>
                </div>

                <div class="card-body">

                    <h5>Data Profil Siswa</h5>

                    <form action="aksi_register.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">NIS:</label>

                            <input type="text"
                                   class="form-control"
                                   name="nis"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap:</label>

                            <input type="text"
                                   class="form-control"
                                   name="nama_lengkap"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas:</label>

                            <input type="text"
                                   class="form-control"
                                   name="kelas"
                                   placeholder="Contoh: XI RPL 4"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin:</label>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       value="L"
                                       required>

                                <label class="form-check-label">
                                    Laki-laki
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       value="P">

                                <label class="form-check-label">
                                    Perempuan
                                </label>
                            </div>
                        </div>

                        <hr>

                        <h5>Data Akun Siswa</h5>

                        <div class="mb-3">
                            <label class="form-label">Username:</label>

                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password:</label>

                            <input type="password"
                                   class="form-control"
                                   name="password"
                                   required>
                        </div>

                        <div class="text-end mt-4">

                            <a href="login.php"
                               class="btn btn-kembali">
                                Kembali
                            </a>

                            <button type="submit"
                                    name="daftar"
                                    class="btn btn-simpan">
                                Daftar
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>
