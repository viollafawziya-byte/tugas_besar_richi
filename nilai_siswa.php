
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'koneksi.php';

// Memastikan hanya Siswa yang bisa membuka halaman ini
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true ||
    $_SESSION['role'] != 'siswa') {
    header("Location: login.php");
    exit;
}

$id_user = (int)$_SESSION['id'];

// Mengambil identitas siswa
$sql_siswa = "SELECT id, nama, nis, kelas
              FROM siswa
              WHERE user_id = ?
              LIMIT 1";

$stmt_siswa = mysqli_prepare($koneksi, $sql_siswa);
mysqli_stmt_bind_param($stmt_siswa, "i", $id_user);
mysqli_stmt_execute($stmt_siswa);

$result_siswa = mysqli_stmt_get_result($stmt_siswa);
$siswa = mysqli_fetch_assoc($result_siswa);

// Menyiapkan daftar nilai
$daftar_nilai = [];
$rata_rata = 0;

if ($siswa) {

    $sql_nilai = "SELECT
                      nilai_rapor.*,
                      mapel.nama_mapel
                  FROM nilai_rapor
                  JOIN mapel ON nilai_rapor.mapel_id = mapel.id
                  WHERE nilai_rapor.siswa_id = ?
                  ORDER BY mapel.nama_mapel ASC";

    $stmt_nilai = mysqli_prepare($koneksi, $sql_nilai);
    mysqli_stmt_bind_param($stmt_nilai, "i", $siswa['id']);
    mysqli_stmt_execute($stmt_nilai);

    $result_nilai = mysqli_stmt_get_result($stmt_nilai);

    $total_nilai = 0;

    while ($data = mysqli_fetch_assoc($result_nilai)) {

        $data['nilai_akhir'] = (
            $data['nilai_pengetahuan'] +
            $data['nilai_keterampilan']
        ) / 2;

        $total_nilai += $data['nilai_akhir'];

        $daftar_nilai[] = $data;
    }

    if (count($daftar_nilai) > 0) {
        $rata_rata = $total_nilai / count($daftar_nilai);
    }
}

require_once 'navbar.php';
?>

