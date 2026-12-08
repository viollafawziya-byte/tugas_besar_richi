
<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengambil ID user dari session
$id = $_SESSION['id'] ?? 0;

if (!$id) {
    die("ID user tidak ditemukan. Silakan login kembali.");
}

// Mengambil data akun dan profil
$sql = "SELECT users.*,
        COALESCE(siswa.nama, guru.nama) AS nama,
        siswa.nis,
        siswa.kelas,
        guru.nip
        FROM users
        LEFT JOIN siswa ON users.id = siswa.user_id
        LEFT JOIN guru ON users.id = guru.user_id
        WHERE users.id = ?";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$query = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($query);

// Mengecek apakah data ditemukan
if (!$data) {
    die("Data user tidak ditemukan. Periksa ID akun pada session.");
}

// Mengambil nama
$nama = $data['nama'] ?? '';

if ($data['role'] == 'admin') {
    $nama = 'Admin';
} elseif ($nama == '') {
    $nama = $data['username'];
}

// Mengambil inisial
$inisial = strtoupper(substr($nama, 0, 1));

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

    /* Profile Card */
    .profile-card {
        border: 1px solid var(--color-border);
        border-radius: 10px;
        overflow: hidden;
        background-color: var(--color-card);
        width: 100%;
        max-width: 750px;
        margin: auto;
    }

    /* Profile Header */
    .profile-header {
        padding: 25px;
        text-align: center;
        background-color: var(--color-card);
        border-bottom: 1px solid var(--color-border);
    }

    /* Avatar */
    .avatar {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        background-color: var(--color-beige);
        color: var(--color-primary);
        border: 2px solid var(--color-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        font-weight: bold;
        margin: auto;
    }

    /* Nama Profile */
    .profile-name {
        color: var(--color-primary);
        margin-top: 12px;
        font-weight: bold;
    }

    /* Role Badge */
    .role-badge {
        background-color: var(--color-secondary);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
    }

    /* Profile Section */
    .profile-section {
        padding: 20px;
        border-bottom: 1px solid var(--color-border);
    }

    .profile-section h5 {
        color: var(--color-primary);
        font-weight: bold;
        margin-bottom: 25px;
    }

    /* Informasi Profile */
    .info-label {
        color: var(--color-text);
        margin-bottom: 3px;
        font-size: 14px;
    }

    .info-value {
        color: var(--color-heading);
        font-weight: 600;
        margin-bottom: 18px;
    }

    /* Tombol Edit */
    .btn-primary-custom {
        background-color: var(--color-primary);
        color: white;
        border: 1px solid var(--color-primary);
        transition: 0.3s;
    }

    .btn-primary-custom:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

    /* Tombol Kembali */
    .btn-secondary {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border: 1px solid var(--color-border);
    }

    .btn-secondary:hover {
        background-color: var(--color-accent);
        border-color: var(--color-accent);
        color: white;
    }

    /* Judul Halaman */
    .container h4 {
        color: var(--color-heading);
    }

    .container p {
        color: var(--color-text);
    }

    /* Responsive */
    @media (max-width: 576px) {
        .profile-header {
            padding: 20px;
        }

        .profile-section {
            padding: 15px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            font-size: 30px;
        }
    }
</style>

<div class="container mt-4 mb-5" style="max-width: 850px;">

    <h4 class="fw-bold">Profile</h4>
    <p>Informasi akun yang sedang login</p>

    <div class="profile-card mt-4">

        <div class="profile-header">

            <div class="avatar">
                <?= htmlspecialchars($inisial) ?>
            </div>

            <h5 class="profile-name">
                <?= htmlspecialchars($nama) ?>
            </h5>

            <span class="badge role-badge">
                <?= htmlspecialchars(strtoupper($data['role'])) ?>
            </span>

        </div>

        <!-- Informasi Akun -->
        <div class="profile-section">

            <h5>Informasi Akun</h5>

            <div class="info-label">Username</div>
            <div class="info-value">
                <?= htmlspecialchars($data['username']) ?>
            </div>

            <div class="info-label">Role</div>
            <div class="info-value">
                <span class="badge role-badge">
                    <?= htmlspecialchars(ucfirst($data['role'])) ?>
                </span>
            </div>

        </div>

        <!-- Data Profile -->
        <div class="profile-section">

            <h5>Data <?= htmlspecialchars(ucfirst($data['role'])) ?></h5>

            <div class="info-label">Nama</div>
            <div class="info-value">
                <?= htmlspecialchars($nama) ?>
            </div>

            <?php if ($data['role'] == 'siswa') { ?>

                <div class="info-label">NIS</div>
                <div class="info-value">
                    <?= htmlspecialchars($data['nis'] ?? '-') ?>
                </div>

                <div class="info-label">Kelas</div>
                <div class="info-value">
                    <?= htmlspecialchars($data['kelas'] ?? '-') ?>
                </div>

            <?php } ?>

            <?php if ($data['role'] == 'guru') { ?>

                <div class="info-label">NIP</div>
                <div class="info-value">
                    <?= htmlspecialchars($data['nip'] ?? '-') ?>
                </div>

            <?php } ?>

        </div>

        <!-- Tombol Aksi -->
        <div class="p-3 text-end">

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

            <a href="pengaturan.php" class="btn btn-primary-custom">
                Edit Profile
            </a>

        </div>

    </div>

</div>

<?php
require_once 'footer.php';
?>
