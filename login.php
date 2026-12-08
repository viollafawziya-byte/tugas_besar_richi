
<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIPN</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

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
        margin: 0;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: var(--color-background);
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        background-color: var(--color-card);
        padding: 35px 30px;
        border: 1px solid var(--color-border);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(59, 36, 24, 0.12);
    }

    .login-title {
        color: var(--color-primary);
        font-weight: bold;
        margin-bottom: 8px;
    }

    .login-subtitle {
        color: var(--color-text);
        font-size: 14px;
        margin-bottom: 25px;
    }

    .form-label {
        color: var(--color-heading);
        font-weight: 600;
    }

    .form-control {
        background-color: var(--color-card);
        color: var(--color-heading);
        border: 1px solid var(--color-border);
        border-radius: 10px;
        padding: 11px 12px;
    }

    .form-control::placeholder {
        color: var(--color-text);
        opacity: 0.65;
    }

    .form-control:focus {
        background-color: var(--color-card);
        color: var(--color-heading);
        border-color: var(--color-accent);
        box-shadow: 0 0 0 3px rgba(198, 161, 91, 0.2);
    }

    .btn-login {
        background-color: var(--color-primary);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-login:hover {
        background-color: var(--color-hover);
        color: white;
    }

    .register-text {
        color: var(--color-text);
        font-size: 14px;
    }

    .register-link {
        color: var(--color-secondary);
        font-weight: bold;
        text-decoration: none;
    }

    .register-link:hover {
        color: var(--color-accent);
        text-decoration: underline;
    }

    .alert {
        border-radius: 10px;
    }

    .alert-danger {
        background-color: #F5EBDD;
        border-color: var(--color-border);
        color: var(--color-primary);
    }

    @media (max-width: 576px) {
        .login-card {
            padding: 30px 22px;
        }
    }
</style>

</head>

<body>

<div class="login-card">

    <h3 class="text-center login-title">Login SIPN</h3>

    <p class="text-center login-subtitle">
        Silakan masuk ke akun kamu
    </p>

    <?php if ($error == 'gagal') { ?>
        <div class="alert alert-danger">
            Username atau password salah!
        </div>
    <?php } ?>

    <form action="aksi_login.php" method="POST">

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                required
            >
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" name="login" class="btn btn-login w-100">
            Login
        </button>

        <p class="text-center mt-4 mb-0 register-text">
            Belum punya akun?
            <a href="register.php" class="register-link">Register</a>
        </p>

    </form>

</div>

</body>
</html>
