<nav class="navbar navbar-expand-lg border border-dark navbar-light bg-light">
    <div class="container">

        <!-- Left side -->
        <div class="d-flex align-items-center">

            <a class="navbar-brand me-4" href="index.php">
                📸 Photogram
            </a>

            <a class="nav-link text-white" href="index.php">
                Home
            </a>

        </div>


        <!-- Right side -->
        <div class="d-flex align-items-center">

            <span class="navbar-text me-4">
                <i class="bi bi-person-circle me-1"></i>
                <?php echo $user->username; ?>
            </span>

            <a href="/photogram/logout.php" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

    </div>
</nav>