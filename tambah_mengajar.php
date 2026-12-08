<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';
include 'navbar.php';

// Mengambil daftar kelas
$sql_kelas = "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC";
$hasil_kelas = mysqli_query($koneksi, $sql_kelas);

// Mengambil daftar guru dan mata pelajaran
$sql_mapel = "SELECT mapel.id, mapel.nama_mapel, guru.nama
              FROM mapel
              JOIN guru ON mapel.guru_id = guru.id
              ORDER BY guru.nama ASC";

$hasil_mapel = mysqli_query($koneksi, $sql_mapel);
?>

<style>
    :root {
        --color-primary: #3B2418;
        --color-secondary: #795548;
        --color-accent: #C6A15B;
        --color-beige: #E8D8C3;
        --color-background: #F5EBDD;

        --color-heading: #2B211B;
        --color-text: #66564A;

        --color-card: #FFFCF6;
        --color-border: #D6C5AE;
        --color-hover: #5D4037;
    }

    body {
        background-color: var(--color-background);
        color: var(--color-text);
    }

    /* Card Form */
    .brown-card {
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        background-color: var(--color-card);
        box-shadow: 0 4px 12px rgba(59, 36, 24, 0.08);
    }

    /* Header Card */
    .brown-card .card-header {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border-bottom: 1px solid var(--color-border);
        padding: 14px 18px;
    }

    .brown-card .card-header h5 {
        color: var(--color-heading);
        font-weight: 600;
    }

    /* Body Card */
    .brown-card .card-body {
        padding: 20px;
    }

    .brown-card h5 {
        color: var(--color-heading);
        font-weight: 600;
    }

    /* Label */
    .brown-card .form-label {
        color: var(--color-heading);
        font-weight: 500;
    }

    /* Select */
    .brown-card .form-select {
        background-color: var(--color-card);
        color: var(--color-text);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 10px 12px;
    }

    .brown-card .form-select:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Tombol Simpan */
    .btn-simpan {
        background-color: var(--color-primary);
        border: 1px solid var(--color-primary);
        color: #FFFCF6;
        border-radius: 7px;
        padding: 8px 16px;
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
        border-radius: 7px;
        padding: 8px 16px;
        transition: 0.3s;
    }

    .btn-kembali:hover {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }

    /* Alert */
    .alert-success {
        background-color: #E5EBDD;
        border-color: #C5D4B8;
        color: #405B35;
    }

    .alert-warning {
        background-color: #F5EBD5;
        border-color: var(--color-accent);
        color: var(--color-primary);
    }
</style>

<div class="container mt-4 mb-4" style="max-width: 550px;">

    <div class="card brown-card">

        <div class="card-header">
            <h5 class="mb-0">Form Tambah Mengajar</h5>
        </div>

        <div class="card-body">

            <h5>Pengajar</h5>

            <?php if (isset($_GET['status']) && $_GET['status'] === 'berhasil') { ?>
                <div class="alert alert-success">
                    Data mengajar berhasil ditambahkan!
                </div>
            <?php } ?>

            <?php if (isset($_GET['status']) && $_GET['status'] === 'duplikat') { ?>
                <div class="alert alert-warning">
                    Data mengajar sudah tersedia untuk kelas tersebut.
                </div>
            <?php } ?>

            <form action="aksi_tambah_mengajar.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Pilih Kelas</label>

                    <select name="kelas" class="form-select" required>
                        <option value="">Pilih Kelas...</option>

                        <?php
                        if ($hasil_kelas) {
                            while ($kelas = mysqli_fetch_assoc($hasil_kelas)) {
                        ?>
                            <option value="<?= htmlspecialchars($kelas['kelas']) ?>">
                                <?= htmlspecialchars($kelas['kelas']) ?>
                            </option>
                        <?php
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Pilih Guru</label>

                    <select name="mapel_id" class="form-select" required>
                        <option value="">Pilih Guru...</option>

                        <?php
                        if ($hasil_mapel) {
                            while ($mapel = mysqli_fetch_assoc($hasil_mapel)) {
                        ?>
                            <option value="<?= $mapel['id'] ?>">
                                <?= htmlspecialchars($mapel['nama']) ?>
                                | <?= htmlspecialchars($mapel['nama_mapel']) ?>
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

                <a href="daftar_mengajar.php" class="btn btn-kembali">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>
