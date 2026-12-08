
<?php
session_start();
require_once 'koneksi.php';
require_once 'navbar.php';

$kelas = mysqli_real_escape_string($koneksi, $_GET['kelas']);
$mapel_id = (int) $_GET['mapel_id'];

// Mengambil data mengajar
$sql = "SELECT siswa.kelas, mengajar.mapel_id
        FROM mengajar
        JOIN siswa ON mengajar.siswa_id = siswa.id
        WHERE siswa.kelas = '$kelas'
        AND mengajar.mapel_id = $mapel_id
        LIMIT 1";

$hasil = mysqli_query($koneksi, $sql);
$mengajar = mysqli_fetch_assoc($hasil);

if (!$mengajar) {
    echo "<div class='container mt-4'>";
    echo "<div class='alert alert-warning'>Data mengajar tidak ditemukan.</div>";
    echo "<a href='daftar_mengajar.php' class='btn btn-secondary'>Kembali</a>";
    echo "</div>";
    require_once 'footer.php';
    exit;
}

// Mengambil daftar kelas
$sql_kelas = "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC";
$hasil_kelas = mysqli_query($koneksi, $sql_kelas);

// Mengambil daftar guru dan mata pelajaran
$sql_mapel = "SELECT mapel.id, mapel.nama_mapel,
              mapel.kode_mapel, guru.nama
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

    .brown-card {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(59, 36, 24, 0.08);
    }

    .brown-card .card-header {
        background-color: var(--color-primary);
        color: var(--color-card);
        border-bottom: 3px solid var(--color-accent);
        padding: 16px 20px;
    }

    .brown-card .card-header h3 {
        color: var(--color-card);
        font-weight: 700;
        margin: 0;
    }

    .brown-card .card-body {
        padding: 24px;
    }

    .form-label {
        color: var(--color-heading);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .brown-card .form-control,
    .brown-card .form-select {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 10px 12px;
    }

    .brown-card .form-control:focus,
    .brown-card .form-select:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
        outline: none;
    }

    .brown-card .form-select option {
        background-color: var(--color-card);
        color: var(--color-heading);
    }

    .btn-simpan {
        background-color: var(--color-primary);
        border: 1px solid var(--color-primary);
        color: var(--color-card);
        border-radius: 8px;
        padding: 9px 20px;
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
        padding: 9px 20px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-kembali:hover {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }

    @media (max-width: 576px) {
        .brown-card .card-body {
            padding: 18px;
        }

        .brown-card .card-header {
            padding: 14px 18px;
        }
    }
</style>

<div class="container mt-4 mb-4" style="max-width: 600px;">

    <div class="card brown-card">

        <div class="card-header">
            <h3 class="mb-0">Form Edit Mengajar</h3>
        </div>

        <div class="card-body">

            <form action="aksi_edit_mengajar.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Pilih Kelas</label>

                    <select name="kelas_baru" class="form-select" required>

                        <?php while ($baris = mysqli_fetch_assoc($hasil_kelas)) { ?>
                            <option value="<?= htmlspecialchars($baris['kelas']) ?>"
                                <?= $baris['kelas'] == $kelas ? 'selected' : '' ?>>
                                <?= htmlspecialchars($baris['kelas']) ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pilih Guru dan Mata Pelajaran</label>

                    <select name="mapel_id_baru" class="form-select" required>

                        <?php while ($mapel = mysqli_fetch_assoc($hasil_mapel)) { ?>
                            <option value="<?= $mapel['id'] ?>"
                                <?= $mapel['id'] == $mapel_id ? 'selected' : '' ?>>

                                <?= htmlspecialchars($mapel['nama']) ?>
                                - <?= htmlspecialchars($mapel['nama_mapel']) ?>
                                (<?= htmlspecialchars($mapel['kode_mapel']) ?>)

                            </option>
                        <?php } ?>

                    </select>
                </div>

                <input type="hidden" name="kelas_lama"
                       value="<?= htmlspecialchars($kelas) ?>">

                <input type="hidden" name="mapel_id_lama"
                       value="<?= $mapel_id ?>">

                <button type="submit" class="btn btn-simpan">
                    Edit
                </button>

                <a href="daftar_mengajar.php"
                   class="btn btn-kembali">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
