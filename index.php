<?php
// index.php - Home Page for Car Parts Web App
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// Following the Module 4 pattern: set $title, $groupName, and $activePage
// BEFORE including the shared header/navigation files. Those files read
// these variables to build the <title> tag and highlight the current
// nav link, instead of repeating the same markup on every page.

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "Home | " . $groupName;
$activePage = "home"; // tells navigation.php which link to highlight

include('include/header.php');
include('include/navigation.php');
?>

    <!-- ============ HERO SECTION ============ -->
    <section class="home-bg">
        <div class="bg-overlay"></div>
        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-white text-center">
                        <h4>Welcome to <?= $groupName; ?></h4>
                        <h1 class="header_title mb-3 mt-2">Quality Car Parts You Can Trust</h1>
                        <p class="fs-5">Genuine parts. Fair prices. Fast delivery.</p>
                        <a href="products.php" class="btn btn-outline-custom mt-3">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll_down">
            <a href="#product-range">
                <span>Find Our Products</span>
                <i class="bi">&#8595;</i>
            </a>
        </div>
    </section>

    <!-- ============ WHY CHOOSE US ============ -->
    <h2 class="Header_Topic mt-5 mb-4">Why Choose Us</h2>
    <div class="choseus_area">
        <div class="container">
            <div class="row">

                <?php
                // Card data stored as an array of associative arrays
                // (Module: Arrays), looped with foreach so the three
                // cards below aren't repeated by hand.
                $whyChooseUs = [
                    ["icon" => "images/icon-quality.svg",  "title" => "Genuine Parts",     "desc" => "All parts are sourced from trusted suppliers and manufacturers."],
                    ["icon" => "images/icon-delivery.svg", "title" => "Fast Delivery",     "desc" => "Get your parts delivered right to your doorstep, on time."],
                    ["icon" => "images/icon-price.svg",    "title" => "Affordable Prices", "desc" => "Competitive pricing that fits every budget, big or small."],
                ];

                foreach ($whyChooseUs as $reason) {
                    echo '<div class="col-lg-4 col-md-4 single_chose">';
                    echo '  <div class="chose_icone">';
                    echo '      <img src="' . $reason['icon'] . '" alt="' . $reason['title'] . '">';
                    echo '  </div>';
                    echo '  <div class="chose_content">';
                    echo '      <h3>' . $reason['title'] . '</h3>';
                    echo '      <p>' . $reason['desc'] . '</p>';
                    echo '  </div>';
                    echo '</div>';
                }
                ?>

            </div>
        </div>
    </div>

    <!-- ============ FEATURED PRODUCT RANGE ============ -->
    <section class="vehicle-parts-section" id="product-range">
        <div class="container">
            <h2 class="section-title">Our Product Range</h2>
            <div class="card-wrapper">

                <?php
                // Placeholder product data (Module: Arrays).
                // NOTE FOR TEAMMATE (backend): replace this array with a
                // database query later; the foreach loop below can stay
                // the same shape (id, name, price, image).
                $featuredProducts = [
                    ["id" => 1, "name" => "Brake Pad Set",   "price" => 1200, "image" => "images/product-brake-pad.svg"],
                    ["id" => 2, "name" => "Oil Filter",      "price" => 350,  "image" => "images/product-oil-filter.svg"],
                    ["id" => 3, "name" => "Car Battery 12V", "price" => 4500, "image" => "images/product-battery.svg"],
                    ["id" => 4, "name" => "Shock Absorber",  "price" => 2800, "image" => "images/product-shock.svg"],
                ];

                // Loop through each product and print it as a card
                // (Module: Control Structures - foreach loop)
                foreach ($featuredProducts as $product) {
                    echo '<div class="card product-card" style="width: 22%;">';
                    echo '      <img src="' . $product['image'] . '" class="card-img" alt="' . $product['name'] . '">';
                    echo '      <div class="card-content">';
                    echo '          <h3>' . $product['name'] . '</h3>';
                    echo '          <p class="price-text">₱' . number_format($product['price'], 2) . '</p>';
                    echo '          <a href="product-details.php?id=' . $product['id'] . '" class="btn custom-btn">View Details</a>';
                    echo '      </div>';
                    echo '</div>';
                }
                ?>

            </div>
        </div>
    </section>

    <!-- ============ ORDER NOW BAND ============ -->
    <section class="custom-section text-center">
        <div class="container">
            <h2 class="mb-3">Find Our Product Range</h2>
            <a href="products.php" class="btn btn-outline-custom">Order Now</a>
        </div>
    </section>

<?php include('include/footer.php'); ?>
