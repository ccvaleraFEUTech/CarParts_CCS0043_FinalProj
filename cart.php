<?php
// cart.php - Shopping Cart Page (Frontend Layout Only)
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): $cartItems below is placeholder array data
// so the page has something to display. Replace it with the items stored
// in $_SESSION['cart'] (or a database table) once that logic is ready.
// The foreach loop and totals below can stay the same shape.

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "My Cart | " . $groupName;
$activePage = "cart";
$solidNav   = true;

// Placeholder cart contents (Module: Arrays)
$cartItems = [
    ["name" => "Brake Pad Set",   "price" => 1200, "qty" => 1, "image" => "images/product-brake-pad.svg"],
    ["name" => "Oil Filter",      "price" => 350,  "qty" => 2, "image" => "images/product-oil-filter.svg"],
    ["name" => "Shock Absorber",  "price" => 2800, "qty" => 1, "image" => "images/product-shock.svg"],
];

// Calculate the subtotal by looping through the cart items and adding
// (price * quantity) for each one. (Module: Control Structures - foreach)
$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$tax   = $subtotal * 0.05; // 5% tax
$total = $subtotal + $tax;

include('include/header.php');
include('include/navigation.php');
?>

    <div class="page-banner">
        <div class="container">
            <h1 class="mb-0 text-white">Your Shopping Cart</h1>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">

            <!-- ===== CART ITEMS ===== -->
            <div class="col-lg-8">
                <?php if (count($cartItems) === 0): ?>

                    <p>Your cart is empty. <a href="products.php">Continue shopping</a>.</p>

                <?php else: ?>

                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-row d-flex align-items-center mb-3" data-price="<?php echo $item['price']; ?>">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-img me-3">

                            <div class="flex-grow-1">
                                <h5 class="mb-1"><?php echo $item['name']; ?></h5>
                                <p class="mb-0 text-muted">₱<?php echo number_format($item['price'], 2); ?> each</p>
                            </div>

                            <div class="d-flex align-items-center me-4">
                                <button type="button" class="btn btn-outline-dark btn-sm qty-minus">-</button>
                                <span class="mx-2 cart-qty"><?php echo $item['qty']; ?></span>
                                <button type="button" class="btn btn-outline-dark btn-sm qty-plus">+</button>
                            </div>

                            <div class="text-end me-4 row-total" style="width: 100px;">
                                ₱<?php echo number_format($item['price'] * $item['qty'], 2); ?>
                            </div>

                            <button type="button" class="btn btn-link text-danger remove-item">Remove</button>
                        </div>
                        <hr>
                    <?php endforeach; ?>

                <?php endif; ?>
            </div>

            <!-- ===== ORDER SUMMARY ===== -->
            <div class="col-lg-4">
                <div class="summary-box p-4">
                    <h4 class="mb-3">Order Summary</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span id="subtotalAmount">₱<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (5%)</span>
                        <span id="taxAmount">₱<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 fw-bold fs-5">
                        <span>Total</span>
                        <span id="totalAmount">₱<?php echo number_format($total, 2); ?></span>
                    </div>
                    <a href="checkout.php" class="btn custom-btn w-100 mb-2">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-outline-dark w-100">Continue Shopping</a>
                </div>
            </div>

        </div>
    </div>

    <script>
        // NOTE: This quantity +/- and remove logic only updates what is shown
        // on the page. It does not save changes anywhere yet - that part will
        // be connected once sessions/database are wired up by the backend teammate.

        function recalculateTotals() {
            let subtotal = 0;

            document.querySelectorAll('.cart-row').forEach(function (row) {
                const price = parseFloat(row.dataset.price);
                const qty = parseInt(row.querySelector('.cart-qty').textContent);
                const rowTotal = price * qty;

                row.querySelector('.row-total').textContent = '₱' + rowTotal.toFixed(2);
                subtotal += rowTotal;
            });

            const tax = subtotal * 0.05;
            const total = subtotal + tax;

            document.getElementById('subtotalAmount').textContent = '₱' + subtotal.toFixed(2);
            document.getElementById('taxAmount').textContent = '₱' + tax.toFixed(2);
            document.getElementById('totalAmount').textContent = '₱' + total.toFixed(2);
        }

        document.querySelectorAll('.qty-plus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const qtySpan = btn.parentElement.querySelector('.cart-qty');
                qtySpan.textContent = parseInt(qtySpan.textContent) + 1;
                recalculateTotals();
            });
        });

        document.querySelectorAll('.qty-minus').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const qtySpan = btn.parentElement.querySelector('.cart-qty');
                if (parseInt(qtySpan.textContent) > 1) {
                    qtySpan.textContent = parseInt(qtySpan.textContent) - 1;
                    recalculateTotals();
                }
            });
        });

        document.querySelectorAll('.remove-item').forEach(function (btn) {
            btn.addEventListener('click', function () {
                btn.closest('.cart-row').remove();
                recalculateTotals();
            });
        });
    </script>

<?php include('include/footer.php'); ?>
