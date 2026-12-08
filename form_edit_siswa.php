
<?php
require_once 'koneksi.php';
require_once 'navbar.php';

$id = (int) $_GET['id'];

$sql = "SELECT users.id AS id_user, users.username,
        siswa.id AS id_siswa, siswa.nis, siswa.nama,
        siswa.kelas, siswa.jenis_kelamin, siswa.user_id
        FROM users
        JOIN siswa ON users.id = siswa.user_id
        WHERE siswa.user_id = $id";

$hasil = mysqli_query($koneksi, $sql);
$siswa = mysqli_fetch_assoc($hasil);

if (!$siswa) {
    echo "<div class='container mt-4'>";
    echo "<div class='alert alert-warning'>Data siswa tidak ditemukan.</div>";
    echo "<a href='daftar_siswa.php' class='btn btn-secondary'>Kembali</a>";
    echo "</div>";
    require_once 'footer.php';
    exit;
}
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
        box-shadow: 0 3px 10px rgba(59, 36, 24, 0.10);
    }

    .brown-card .card-header {
        background-color: var(--color-primary);
        color: var(--color-card);
        border-bottom: 3px solid var(--color-accent);
        padding: 12px 18px;
    }

    .brown-card .card-header h3 {
        margin: 0;
        font-weight: bold;
        color: var(--color-card);
    }

    .brown-card .card-body {
        padding: 22px;
    }

    .form-label {
        color: var(--color-heading);
        font-weight: 600;
    }

    .form-control {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 9px 12px;
    }

    .form-control:focus {
        background-color: var(--color-card);
        color: var(--color-heading);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .form-control::placeholder {
        color: #9A8878;
    }

    .form-check-label {
        color: var(--color-text);
    }

    input[type="radio"] {
        accent-color: var(--color-secondary);
    }

    .btn-simpan {
        background-color: var(--color-primary);
        color: var(--color-card);
        border: 1px solid var(--color-primary);
        border-radius: 8px;
        padding: 8px 18px;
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
        color: var(--color-primary);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 8px 18px;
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
            padding: 16px;
        }

        .brown-card .card-header h3 {
            font-size: 20px;
        }
    }
</style>

<div class="container mt-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card brown-card">
                <div class="card-header">
                    <h3>Form Edit Siswa</h3>
                </div>

                <div class="card-body">
                    <form action="aksi_edit_siswa.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" class="form-control"
                                name="nis"
                                value="<?= htmlspecialchars($siswa['nis']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control"
                                name="nama_lengkap"
                                value="<?= htmlspecialchars($siswa['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <input type="text" class="form-control"
                                name="kelas"
                                value="<?= htmlspecialchars($siswa['kelas']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label><br>

                            <input type="radio" name="jenis_kelamin" value="L"
                                <?= $siswa['jenis_kelamin'] == 'L' ? 'checked' : '' ?>>
                            Laki-laki

                            <input type="radio" name="jenis_kelamin" value="P"
                                <?= $siswa['jenis_kelamin'] == 'P' ? 'checked' : '' ?>>
                            Perempuan
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control"
                                name="username"
                                value="<?= htmlspecialchars($siswa['username']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control"
                                name="password"
                                placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <input type="hidden" name="id"
                            value="<?= $siswa['id_siswa'] ?>">

                        <input type="hidden" name="user_id"
                            value="<?= $siswa['user_id'] ?>">

                        <button type="submit" class="btn btn-simpan">
                            Edit
                        </button>

                        <a href="daftar_siswa.php" class="btn btn-kembali">
                            Kembali
                        </a>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
