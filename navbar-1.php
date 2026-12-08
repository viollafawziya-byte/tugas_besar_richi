<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$username = $_SESSION['username'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? 'User';
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        /* Navbar */
        .navbar {
            background-color: var(--color-beige);
            border-bottom: 1px solid var(--color-border);
        }

        .navbar-brand {
            color: var(--color-primary) !important;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: var(--color-hover) !important;
        }

        /* Menu Navigasi */
        .navbar .nav-link {
            color: var(--color-text);
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link:focus,
        .navbar .nav-link.show {
            color: var(--color-primary);
        }

        /* Dropdown */
        .dropdown-menu {
            background-color: var(--color-card);
            border: 1px solid var(--color-border);
            border-radius: 10px;
            padding: 8px;
            box-shadow: 0 4px 12px rgba(59, 36, 24, 0.12);
        }

        .dropdown-item {
            color: var(--color-text);
            border-radius: 6px;
            padding: 9px 12px;
            transition: 0.2s;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: var(--color-beige);
            color: var(--color-primary);
        }

        .dropdown-divider {
            border-color: var(--color-border);
        }

        /* Profil */
        .profile-link {
            color: var(--color-primary) !important;
            font-weight: 600;
        }

        /* Logout */
        .dropdown-item.text-danger {
            color: #A33B32 !important;
        }

        .dropdown-item.text-danger:hover {
            background-color: #F5E1D9;
        }

        /* Hamburger */
        .navbar-toggler {
            border-color: var(--color-secondary);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.2rem rgba(121, 85, 72, 0.2);
        }

        .navbar-toggler-icon {
            filter: sepia(1) saturate(2) hue-rotate(340deg);
        }

        /* Responsive */
        @media (max-width: 991px) {
            .navbar-nav {
                padding-top: 5px;
            }

            .dropdown-menu {
                box-shadow: none;
                margin-bottom: 8px;
            }
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg shadow-sm">

        <div class="container-fluid px-4">

            <!-- Logo Perpustakaan -->
            <a class="navbar-brand"
                href="daftar_buku.php">
                📚 Perpustakaan
            </a>

            <!-- Tombol Hamburger -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuNavbar"
                aria-controls="menuNavbar"
                aria-expanded="false"
                aria-label="Buka atau tutup menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse" id="menuNavbar">

                <ul class="navbar-nav me-auto">

                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">
                            Home
                        </a>
                    </li>

                    <!-- Dropdown User -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            User
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="daftar_user.php">
                                    Daftar User
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="daftar_user2.php">
                                    Daftar User 2
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item" href="form.php">
                                    Tambah User 1
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="form2.php">
                                    Tambah User 2
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="form4.php">
                                    Tambah User 3
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Dropdown Siswa -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Siswa
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="form2.php">
                                    Tambah Siswa
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="daftar_siswa.php">
                                    Daftar Siswa
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Dropdown Guru -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Guru
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="form4.php">
                                    Tambah Guru
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="daftar_guru.php">
                                    Daftar Guru
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Dropdown Mapel -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Mapel
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="tambah_mapel.php">
                                    Tambah Mapel
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="daftar_mapel.php">
                                    Daftar Mapel
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Dropdown Mengajar -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Mengajar
                        </a>

                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="tambah_mengajar.php">
                                    Tambah Mengajar
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="daftar_mengajar.php">
                                    Daftar Mengajar
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>

                <!-- Menu Profil di Sebelah Kanan -->
                <ul class="navbar-nav">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle profile-link"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <?= htmlspecialchars($username) ?>
                            (<?= htmlspecialchars($role) ?>)

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="lihat_profile.php">
                                    Profile
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="pengaturan.php">
                                    Pengaturan
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger"
                                    href="logout.php"
                                    onclick="return confirm('Apakah Anda yakin ingin logout?')">
                                    Logout
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>

            </div>

        </div>
    </nav>

    <!-- Bootstrap JavaScript (cukup satu kali)
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> -->