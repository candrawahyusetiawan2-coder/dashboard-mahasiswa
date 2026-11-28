
<?php require_once __DIR__ . '/partials/head.php'; ?>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="d-flex">

    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <main class="main-content flex-grow-1">

        <div class="container-fluid p-4">

            <!-- Judul Dashboard -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h3 class="fw-bold">Dashboard</h3>
                    <p class="text-muted">
                        Selamat datang di sistem administrasi mahasiswa.
                    </p>
                </div>

                <a href="mahasiswa.php" class="btn btn-primary">
                    + Tambah Mahasiswa
                </a>
            </div>

            <!-- Card Statistik -->
            <div class="row g-3 mb-4">

                <div class="col-12 col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-2">Total Mahasiswa</p>
                            <h2 class="fw-bold">250</h2>
                            <span class="text-primary">Data mahasiswa</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-2">Mahasiswa Aktif</p>
                            <h2 class="fw-bold text-success">220</h2>
                            <span class="text-success">Status aktif</span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <p class="text-muted mb-2">Mahasiswa Cuti</p>
                            <h2 class="fw-bold text-warning">30</h2>
                            <span class="text-warning">Status cuti</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Mahasiswa -->
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Data Mahasiswa</h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>2411110001</td>
                                    <td>Andi Saputra</td>
                                    <td>Informatika</td>
                                    <td>
                                        <span class="badge bg-success">Aktif</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>2411110002</td>
                                    <td>Budi Santoso</td>
                                    <td>Informatika</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">Cuti</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>2411110003</td>
                                    <td>Siti Aminah</td>
                                    <td>Sistem Informasi</td>
                                    <td>
                                        <span class="badge bg-success">Aktif</span>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

            <?php require_once __DIR__ . '/partials/footer.php'; ?>

        </div>

    </main>

</div>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>
