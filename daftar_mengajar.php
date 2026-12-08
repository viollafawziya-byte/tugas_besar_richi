
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';
include 'navbar.php';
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

    /* Card */
    .brown-card {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(59, 36, 24, 0.08);
    }

    .brown-card .card-header {
        background-color: var(--color-primary);
        color: var(--color-background);
        border-bottom: 3px solid var(--color-accent);
        padding: 18px 22px;
    }

    .brown-card .card-header h3 {
        color: var(--color-background);
        margin: 0;
        font-weight: 600;
    }

    .brown-card .card-body {
        padding: 22px;
    }

    /* Tabel */
    .tabel-brown {
        width: 100%;
        margin-bottom: 0;
        white-space: normal;
        font-size: 15px;
        color: var(--color-text);
        border-color: var(--color-border);
    }

    .tabel-brown th,
    .tabel-brown td {
        padding: 12px;
        vertical-align: middle;
        border-color: var(--color-border);
    }

    .tabel-brown thead th {
        background-color: var(--color-beige);
        color: var(--color-primary);
        vertical-align: middle;
        font-weight: 600;
    }

    .tabel-brown tbody tr {
        background-color: var(--color-card);
    }

    .tabel-brown tbody tr:nth-child(even) {
        background-color: var(--color-background);
    }

    .tabel-brown tbody tr:hover {
        background-color: var(--color-beige);
    }

    /* Tombol Edit */
    .btn-edit-brown {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
        color: white;
    }

    .btn-edit-brown:hover {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    /* Tombol Hapus */
    .btn-hapus-brown {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    .btn-hapus-brown:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    /* Tombol Cari */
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

    /* Tombol Tambah */
    .btn-tambah-brown {
        background-color: var(--color-accent);
        border-color: var(--color-accent);
        color: var(--color-primary);
        font-weight: 600;
    }

    .btn-tambah-brown:hover {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    /* Input */
    #cari,
    select[name="batas"] {
        border: 1px solid var(--color-border);
        border-radius: 8px;
        background-color: var(--color-card);
        color: var(--color-text);
    }

    #cari:focus,
    select[name="batas"]:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Pagination */
    .pagination .page-link {
        color: var(--color-primary);
        border-color: var(--color-border);
        background-color: var(--color-card);
    }

    .pagination .page-link:hover {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border-color: var(--color-accent);
    }

    .pagination .page-item.active .page-link {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        color: #B5A493;
        background-color: var(--color-background);
    }

    /* Toast */
    .toast-container {
        z-index: 1100;
    }

    .toast-earth {
        background-color: var(--color-primary);
        color: white;
        border: 1px solid var(--color-accent);
        border-radius: 10px;
    }

    .toast-earth .toast-body {
        color: white;
    }

    .table-responsive {
        width: 100%;
    }

    /* Responsive */
    @media (max-width: 576px) {
        .brown-card .card-body {
            padding: 15px;
        }

        .tabel-brown {
            font-size: 14px;
        }

        .tabel-brown th,
        .tabel-brown td {
            padding: 10px;
        }
    }
</style>

<?php
// Pilihan jumlah data per halaman
$batas = isset($_GET['batas']) ? (int)$_GET['batas'] : 10;

if (!in_array($batas, [10, 25, 50, 100])) {
    $batas = 10;
}

// Pencarian mengajar
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$cari_sql = mysqli_real_escape_string($koneksi, $cari);

$where = "";

if ($cari != '') {
    $where = "WHERE s.kelas LIKE '%$cari_sql%'
              OR guru.nama LIKE '%$cari_sql%'
              OR mapel.nama_mapel LIKE '%$cari_sql%'
              OR mapel.kode_mapel LIKE '%$cari_sql%'";
}

// Hubungan tabel
$from = "FROM mengajar
         JOIN siswa s ON mengajar.siswa_id = s.id
         JOIN mapel ON mengajar.mapel_id = mapel.id
         JOIN guru ON mapel.guru_id = guru.id";

// Menghitung jumlah kelompok data mengajar
$sql_jumlah = "SELECT COUNT(*) AS total
               FROM (
                   SELECT s.kelas, mengajar.mapel_id
                   $from
                   $where
                   GROUP BY s.kelas, mengajar.mapel_id
               ) AS data_mengajar";

$hasil_jumlah = mysqli_query($koneksi, $sql_jumlah);

if (!$hasil_jumlah) {
    die("Query jumlah gagal: " . mysqli_error($koneksi));
}

$data_jumlah = mysqli_fetch_assoc($hasil_jumlah);
$total_data = (int)$data_jumlah['total'];

$total_halaman = max(1, ceil($total_data / $batas));

$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman = max(1, min($halaman, $total_halaman));

$mulai = ($halaman - 1) * $batas;

// Mengambil data mengajar
$sql = "SELECT
            MIN(mengajar.id) AS id,
            s.kelas,
            mengajar.mapel_id,
            guru.nama AS nama_guru,
            mapel.nama_mapel,
            mapel.kode_mapel
        $from
        $where
        GROUP BY s.kelas, mengajar.mapel_id,
                 guru.nama, mapel.nama_mapel, mapel.kode_mapel
        ORDER BY s.kelas ASC
        LIMIT $mulai, $batas";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Query data gagal: " . mysqli_error($koneksi));
}
?>

<div class="container mt-4 mb-4" style="max-width: 1100px;">

    <div class="card brown-card">

        <div class="card-header">
            <h3>Daftar Mengajar</h3>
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
                            <option value="10" <?= $batas == 10 ? 'selected' : '' ?>>10</option>
                            <option value="25" <?= $batas == 25 ? 'selected' : '' ?>>25</option>
                            <option value="50" <?= $batas == 50 ? 'selected' : '' ?>>50</option>
                            <option value="100" <?= $batas == 100 ? 'selected' : '' ?>>100</option>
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
                               placeholder="Cari mengajar..."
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
                            <th>Nama Guru</th>
                            <th>Kelas</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Kode Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = $mulai + 1;

                    if (mysqli_num_rows($hasil) > 0) {
                        while ($baris = mysqli_fetch_assoc($hasil)) {
                    ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($baris['nama_guru']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($baris['kelas']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($baris['nama_mapel']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($baris['kode_mapel']) ?>
                            </td>

                            <td>
                                <a href="form_edit_mengajar.php?kelas=<?= urlencode($baris['kelas']) ?>&mapel_id=<?= $baris['mapel_id'] ?>"
                                   class="btn btn-edit-brown btn-sm">
                                    Edit
                                </a>

                                <a href="aksi_hapus_mengajar.php?kelas=<?= urlencode($baris['kelas']) ?>&mapel_id=<?= $baris['mapel_id'] ?>"
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus data mengajar ini?')"
                                   class="btn btn-hapus-brown btn-sm">
                                    Hapus
                                </a>
                            </td>
                        </tr>

                    <?php
                        }
                    } else {
                    ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                Tidak ada data mengajar.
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
                dari <?= $total_data ?> data mengajar.
            </p>

            <nav>
                <ul class="pagination justify-content-center">

                    <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="?halaman=<?= max(1, $halaman - 1) ?>&batas=<?= $batas ?>&cari=<?= urlencode($cari) ?>">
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
                           href="?halaman=<?= min($total_halaman, $halaman + 1) ?>&batas=<?= $batas ?>&cari=<?= urlencode($cari) ?>">
                            Selanjutnya
                        </a>
                    </li>

                </ul>
            </nav>

        </div>
    </div>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] === 'berhasil') { ?>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toastBerhasil"
         class="toast toast-earth align-items-center border-0"
         role="alert">

        <div class="d-flex">
            <div class="toast-body">
                Data mengajar berhasil ditambahkan!
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
            </button>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var toast = document.getElementById('toastBerhasil');

    if (toast) {
        var pemberitahuan = new bootstrap.Toast(toast, {
            delay: 3000
        });

        pemberitahuan.show();
    }

    window.history.replaceState({}, document.title, 'daftar_mengajar.php');
});
</script>

<?php } ?>

<?php
require_once 'footer.php';
?>
