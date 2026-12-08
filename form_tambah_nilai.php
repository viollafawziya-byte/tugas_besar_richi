
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true ||
    $_SESSION['role'] != 'guru') {
    header("Location: login.php");
    exit;
}

$siswa_id = isset($_GET['siswa_id']) ? (int)$_GET['siswa_id'] : 0;
$mapel_id = isset($_GET['mapel_id']) ? (int)$_GET['mapel_id'] : 0;
$kelas = $_GET['kelas'] ?? '';

$kelas_sql = mysqli_real_escape_string($koneksi, $kelas);
$id_user = (int)$_SESSION['id'];


// Memeriksa apakah guru mengajar mata pelajaran di kelas tersebut
$cek = mysqli_query($koneksi, "
    SELECT mapel.nama_mapel
    FROM mengajar
    JOIN siswa AS siswa_diajar
        ON mengajar.siswa_id = siswa_diajar.id
    JOIN mapel ON mengajar.mapel_id = mapel.id
    JOIN guru ON mapel.guru_id = guru.id
    WHERE siswa_diajar.kelas = '$kelas_sql'
    AND mapel.id = $mapel_id
    AND guru.user_id = $id_user
    LIMIT 1
");

if (!$cek || mysqli_num_rows($cek) == 0) {
    die("Guru tidak mengajar mata pelajaran ini di kelas tersebut.");
}

// Mengambil nama mata pelajaran
$data_mapel = mysqli_fetch_assoc($cek);
$nama_mapel = $data_mapel['nama_mapel'];


// Mengambil data siswa yang akan diberi nilai
$sql = "SELECT nama, kelas
        FROM siswa
        WHERE id = $siswa_id
        AND kelas = '$kelas_sql'";

$query = mysqli_query($koneksi, $sql);

if (!$query || mysqli_num_rows($query) == 0) {
    die("Data siswa tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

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
        padding: 18px 22px;
    }

    .brown-card .card-header h4 {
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

    .form-control {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 10px 12px;
    }

    .form-control[readonly] {
        background-color: var(--color-beige);
        color: var(--color-text);
        cursor: default;
    }

    .form-control:focus {
        background-color: var(--color-card);
        color: var(--color-heading);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .btn-brown {
        background-color: var(--color-primary);
        color: #FFFCF6;
        border: 1px solid var(--color-primary);
        border-radius: 8px;
        padding: 9px 20px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-brown:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: #FFFCF6;
    }

    .btn-back {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 9px 20px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-back:hover {
        background-color: var(--color-secondary);
        color: #FFFCF6;
        border-color: var(--color-secondary);
    }

    .form-control::placeholder {
        color: #9A8878;
    }

    @media (max-width: 576px) {
        .brown-card .card-body {
            padding: 18px;
        }

        .brown-card .card-header {
            padding: 16px 18px;
        }
    }
</style>

<div class="container mt-4 mb-5" style="max-width: 750px;">

    <div class="card brown-card">

        <div class="card-header">
            <h4>Form Tambah Nilai Siswa</h4>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Nama Siswa</label>
                <input type="text" class="form-control"
                       value="<?= htmlspecialchars($data['nama']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" class="form-control"
                       value="<?= htmlspecialchars($data['kelas']) ?>"
                       readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Mata Pelajaran</label>
                <input type="text" class="form-control"
                       value="<?= htmlspecialchars($nama_mapel) ?>"
                       readonly>
            </div>

            <form action="aksi_tambah_nilai.php" method="POST">

                <input type="hidden" name="siswa_id"
                       value="<?= $siswa_id ?>">

                <input type="hidden" name="mapel_id"
                       value="<?= $mapel_id ?>">

                <input type="hidden" name="kelas"
                       value="<?= htmlspecialchars($kelas) ?>">

                <div class="mb-3">
                    <label class="form-label">KKM</label>
                    <input type="number" name="nilai_kkm"
                           class="form-control"
                           min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Pengetahuan</label>
                    <input type="number" name="nilai_pengetahuan"
                           class="form-control"
                           min="0" max="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai Keterampilan</label>
                    <input type="number" name="nilai_keterampilan"
                           class="form-control"
                           min="0" max="100" required>
                </div>

                <div class="text-end mt-4">

                    <a href="detail_nilai.php?kelas=<?= urlencode($kelas) ?>&mapel_id=<?= $mapel_id ?>"
                       class="btn btn-back">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-brown">
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
