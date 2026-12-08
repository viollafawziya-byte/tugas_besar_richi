<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';
include 'navbar.php';

$sql_guru = "SELECT id, nama FROM guru ORDER BY nama ASC";
$hasil_guru = mysqli_query($koneksi, $sql_guru);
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
        padding: 15px;
    }

    .brown-card .card-body h5 {
        font-weight: bold;
        margin-bottom: 18px;
        color: var(--color-heading);
    }

    /* Label */
    .brown-card .form-label {
        color: var(--color-heading);
        font-weight: 500;
    }

    /* Input dan Select */
    .brown-card .form-control,
    .brown-card .form-select {
        background-color: var(--color-card);
        color: var(--color-text);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 9px 12px;
    }

    .brown-card .form-control::placeholder {
        color: #A18D7A;
    }

    .brown-card .form-control:focus,
    .brown-card .form-select:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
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

<div class="container mt-4 mb-4" style="max-width: 550px;">

    <div class="card brown-card">

        <div class="card-header">
            <h5>Form Tambah Mata Pelajaran</h5>
        </div>

        <div class="card-body">

            <h5>Data Mata Pelajaran</h5>

            <form action="aksi_tambah_mapel.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Kode Mata Pelajaran</label>

                    <input
                        type="text"
                        name="kode_mapel"
                        class="form-control"
                        placeholder="Kode Mapel | Contoh: MP001"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Pelajaran</label>

                    <input
                        type="text"
                        name="nama_mapel"
                        class="form-control"
                        placeholder="Nama Mata Pelajaran | Contoh: Pemrograman Web"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Pilih Guru</label>

                    <select name="guru_id" class="form-select" required>
                        <option value="">Pilih Guru...</option>

                        <?php
                        if ($hasil_guru) {
                            while ($guru = mysqli_fetch_assoc($hasil_guru)) {
                        ?>
                            <option value="<?= $guru['id'] ?>">
                                <?= htmlspecialchars($guru['nama']) ?>
                            </option>
                        <?php
                            }
                        }
                        ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-simpan">
                    Simpan Data
                </button>

                <a href="daftar_mapel.php" class="btn btn-kembali">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>
