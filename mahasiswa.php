
<?php require_once __DIR__ . '/partials/head.php'; ?>

<?php require_once __DIR__ . '/partials/navbar.php'; ?>

<div class="d-flex">

    <?php require_once __DIR__ . '/partials/sidebar.php'; ?>

    <main class="main-content flex-grow-1">

        <div class="container-fluid p-4">

            <h3 class="fw-bold mb-2">Tambah Mahasiswa</h3>

            <p class="text-muted mb-4">
                Silakan isi formulir data mahasiswa.
            </p>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <form id="formMahasiswa" novalidate>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text"
                                   class="form-control"
                                   id="nim"
                                   placeholder="Masukkan NIM"
                                   required>

                            <div class="invalid-feedback">
                                NIM wajib diisi.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input type="text"
                                   class="form-control"
                                   id="nama"
                                   placeholder="Masukkan nama"
                                   required>

                            <div class="invalid-feedback">
                                Nama wajib diisi.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>

                            <select class="form-select" id="jurusan" required>
                                <option value="">Pilih Jurusan</option>
                                <option value="Informatika">Informatika</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Manajemen">Manajemen</option>
                            </select>

                            <div class="invalid-feedback">
                                Silakan pilih jurusan.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>

                            <select class="form-select" id="status" required>
                                <option value="">Pilih Status</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Cuti">Cuti</option>
                                <option value="Lulus">Lulus</option>
                            </select>

                            <div class="invalid-feedback">
                                Silakan pilih status.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Data
                        </button>

                        <a href="index.php" class="btn btn-secondary">
                            Kembali
                        </a>

                    </form>

                    <div id="pesan" class="mt-3"></div>

                </div>
            </div>

            <?php require_once __DIR__ . '/partials/footer.php'; ?>

        </div>

    </main>

</div>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>
