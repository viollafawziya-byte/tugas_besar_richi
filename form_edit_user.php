
<?php

require_once 'koneksi.php';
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

    .brown-card h3 {
        color: var(--color-heading);
        font-weight: 700;
        margin-bottom: 18px;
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

    .form-check-input {
        border-color: var(--color-border);
    }

    .form-check-input:checked {
        background-color: var(--color-secondary);
        border-color: var(--color-secondary);
    }

    .form-check-input:focus {
        border-color: var(--color-accent);
        box-shadow: 0 0 0 0.2rem rgba(198, 161, 91, 0.2);
    }

    input[type="radio"] {
        accent-color: var(--color-secondary);
    }

    hr {
        border-color: var(--color-border);
        opacity: 1;
        margin: 22px 0;
    }

    .btn-simpan {
        background-color: var(--color-primary);
        color: var(--color-card);
        border: 1px solid var(--color-primary);
        border-radius: 8px;
        padding: 9px 18px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .btn-simpan:hover {
        background-color: var(--color-hover);
        border-color: var(--color-hover);
        color: var(--color-card);
    }

    .btn-kembali {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border: 1px solid var(--color-border);
        border-radius: 8px;
        padding: 9px 18px;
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

        .brown-card .card-header {
            padding: 12px 15px;
        }

        .brown-card .card-header h3 {
            font-size: 20px;
        }
    }
</style>

<?php

if ($_GET['role'] == 'admin') {

  $id = $_GET['id'];

  $sql = "SELECT * FROM users WHERE id = $id";

  $admin = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
?>

<div class="container">
  <br>

  <div class="card brown-card">
    <div class="card-header">
      <h3>Form Edit User (Admin)</h3>
    </div>

    <div class="card-body">

      <form action="aksi_edit_user.php?aksi=editadmin" method="POST">

        <h3>Data Kredensial Akun</h3>

        <div class="mb-3">
          <label class="form-label">Username:</label>

          <input type="text"
                 class="form-control"
                 name="username"
                 value="<?= htmlspecialchars($admin['username']) ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password Baru:</label>

          <input type="password"
                 class="form-control"
                 name="password"
                 placeholder="Password Baru | jika tidak diubah, kosongkan saja">
        </div>

        <input type="hidden"
               name="role"
               value="admin">

        <input type="hidden"
               name="id"
               value="<?= $admin['id'] ?>">

        <button type="submit"
                name="edit"
                class="btn btn-simpan me-2">
          Ubah Data
        </button>

        <a href="tabel.php"
           class="btn btn-kembali">
          Kembali
        </a>

      </form>

    </div>
  </div>
</div>

<?php

}elseif ($_GET['role'] == 'guru') {

  $id = (int) $_GET['id'];

  $sql = "SELECT
              guru.id,
              guru.nip,
              guru.nama,
              guru.jenis_kelamin,
              guru.user_id,
              users.username
          FROM guru
          INNER JOIN users ON users.id = guru.user_id
          WHERE users.id = $id";

  $query = mysqli_query($koneksi, $sql);

  if (!$query) {
      die("Query gagal: " . mysqli_error($koneksi));
  }

  $guru = mysqli_fetch_assoc($query);

  if (!$guru) {
      die("Data guru tidak ditemukan!");
  }
?>

<div class="container">
  <br>

  <div class="card brown-card">

    <div class="card-header">
      <h3>Form Edit User (Guru)</h3>
    </div>

    <div class="card-body">

      <form action="aksi_edit_user.php?aksi=editguru" method="POST">

        <h3>Data Profil Guru</h3>

        <div class="mb-3">
          <label class="form-label">NIP:</label>

          <input type="text"
                 class="form-control"
                 name="nip"
                 value="<?= htmlspecialchars($guru['nip']) ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Nama Lengkap:</label>

          <input type="text"
                 class="form-control"
                 name="nama"
                 value="<?= htmlspecialchars($guru['nama']) ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Jenis Kelamin:</label>

          <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="jenis_kelamin"
                   value="L"
                   <?= ($guru['jenis_kelamin'] == 'L') ? 'checked' : '' ?>
                   required>

            <label class="form-check-label">
              Laki-laki
            </label>
          </div>

          <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="jenis_kelamin"
                   value="P"
                   <?= ($guru['jenis_kelamin'] == 'P') ? 'checked' : '' ?>>

            <label class="form-check-label">
              Perempuan
            </label>
          </div>
        </div>

        <hr>

        <h3>Data Akun</h3>

        <div class="mb-3">
          <label class="form-label">Username:</label>

          <input type="text"
                 class="form-control"
                 name="username"
                 value="<?= htmlspecialchars($guru['username']) ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password Baru:</label>

          <input type="password"
                 class="form-control"
                 name="password"
                 placeholder="Kosongkan jika tidak diubah">
        </div>

        <input type="hidden" name="role" value="guru">

        <input type="hidden"
               name="id"
               value="<?= $guru['id'] ?>">

        <input type="hidden"
               name="user_id"
               value="<?= $guru['user_id'] ?>">

        <button type="submit"
                name="edit"
                class="btn btn-simpan me-2">
          Ubah Data
        </button>

        <a href="tabel.php"
           class="btn btn-kembali">
          Kembali
        </a>

      </form>

    </div>
  </div>
</div>

<?php

}elseif ($_GET['role'] == 'siswa') {

  $id = (int) $_GET['id'];

  $sql = "SELECT * FROM users
          JOIN siswa ON users.id = siswa.user_id
          WHERE users.id = $id";

  $siswa = mysqli_fetch_assoc(mysqli_query($koneksi, $sql));
?>

<div class="container">
  <div class="row align-items-start">
    <div class="col-2">
    </div>

    <div class="col-12">
       <br>

       <div class="card brown-card">
         <div class="card-header">
          <h3>Form Edit User (Siswa)</h3>
         </div>

        <div class="card-body">

             <form action="aksi_edit_user.php?aksi=editsiswa" method="POST">

               <h3>Data Profil Siswa</h3>

               <div class="mb-3">
                    <label for="nis" class="form-label">NIS:</label>
                    <input type="text"
                           class="form-control"
                           id="nis"
                           name="nis"
                           value="<?= htmlspecialchars($siswa['nis']) ?>"
                           placeholder="Nomor Induk Siswa | Contoh: 1234567890"
                           required>
               </div>

               <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap:</label>
                    <input type="text"
                           class="form-control"
                           id="nama_lengkap"
                           name="nama_lengkap"
                           value="<?= htmlspecialchars($siswa['nama']) ?>"
                           placeholder="Nama Lengkap Siswa | Contoh: Ujang Asep"
                           required>
               </div>

               <div class="mb-3">
                    <label for="kelas" class="form-label">Kelas:</label>
                    <input type="text"
                           class="form-control"
                           id="kelas"
                           name="kelas"
                           value="<?= htmlspecialchars($siswa['kelas']) ?>"
                           placeholder="Kelas Siswa | Contoh: XI-RPL-1"
                           required>
               </div>

               <div class="mb-3">
                    <label class="form-label d-block">Jenis Kelamin:</label>

                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="jenis_kelamin"
                               id="laki"
                               value="L"
                               <?= ($siswa['jenis_kelamin'] == 'L') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="laki">
                            Laki-laki
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="jenis_kelamin"
                               id="perempuan"
                               value="P"
                               <?= ($siswa['jenis_kelamin'] == 'P') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="perempuan">
                            Perempuan
                        </label>
                    </div>
               </div>

               <hr>

               <h3>Data Kredensial Akun</h3>

               <div class="mb-3">
                    <label for="username" class="form-label">Username:</label>
                    <input type="text"
                           class="form-control"
                           id="username"
                           name="username"
                           value="<?= htmlspecialchars($siswa['username']) ?>"
                           placeholder="Username Akun | Contoh: ujang123"
                           required>
               </div>

               <div class="mb-3">
                    <label for="password" class="form-label">Password Akun:</label>
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Kosongkan jika tidak diubah">
               </div>

               <div class="mb-4">
                    <input type="hidden" name="role" value="siswa">
                    <input type="hidden" name="id" value="<?= $siswa['id'] ?>">
                    <input type="hidden" name="user_id" value="<?= $siswa['user_id'] ?>">
               </div>

               <button type="submit"
                       name="edit"
                       class="btn btn-simpan me-2">
                   Ubah Data
               </button>

               <a href="tabel.php" class="btn btn-kembali">
                   Kembali
               </a>

             </form>

         </div>
       </div>

    </div>

    <div class="col-2">
    </div>

  </div>
</div>

<?php
}

require_once 'footer.php';
?>
