<?php
// checkout.php - Checkout Page (Frontend Layout Only)
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): This page reuses the same placeholder
// $cartItems array as cart.php just to show an order summary. Once the
// database/session cart is ready, both pages should read from the same
// source (e.g. $_SESSION['cart']). The <form> below has no action set
// yet - point it at whatever script will process the order once that
// logic exists.

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "Checkout | " . $groupName;
$activePage = "cart";
$solidNav   = true;

$cartItems = [
    ["name" => "Brake Pad Set",   "price" => 1200, "qty" => 1],
    ["name" => "Oil Filter",      "price" => 350,  "qty" => 2],
    ["name" => "Shock Absorber",  "price" => 2800, "qty" => 1],
];

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$tax   = $subtotal * 0.05;
$total = $subtotal + $tax;

include('include/header.php');
include('include/navigation.php');
?>

    <div class="page-banner">
        <div class="container">
            <h1 class="mb-0 text-white">Checkout</h1>
        </div>
    </div>

    <div class="container my-5">
        <form method="post" action="">
            <div class="row g-4">

                <!-- ===== SHIPPING + PAYMENT DETAILS ===== -->
                <div class="col-lg-7">
                    <div class="checkout-box p-4 mb-4">
                        <h4 class="mb-3">Shipping Information</h4>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="fullname" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Delivery Address</label>
                                <textarea class="form-control" name="address" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-box p-4">
                        <h4 class="mb-3">Payment Method</h4>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="codOption" value="cod" checked>
                            <label class="form-check-label" for="codOption">Cash on Delivery</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="cardOption" value="card">
                            <label class="form-check-label" for="cardOption">Credit / Debit Card</label>
                        </div>

                        <!-- These card fields are only for layout/demo purposes.
                             No real payment processing happens on this page. -->
                        <div id="cardFields" class="row g-3 mt-2 d-none">
                            <div class="col-md-6">
                                <label class="form-label">Card Number</label>
                                <input type="text" class="form-control" name="card_number" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Expiry</label>
                                <input type="text" class="form-control" name="card_expiry" placeholder="MM/YY">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CVV</label>
                                <input type="password" class="form-control" name="card_cvv" placeholder="123">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== ORDER SUMMARY ===== -->
                <div class="col-lg-5">
                    <div class="summary-box p-4">
                        <h4 class="mb-3">Order Summary</h4>

                        <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?php echo $item['name']; ?> x<?php echo $item['qty']; ?></span>
                                <span>₱<?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>₱<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (5%)</span>
                            <span>₱<?php echo number_format($tax, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                            <span>Total</span>
                            <span>₱<?php echo number_format($total, 2); ?></span>
                        </div>

                        <button type="submit" class="btn custom-btn w-100">Place Order</button>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script>
        // Show the card fields only when "Credit / Debit Card" is selected.
        const codOption = document.getElementById('codOption');
        const cardOption = document.getElementById('cardOption');
        const cardFields = document.getElementById('cardFields');

        function toggleCardFields() {
            if (cardOption.checked) {
                cardFields.classList.remove('d-none');
            } else {
                cardFields.classList.add('d-none');
            }
        }

        codOption.addEventListener('change', toggleCardFields);
        cardOption.addEventListener('change', toggleCardFields);
    </script>

<?php include('include/footer.php'); ?>
