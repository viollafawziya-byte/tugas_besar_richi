<?php
require_once 'navbar.php';
?>

<style>
    :root {
        --color-primary: #3B2418;
        --color-secondary: #795548;
        --color-accent: #C6A15B;
        --color-beige: #E8D8C3;
        --color-background: #F5EBDD;

        --color-heading: #2B211B;
        --color-text: #66564A;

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
        box-shadow: 0 3px 10px rgba(59, 36, 24, 0.08);
    }

    /* Card Header */
    .brown-card .card-header {
        background-color: var(--color-beige);
        color: var(--color-primary);
        border-bottom: 1px solid var(--color-border);
        padding: 14px 18px;
    }

    .brown-card .card-header h3 {
        color: var(--color-heading);
        font-weight: bold;
        margin: 0;
    }

    /* Card Body */
    .brown-card .card-body {
        padding: 20px;
    }

    /* Tabel */
    .table {
        border-color: var(--color-border);
        color: var(--color-text);
        margin-bottom: 0;
    }

    /* Header Tabel */
    .table thead th {
        background-color: var(--color-primary);
        color: white;
        border-color: var(--color-border);
        padding: 12px;
        text-align: center;
        vertical-align: middle;
    }

    /* Isi Tabel */
    .table tbody td,
    .table tbody th {
        background-color: var(--color-card);
        color: var(--color-text);
        border-color: var(--color-border);
        padding: 11px;
        vertical-align: middle;
    }

    /* Nomor Tabel */
    .table tbody th {
        color: var(--color-primary);
        text-align: center;
    }

    /* Hover Tabel */
    .table tbody tr:hover td,
    .table tbody tr:hover th {
        background-color: var(--color-beige);
        color: var(--color-primary);
    }

    /* Responsive */
    .table-responsive {
        border-radius: 8px;
        overflow-x: auto;
    }
</style>

<!-- Awal Content -->
<div class="container-fluid">

    <!-- Awal Card -->
    <div class="card brown-card mt-4 mb-4">

        <div class="card-header">
            <h3>Tabel</h3>
        </div>

        <div class="card-body">

            <!-- Awal Tabel -->
            <div class="table-responsive">

                <table class="table table-bordered w-100">

                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Depan</th>
                            <th scope="col">Nama Belakang</th>
                            <th scope="col">Kelas</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>Akmal</td>
                            <td>Putra</td>
                            <td>11 RPL 4</td>
                        </tr>

                        <tr>
                            <th scope="row">2</th>
                            <td>Annisa</td>
                            <td>Sally</td>
                            <td>11 RPL 4</td>
                        </tr>

                        <tr>
                            <th scope="row">3</th>
                            <td>Ashar</td>
                            <td>Andika</td>
                            <td>11 RPL 4</td>
                        </tr>
                    </tbody>

                </table>

            </div>
            <!-- Akhir Tabel -->

        </div>
    </div>
    <!-- Akhir Card -->

</div>
<!-- Akhir Content -->

<?php
require_once 'footer.php';
?>
