<?php
// product-details.php - Single Product Detail Page
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): $allProducts below is a placeholder array
// so this page has data to show. Replace it with a database lookup using
// $_GET['id'] once the database is ready (e.g. SELECT * FROM products
// WHERE id = ...). The HTML below reads from $product, so no other
// changes are needed.

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$activePage = "products";
$solidNav   = true;

$allProducts = [
    1 => ["name" => "Brake Pad Set",   "price" => 1200, "image" => "images/product-brake-pad.svg",  "desc" => "Durable ceramic brake pads engineered for reliable stopping power and reduced brake dust."],
    2 => ["name" => "Oil Filter",      "price" => 350,  "image" => "images/product-oil-filter.svg", "desc" => "High-flow oil filter that traps contaminants while maintaining steady oil pressure."],
    3 => ["name" => "Car Battery 12V", "price" => 4500, "image" => "images/product-battery.svg",    "desc" => "Maintenance-free 12V battery with strong cold-cranking amps for reliable starts."],
    4 => ["name" => "Shock Absorber",  "price" => 2800, "image" => "images/product-shock.svg",      "desc" => "Gas-charged shock absorber that improves ride comfort and handling stability."],
];

// Get the requested product id from the URL (e.g. product-details.php?id=2)
// Default to product #1 if none was provided, so the page never breaks.
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = isset($allProducts[$id]) ? $allProducts[$id] : $allProducts[1];
$title   = $product['name'] . " | " . $groupName;

include('include/header.php');
include('include/navigation.php');
?>

    <div class="container my-5">
        <div class="row g-5 align-items-center">

            <!-- ===== PRODUCT IMAGE ===== -->
            <div class="col-md-5 text-center">
                <div class="detail-image-box">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid">
                </div>
            </div>

            <!-- ===== PRODUCT INFO ===== -->
            <div class="col-md-7">
                <h1 class="mb-2"><?php echo $product['name']; ?></h1>
                <p class="detail-price">₱<?php echo number_format($product['price'], 2); ?></p>
                <p class="detail-desc"><?php echo $product['desc']; ?></p>

                <!-- Simple color options (visual only - JS just swaps the "active" style) -->
                <p class="mb-1 fw-bold">Available Color:</p>
                <div class="product-colors mb-4">
                    <span class="swatch swatch-black active" data-color="Black"></span>
                    <span class="swatch swatch-red" data-color="Red"></span>
                    <span class="swatch swatch-gray" data-color="Gray"></span>
                </div>

                <!-- Quantity selector -->
                <div class="d-flex align-items-center mb-4">
                    <label for="quantityInput" class="fw-bold me-3 mb-0">Quantity:</label>
                    <div class="quantity-box d-flex align-items-center">
                        <button type="button" class="btn btn-outline-dark btn-sm" id="qtyMinus">-</button>
                        <input type="text" id="quantityInput" class="form-control text-center mx-2" value="1" style="width: 60px;" readonly>
                        <button type="button" class="btn btn-outline-dark btn-sm" id="qtyPlus">+</button>
                    </div>
                </div>

                <!--
                    This form currently just links to cart.php. Once the backend
                    is ready, this can POST to a script that adds the item and
                    the chosen quantity to the session-based cart.
                -->
                <a href="cart.php" class="btn custom-btn btn-lg px-5">Add to Cart</a>
            </div>

        </div>
    </div>

    <script>
        // Simple JavaScript for the quantity +/- buttons.
        // This only changes what is shown on screen; it does not talk to a database.
        const qtyInput = document.getElementById('quantityInput');

        document.getElementById('qtyPlus').addEventListener('click', function () {
            qtyInput.value = parseInt(qtyInput.value) + 1;
        });

        document.getElementById('qtyMinus').addEventListener('click', function () {
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
            }
        });

        // Simple JavaScript for the color swatches.
        // Clicking a swatch just marks it as "active" visually.
        const swatches = document.querySelectorAll('.swatch');
        swatches.forEach(function (swatch) {
            swatch.addEventListener('click', function () {
                swatches.forEach(function (s) { s.classList.remove('active'); });
                swatch.classList.add('active');
            });
        });
    </script>

<?php include('include/footer.php'); ?>
