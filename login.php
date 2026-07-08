<?php
// login.php - Login Page (Frontend Layout Only)
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): The <form> below currently has no action
// set, so it doesn't submit anywhere yet. Once the login script is ready,
// set action="login-process.php" (or similar) and it can read
// $_POST['email'] and $_POST['password'].

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "Login | " . $groupName;
$activePage = "login";
$solidNav   = true;

include('include/header.php');
include('include/navigation.php');
?>

    <div class="auth-section d-flex align-items-center justify-content-center">
        <div class="auth-box p-4 p-md-5">
            <div class="auth-tabs d-flex mb-4">
                <span class="auth-tab active">Login</span>
                <a href="register.php" class="auth-tab">Register</a>
            </div>

            <form method="post" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="login" class="btn custom-btn w-100">Log In</button>
            </form>
        </div>
    </div>

<?php include('include/footer.php'); ?>
