<?php
session_start();
require_once 'koneksi.php';

$role = $_SESSION['role'] ?? '';

require_once 'navbar.php';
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
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        background-color: var(--color-card);
    }

    .brown-card .card-header {
        background-color: var(--color-primary);
        color: var(--color-card);
        border-bottom: 1px solid var(--color-border);
        padding: 16px 22px;
    }

    .brown-card .card-header h3 {
        color: var(--color-card);
        margin-bottom: 0;
    }

    .brown-card .card-body {
        padding: 22px;
        background-color: var(--color-card);
    }

    .tabel-brown {
        width: 100%;
        margin-bottom: 0;
        white-space: normal;
        font-size: 15px;
        color: var(--color-text);
        border-color: var(--color-border);
    }

    .tabel-brown thead th {
        background-color: var(--color-beige);
        color: var(--color-heading);
        vertical-align: middle;
        border-color: var(--color-border);
    }

    .tabel-brown th,
    .tabel-brown td {
        padding: 12px;
        vertical-align: middle;
        border-color: var(--color-border);
    }

    .tabel-brown tbody tr:nth-of-type(odd) {
        background-color: var(--color-background);
    }

    .tabel-brown tbody tr:hover {
        background-color: var(--color-beige);
    }

    .btn-edit-brown {
        background-color: var(--color-accent);
        border-color: var(--color-accent);
        color: var(--color-primary);
    }

    .btn-edit-brown:hover {
        background-color: #B18B45;
        border-color: #B18B45;
        color: white;
    }

    .btn-hapus-brown {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }

    .btn-hapus-brown:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    .btn-cari-brown {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    .btn-cari-brown:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    #cari,
    select[name="batas"] {
        border-color: var(--color-border);
        border-radius: 8px;
        background-color: var(--color-card);
        color: var(--color-text);
    }

    #cari:focus,
    select[name="batas"]:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .pagination .page-link {
        color: var(--color-primary);
        border-color: var(--color-border);
        background-color: var(--color-card);
    }

    .pagination .page-link:hover {
        background-color: var(--color-beige);
        color: var(--color-hover);
    }

    .pagination .page-item.active .page-link {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        color: #A99A89;
        background-color: var(--color-background);
        border-color: var(--color-border);
    }

    .table-responsive {
        width: 100%;
    }

    .brown-card p {
        color: var(--color-text);
    }
</style>

<?php
// Pilihan jumlah data per halaman
$batas = isset($_GET['batas']) ? (int)$_GET['batas'] : 10;

if (!in_array($batas, [10, 25, 50, 100])) {
    $batas = 10;
}

// Pencarian guru
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$cari_sql = mysqli_real_escape_string($koneksi, $cari);

$where = "";

if ($cari != '') {
    $where = "WHERE nip LIKE '%$cari_sql%'
              OR nama LIKE '%$cari_sql%'
              OR jenis_kelamin LIKE '%$cari_sql%'";
}

// Menghitung jumlah data guru
$sql_jumlah = "SELECT COUNT(*) AS total FROM guru $where";
$hasil_jumlah = mysqli_query($koneksi, $sql_jumlah);
$data_jumlah = mysqli_fetch_assoc($hasil_jumlah);
$total_data = (int)$data_jumlah['total'];

$total_halaman = max(1, ceil($total_data / $batas));

$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman = max(1, min($halaman, $total_halaman));

$mulai = ($halaman - 1) * $batas;

// Mengambil data guru
$sql = "SELECT * FROM guru
        $where
        ORDER BY id DESC
        LIMIT $mulai, $batas";

$hasil = mysqli_query($koneksi, $sql);
?>

<div class="container mt-4 mb-4" style="max-width: 1100px;">

    <div class="card brown-card">

        <div class="card-header text-center">
            <h3>Daftar Guru</h3>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2 align-items-center">

                    <div class="col-auto">
                        Tampilkan
                    </div>

                    <div class="col-auto">
                        <select name="batas" class="form-select"
                                onchange="this.form.submit()">
                            <option value="10"
                                <?= $batas == 10 ? 'selected' : '' ?>>10</option>
                            <option value="25"
                                <?= $batas == 25 ? 'selected' : '' ?>>25</option>
                            <option value="50"
                                <?= $batas == 50 ? 'selected' : '' ?>>50</option>
                            <option value="100"
                                <?= $batas == 100 ? 'selected' : '' ?>>100</option>
                        </select>
                    </div>

                    <div class="col-auto">
                        data per halaman
                    </div>

                    <div class="col-auto ms-auto">
                        <label for="cari">Cari:</label>
                    </div>

                    <div class="col-auto">
                        <input type="text" id="cari" name="cari"
                               class="form-control"
                               placeholder="Cari guru..."
                               value="<?= htmlspecialchars($cari) ?>">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-cari-brown">
                            Cari
                        </button>
                    </div>

                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped tabel-brown">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>

                            <?php if ($role == 'admin') { ?>
                                <th>Aksi</th>
                            <?php } ?>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    $no = $mulai + 1;

                    if ($hasil && mysqli_num_rows($hasil) > 0) {
                        while ($baris = mysqli_fetch_assoc($hasil)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($baris['nip']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($baris['nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($baris['jenis_kelamin']) ?>
                            </td>

                            <?php if ($role == 'admin') { ?>
                                <td>
                                    <a href="form_edit_guru.php?id=<?= $baris['user_id'] ?>"
                                       class="btn btn-edit-brown btn-sm">
                                        Edit
                                    </a>

                                    <a href="aksi_hapus_guru.php?id=<?= $baris['id'] ?>"
                                       onclick="return confirm('Yakin ingin menghapus guru ini?')"
                                       class="btn btn-hapus-brown btn-sm">
                                        Hapus
                                    </a>
                                </td>
                            <?php } ?>
                        </tr>

                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="<?= $role == 'admin' ? 5 : 4 ?>"
                                class="text-center">
                                Data guru tidak ditemukan.
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>

                </table>
            </div>

            <p>
                Menampilkan
                <?= $total_data > 0 ? $mulai + 1 : 0 ?>
                -
                <?= min($mulai + $batas, $total_data) ?>
                dari <?= $total_data ?> data guru.
            </p>

            <nav>
                <ul class="pagination justify-content-center">

                    <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="?halaman=<?= $halaman - 1 ?>&batas=<?= $batas ?>&cari=<?= urlencode($cari) ?>">
                            Sebelumnya
                        </a>
                    </li>

                    <?php for ($i = 1; $i <= $total_halaman; $i++) { ?>
                        <li class="page-item <?= $halaman == $i ? 'active' : '' ?>">
                            <a class="page-link"
                               href="?halaman=<?= $i ?>&batas=<?= $batas ?>&cari=<?= urlencode($cari) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php } ?>

                    <li class="page-item <?= $halaman >= $total_halaman ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="?halaman=<?= $halaman + 1 ?>&batas=<?= $batas ?>&cari=<?= urlencode($cari) ?>">
                            Selanjutnya
                        </a>
                    </li>

                </ul>
            </nav>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
