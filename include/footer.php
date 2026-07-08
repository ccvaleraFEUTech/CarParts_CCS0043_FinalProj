        <!-- ============ FOOTER ============ -->
        <footer>
            <div class="container">
                <div class="footer-content">
                    <div class="footer-section about">
                        <h3><?= $groupName; ?></h3>
                        <p>We supply quality car parts at fair prices, with fast delivery for everyday drivers and mechanics alike.</p>
                    </div>
                    <div class="footer-section links">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="products.php">Products</a></li>
                            <li><a href="contact.php">Contact Us</a></li>
                            <li><a href="login.php">Login</a></li>
                        </ul>
                    </div>
                    <div class="footer-section contact">
                        <h3>Contact Us</h3>
                        <p>123 Auto Parts Street, Quezon City, Philippines</p>
                        <p>Phone: (02) 8123 4567</p>
                        <p>Email: info@<?= strtolower(str_replace(' ', '', $groupName)); ?>.com</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-1">&copy; <?= date("Y"); ?> <?= $groupName; ?>. All Rights Reserved.</p>
                <p class="disclaimer-text mb-0">
                    Disclaimer: This website was created for educational purposes only, as part of the
                    requirements for CCS0043 - Application Development and Emerging Technologies.
                    It is not a real e-commerce platform and does not process actual transactions.
                </p>
            </div>
        </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
