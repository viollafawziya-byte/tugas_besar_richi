
<?php
include 'koneksi.php';
include 'navbar.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT * FROM mapel WHERE id = $id";
$hasil = mysqli_query($koneksi, $sql);
$mapel = mysqli_fetch_assoc($hasil);

if (!$mapel) {
    echo "<div class='container mt-4'>
          <div class='alert alert-danger'>Data mata pelajaran tidak ditemukan.</div>
          </div>";
    require_once 'footer.php';
    exit;
}

$sql_guru = "SELECT id, nama FROM guru ORDER BY nama ASC";
$hasil_guru = mysqli_query($koneksi, $sql_guru);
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

    .brown-card .card-header h4 {
        color: var(--color-card);
        font-weight: 700;
        margin: 0;
    }

    .brown-card .card-body {
        padding: 24px;
    }

    .brown-card .card-body h4 {
        color: var(--color-heading);
        font-weight: 700;
        margin-bottom: 20px;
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
            <h4 class="mb-0">Form Edit Mata Pelajaran</h4>
        </div>

        <div class="card-body">

            <h4>Mata Pelajaran</h4>

            <form action="aksi_edit_mapel.php" method="POST">

                <input type="hidden" name="id"
                       value="<?= $mapel['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Kode Mata Pelajaran</label>

                    <input type="text" name="kode_mapel"
                           class="form-control"
                           value="<?= htmlspecialchars($mapel['kode_mapel']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mata Pelajaran</label>

                    <input type="text" name="nama_mapel"
                           class="form-control"
                           value="<?= htmlspecialchars($mapel['nama_mapel']) ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Pilih Guru</label>

                    <select name="guru_id" class="form-select" required>

                        <option value="">Pilih Guru...</option>

                        <?php while ($guru = mysqli_fetch_assoc($hasil_guru)) { ?>
                            <option value="<?= $guru['id'] ?>"
                                <?= $mapel['guru_id'] == $guru['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($guru['nama']) ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-simpan">
                    Edit
                </button>

                <a href="daftar_mapel.php"
                   class="btn btn-kembali">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

<?php
require_once 'footer.php';
?>
