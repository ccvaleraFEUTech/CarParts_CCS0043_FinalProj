<?php
// products.php - Product Catalog Page
// CCS0043 - Application Development and Emerging Technologies (Lab)
//
// NOTE FOR TEAMMATE (backend): This page loops through a PHP array called
// $allProducts. When the database is ready, replace the array below with
// a mysqli/PDO query that returns rows in the same shape (id, name,
// price, image, category) and the foreach loop + HTML will not need to
// change.

$groupName  = "Group Name Here"; // TODO: Replace with your actual group name
$title      = "Products | " . $groupName;
$activePage = "products";
$solidNav   = true; // this page has no hero image, so the navbar needs a solid background

// Placeholder product data (Module: Arrays)
$allProducts = [
    ["id" => 1, "name" => "Brake Pad Set",   "price" => 1200, "image" => "images/product-brake-pad.svg",  "category" => "brakes"],
    ["id" => 2, "name" => "Oil Filter",      "price" => 350,  "image" => "images/product-oil-filter.svg", "category" => "engine"],
    ["id" => 3, "name" => "Car Battery 12V", "price" => 4500, "image" => "images/product-battery.svg",    "category" => "electrical"],
    ["id" => 4, "name" => "Shock Absorber",  "price" => 2800, "image" => "images/product-shock.svg",      "category" => "suspension"],
    ["id" => 5, "name" => "Brake Rotor",     "price" => 1800, "image" => "images/product-brake-pad.svg",  "category" => "brakes"],
    ["id" => 6, "name" => "Spark Plug Set",  "price" => 650,  "image" => "images/product-oil-filter.svg", "category" => "engine"],
];

// Read the category filter and search box value from the URL
// (Module: Predefined PHP Functions - isset())
$selectedType = isset($_GET['type']) ? $_GET['type'] : 'all';
$searchTerm   = isset($_GET['search']) ? trim($_GET['search']) : '';

include('include/header.php');
include('include/navigation.php');
?>

    <!-- ============ PAGE BANNER ============ -->
    <div class="page-banner">
        <div class="container">
            <h1 class="mb-0 text-white">Our Products</h1>
        </div>
    </div>

    <!-- ============ SEARCH BAR ============ -->
    <div class="container mt-4">
        <form method="get" action="products.php" class="search-bar-box d-flex justify-content-center">
            <input type="text" name="search" class="form-control search-input" placeholder="Search for a product..." value="<?php echo htmlspecialchars($searchTerm); ?>">
            <button type="submit" class="btn search-btn">Search</button>
        </form>
    </div>

    <div class="container my-5">
        <div class="row">

            <!-- ===== FILTER SIDEBAR ===== -->
            <div class="col-md-3 mb-4">
                <div class="filter-box">
                    <h5 class="mb-3">Categories</h5>
                    <ul class="list-unstyled filter-list">
                        <li><a href="products.php" class="<?php echo ($selectedType == 'all') ? 'active' : ''; ?>">All Products</a></li>
                        <li><a href="products.php?type=engine" class="<?php echo ($selectedType == 'engine') ? 'active' : ''; ?>">Engine Parts</a></li>
                        <li><a href="products.php?type=brakes" class="<?php echo ($selectedType == 'brakes') ? 'active' : ''; ?>">Brake Systems</a></li>
                        <li><a href="products.php?type=suspension" class="<?php echo ($selectedType == 'suspension') ? 'active' : ''; ?>">Suspension</a></li>
                        <li><a href="products.php?type=electrical" class="<?php echo ($selectedType == 'electrical') ? 'active' : ''; ?>">Electrical</a></li>
                    </ul>
                </div>
            </div>

            <!-- ===== PRODUCT GRID ===== -->
            <div class="col-md-9">
                <div class="row g-4">
                    <?php
                    // Loop through every product, but only display it if it
                    // matches BOTH the selected category and the search box.
                    // (Module: Control Structures - foreach + if,
                    //  Module: Predefined PHP Functions - stripos())
                    foreach ($allProducts as $product) {

                        if ($selectedType != 'all' && $product['category'] != $selectedType) {
                            continue; // skip products that don't match the category filter
                        }

                        if ($searchTerm != '' && stripos($product['name'], $searchTerm) === false) {
                            continue; // skip products that don't match the search box
                        }

                        echo '<div class="col-md-4 col-sm-6">';
                        echo '  <div class="card product-card h-100">';
                        echo '      <img src="' . $product['image'] . '" class="card-img-top" alt="' . $product['name'] . '">';
                        echo '      <div class="card-body text-center">';
                        echo '          <h5 class="card-title">' . $product['name'] . '</h5>';
                        echo '          <p class="card-text price-text">₱' . number_format($product['price'], 2) . '</p>';
                        echo '          <a href="product-details.php?id=' . $product['id'] . '" class="btn custom-btn btn-sm">View Details</a>';
                        echo '      </div>';
                        echo '  </div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>

<?php include('include/footer.php'); ?>
