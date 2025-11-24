<!-- header-->
<nav class="navbar navbar-expand px-3 border-bottom">
    <a class="navbar-brand" href="homepage.php">
            <img src="image/myjestic_logo.png" alt="MyJestic Logo" style="width:70px;">
        </a>

        <!-- Main Navigation -->
        <div>
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'homepage.php' ? 'active' : ''; ?>" href="homepage.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cust_services.php' ? 'active' : ''; ?>" href="cust_services.php">Services</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cust_about.php' ? 'active' : ''; ?>" href="cust_about.php">About</a>
            </li>
        </ul>
    </div>

    <!-- Profile Part -->
    <div class="navbar-collapse navbar">
        <ul class="navbar-nav">
            <li class="nav-item dropdown">
                <a href="#" data-bs-toggle="dropdown" class="nav-link pe-md-0 d-flex align-items-center">
                    <img src="image/profile.png" class="avatar img-fluid rounded" alt="Profile">
                    <span class="ms-2"><?php echo htmlspecialchars($_SESSION['customer_name']); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a href="cust_profile.php" class="dropdown-item">Profile</a>
                    <a href="cust_logout.php" class="dropdown-item">Logout</a>
                </div>
            </li>
        </ul>
    </div>
</nav>