<!-- DataTables CSS -->
<link rel="stylesheet"
href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">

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

    /* Judul dan Identitas */
    .judul-nilai {
        text-align: center;
        margin-top: 25px;
        margin-bottom: 10px;
        color: var(--color-heading);
    }

    .judul-nilai h1 {
        font-weight: bold;
    }

    .identitas-siswa {
        text-align: center;
        margin-bottom: 25px;
        color: var(--color-text);
    }

    .identitas-siswa h4 {
        margin-bottom: 8px;
        color: var(--color-primary);
        font-weight: bold;
    }

    .identitas-siswa p {
        margin-bottom: 5px;
    }

    /* Card Rata-rata */
    .card-rata-rata {
        max-width: 390px;
        margin: 0 auto 22px;
        text-align: center;
        border: 1px solid var(--color-border);
        border-radius: 12px;
        background-color: var(--color-card);
        color: var(--color-heading);
    }

    .card-rata-rata h5 {
        font-weight: 600;
        color: var(--color-secondary);
    }

    .angka-rata-rata {
        font-size: 52px;
        font-weight: 500;
        margin: 0;
        color: var(--color-accent);
    }

    /* Card Daftar Nilai */
    .card-daftar {
        max-width: 1210px;
        margin: 0 auto 30px;
        border: 1px solid var(--color-border);
        border-radius: 12px;
        background-color: var(--color-card);
    }

    .card-daftar .card-body {
        padding: 15px;
    }

    .card-daftar h4 {
        color: var(--color-primary);
        font-weight: bold;
    }

    /* Tabel */
    .table {
        border-color: var(--color-border);
        color: var(--color-text);
    }

    .table thead th {
        background-color: var(--color-primary);
        color: var(--color-card);
        white-space: nowrap;
        vertical-align: middle;
        border-color: var(--color-border);
    }

    .table tbody td {
        vertical-align: middle;
        background-color: var(--color-card);
        color: var(--color-text);
        border-color: var(--color-border);
    }

    .table-striped tbody tr:nth-of-type(odd) td {
        background-color: var(--color-background);
    }

    .table tbody tr:hover td {
        background-color: var(--color-beige);
    }

    /* Input dan Search DataTables */
    .form-control,
    .form-select {
        border-color: var(--color-border);
        background-color: var(--color-card);
        color: var(--color-heading);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    /* Pagination */
    .page-link {
        color: var(--color-secondary);
        background-color: var(--color-card);
        border-color: var(--color-border);
    }

    .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .active > .page-link,
    .page-link.active {
        background-color: var(--color-primary);
        border-color: var(--color-primary);
        color: white;
    }

    .page-link:hover {
        color: white;
        background-color: var(--color-hover);
        border-color: var(--color-hover);
    }

    /* Informasi DataTables */
    .dataTables_info,
    .dt-info,
    .dt-length,
    .dt-search,
    .dt-paging {
        color: var(--color-text) !important;
    }

    /* Alert */
    .alert-warning {
        background-color: var(--color-beige);
        border-color: var(--color-border);
        color: var(--color-primary);
    }

    /* Responsive */
    @media (max-width: 576px) {
        .angka-rata-rata {
            font-size: 40px;
        }

        .judul-nilai h1 {
            font-size: 27px;
        }

        .identitas-siswa h4 {
            font-size: 20px;
        }
    }
</style>

<div class="container-fluid">

    <?php if ($siswa) : ?>

        <!-- Judul dan Identitas Siswa -->
        <div class="judul-nilai">
            <h1>Nilai Siswa</h1>
        </div>

        <div class="identitas-siswa">

            <h4>
                <?= htmlspecialchars($siswa['nama']) ?>
            </h4>

            <p>
                NIS:
                <strong>
                    <?= htmlspecialchars($siswa['nis']) ?>
                </strong>
            </p>

            <p>
                Kelas:
                <strong>
                    <?= htmlspecialchars($siswa['kelas']) ?>
                </strong>
            </p>

        </div>

        <!-- Kotak Rata-rata Nilai -->
        <div class="card card-rata-rata shadow-sm">

            <div class="card-body">

                <h5>Rata-rata Nilai</h5>

                <p class="angka-rata-rata">
                    <?= number_format($rata_rata, 2) ?>
                </p>

            </div>

        </div>

        <!-- Daftar Nilai -->
        <div class="card card-daftar shadow-sm">

            <div class="card-body">

                <h4 class="mb-3">Daftar Nilai</h4>

                <div class="table-responsive">

                    <table id="tabelNilai"
                           class="table table-bordered table-striped"
                           style="width:100%">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mata Pelajaran</th>
                                <th>KKM</th>
                                <th>Pengetahuan</th>
                                <th>Keterampilan</th>
                                <th>Rata-rata</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $no = 1; ?>

                            <?php foreach ($daftar_nilai as $data) : ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?= htmlspecialchars($data['nama_mapel']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['nilai_kkm']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['nilai_pengetahuan']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['nilai_keterampilan']) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= number_format($data['nilai_akhir'], 2) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data['keterangan'] ?? '') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    <?php else : ?>

        <div class="alert alert-warning mt-4">
            Data siswa tidak ditemukan.
        </div>

    <?php endif; ?>

</div>

<!-- jQuery dan DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {

    $('#tabelNilai').DataTable({

        pageLength: 10,

        lengthMenu: [10, 25, 50, 100],

        language: {
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            search: "Cari:",
            zeroRecords: "Data nilai tidak ditemukan",
            info: "Menampilkan halaman _PAGE_ dari _PAGES_",
            infoEmpty: "Belum ada data nilai",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }

    });

});
</script>

<?php require_once 'footer.php'; ?>
