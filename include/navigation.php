<?php
// include/navigation.php
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// $groupName and $activePage are set by the calling page before this file
// is included. $activePage tells this file which nav link should show as
// "active" (highlighted), the same idea as marking the current tab.
//
// $solidNav is optional. The home page leaves it unset (or false) because
// its navbar floats transparently over the hero image. Every other page
// sets $solidNav = true so the navbar gets a solid black background,
// since there's no hero image behind it to show through.
if (!isset($solidNav)) {
    $solidNav = false;
}
$navClass = $solidNav ? 'custom-nav solid-nav' : 'custom-nav';
?>
        <nav class="navbar navbar-expand-lg <?= $navClass; ?>">
            <div class="container">
                <a class="navbar-brand logo d-flex align-items-center" href="index.php">
                    <img src="images/logo.svg" alt="Group Logo" class="logo-img me-2">
                    <span><?= $groupName; ?></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item <?= ($activePage == 'home') ? 'active' : ''; ?>">
                            <a href="index.php" class="nav-link">Home</a>
                        </li>
                        <li class="nav-item <?= ($activePage == 'about') ? 'active' : ''; ?>">
                            <a href="about.php" class="nav-link">About</a>
                        </li>
                        <li class="nav-item <?= ($activePage == 'products') ? 'active' : ''; ?>">
                            <a href="products.php" class="nav-link">Products</a>
                        </li>
                        <li class="nav-item <?= ($activePage == 'contact') ? 'active' : ''; ?>">
                            <a href="contact.php" class="nav-link">Contact</a>
                        </li>
                        <li class="nav-item <?= ($activePage == 'cart') ? 'active' : ''; ?>">
                            <a href="cart.php" class="nav-link">Cart</a>
                        </li>
                        <li class="nav-item">
                            <a href="login.php" class="nav-link">Login</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
