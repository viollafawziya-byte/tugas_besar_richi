
<?php
session_start();
include_once "navbar.php";

$username = $_SESSION['username'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? 'Tidak diketahui';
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

    .dashboard-container {
        padding: 35px;
    }

    .welcome-card {
        background-color: var(--color-card);
        border: 1px solid var(--color-border);
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 5px 20px rgba(59, 36, 24, 0.08);
        position: relative;
        overflow: hidden;
    }

    .welcome-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 7px;
        height: 100%;
        background-color: var(--color-accent);
    }

    .welcome-title {
        color: var(--color-primary);
        font-weight: bold;
        margin-bottom: 15px;
    }

    .welcome-description {
        color: var(--color-text);
        font-size: 16px;
        margin-bottom: 20px;
    }

    .role-badge {
        display: inline-block;
        background-color: var(--color-beige);
        color: var(--color-primary);
        border: 1px solid var(--color-border);
        padding: 8px 18px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .welcome-divider {
        width: 65px;
        height: 4px;
        background-color: var(--color-accent);
        border-radius: 5px;
        margin-bottom: 20px;
    }

    @media (max-width: 576px) {
        .dashboard-container {
            padding: 20px;
        }

        .welcome-card {
            padding: 30px 25px;
        }

        .welcome-title {
            font-size: 24px;
        }

        .welcome-description {
            font-size: 14px;
        }
    }
</style>

<div class="container-fluid dashboard-container">

    <div class="welcome-card">

        <div class="welcome-divider"></div>

        <h2 class="welcome-title">
            Halooo, <?= htmlspecialchars($username); ?>!
        </h2>

        <p class="welcome-description">
            Selamat datang di Sistem Informasi Pengolahan Nilai (SIPN).
            Semoga aktivitas Anda hari ini berjalan dengan lancar.
        </p>

        <h5 style="color: var(--color-heading);">
            Anda login sebagai:
        </h5>

        <span class="role-badge">
            <?= htmlspecialchars($role); ?>
        </span>

    </div>

</div>

<?php
include_once "footer.php";
?>
