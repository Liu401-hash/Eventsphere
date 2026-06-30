<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            EventSphere
        </a>

        <div class="ms-auto d-flex align-items-center">

            <span class="text-white me-3">
                Welcome, <?php echo $_SESSION['full_name']; ?>
            </span>

            <a href="../logout.php" class="btn btn-light btn-sm">
                Logout
            </a>

        </div>

    </div>
</nav>