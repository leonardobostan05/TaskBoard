<!-- Die Navbar -->
<nav class="navbar navbar-expand-lg" data-bs-theme="dark">
    <div class="container">
        <!-- Logo in Navbar Brand-->
        <a class="navbar-brand" href="<?= site_url('/') ?>">
            <img src="<?= base_url('images/logo.svg') ?>" height="55" alt="Webentwicklung-Logo">
        </a>

        <!-- Button für das Burger-Menü (Aufklappbares Menü) welches auf die ID navbarNav gelinkt ist -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menü öffnen">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar-Links mit einer Einklappbaren Leiste auf Handys und Verlinkungen -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= $aktiv == 'tasks' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Tasks</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $aktiv == 'boards' ? 'active' : '' ?>" href="#">Boards</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $aktiv == 'spalten' ? 'active' : '' ?>" href="<?= site_url('spalten') ?>">Spalten</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $aktiv == 'personen' ? 'active' : '' ?>" href="<?= site_url('personen') ?>">Personen</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
