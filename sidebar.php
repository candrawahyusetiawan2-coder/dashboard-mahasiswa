<div class="offcanvas-lg offcanvas-start sidebar"
     tabindex="-1" id="sidebar">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu Dashboard</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body d-block">

        <a href="index.php"
           class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="mahasiswa.php"
           class="menu-link <?= basename($_SERVER['PHP_SELF']) == 'mahasiswa.php' ? 'active' : '' ?>">
            Data Mahasiswa
        </a>

    </div>
</div>