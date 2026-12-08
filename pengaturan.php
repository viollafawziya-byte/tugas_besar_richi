
<?php
session_start();
require_once 'koneksi.php';

if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['id'];

$sql = "SELECT * FROM users WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($query);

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

    .pengaturan-card {
        max-width: 750px;
        width: 100%;
        margin: auto;
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 10px;
        overflow: hidden;
    }

    .pengaturan-header {
        background-color: var(--color-primary);
        color: var(--color-card);
        padding: 15px;
        border-bottom: 1px solid var(--color-border);
        font-weight: bold;
    }

    .pengaturan-body {
        padding: 20px;
    }

    .container h4 {
        color: var(--color-heading);
    }

    .container p {
        color: var(--color-text) !important;
    }

    .form-label {
        font-weight: 600;
        color: var(--color-heading);
    }

    .form-control {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        color: var(--color-heading);
    }

    .form-control:focus {
        background-color: var(--color-card);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    .form-control::placeholder {
        color: var(--color-text);
        opacity: 0.7;
    }

    .btn-primary-custom {
        background-color: var(--color-primary);
        color: white;
        border: 1px solid var(--color-primary);
    }

    .btn-primary-custom:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: white;
    }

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
</style>

<div class="container mt-4 mb-5">

    <h4 class="fw-bold">Pengaturan</h4>
    <p>Ubah informasi akun kamu</p>

    <div class="pengaturan-card mt-4">

        <div class="pengaturan-header">
            Edit Data User
        </div>

        <div class="pengaturan-body">

            <form action="aksi_pengaturan.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                           name="username"
                           class="form-control"
                           value="<?= htmlspecialchars($data['username']) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <div class="text-end mt-4">

                    <a href="lihat_profile.php" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary-custom">
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once 'footer.php'; ?>
