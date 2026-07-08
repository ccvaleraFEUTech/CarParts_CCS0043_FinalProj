<?php
// register.php - Registration Page (Frontend Layout Only)
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): The <form> below currently has no action
// set. Once the registration script is ready, set action to that script
// and it can read $_POST['fname'], $_POST['lname'], $_POST['email'],
// and $_POST['password'].

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "Register | " . $groupName;
$activePage = "login";
$solidNav   = true;

include('include/header.php');
include('include/navigation.php');
?>

    <div class="auth-section d-flex align-items-center justify-content-center">
        <div class="auth-box p-4 p-md-5">
            <div class="auth-tabs d-flex mb-4">
                <a href="login.php" class="auth-tab">Login</a>
                <span class="auth-tab active">Register</span>
            </div>

            <form method="post" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="fname" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="fname" name="fname" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lname" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lname" name="lname" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">I agree to the terms and conditions</label>
                </div>

                <button type="submit" name="reg" class="btn custom-btn w-100">Register</button>
            </form>
        </div>
    </div>

<?php include('include/footer.php'); ?>
