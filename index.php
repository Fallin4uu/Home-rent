<?php include 'includes/header.php'; ?>

<section id="hero">
    <div class="hero-content container">
        <h1>Find Your Next Perfect Place To Live</h1>
        <p>We provide a complete service for the sale, purchase, or rental of real estate.</p>
        <form id="searchForm" class="row g-3 justify-content-center align-items-center" role="search" method="POST">
            <div class="col-md-3">
                <input type="search" name="location" placeholder="City or area (e.g., Gulshan)" class="form-control form-control-lg" />
            </div>
            <div class="col-md-2">
                <select name="bedrooms" class="form-select form-select-lg">
                    <option value="">Beds</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4+</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="bathrooms" class="form-select form-select-lg">
                    <option value="">Baths</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3+</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" name="max_price" placeholder="Max Price (BDT)" min="0" class="form-control form-control-lg" />
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Search</button>
            </div>
        </form>
    </div>
</section>


<main class="container py-5">
    <div id="searchResults" class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5"></div>

    <section id="topListingsSection" aria-labelledby="topListingsTitle">
        <h2 id="topListingsTitle" class="text-center section-title">Top Listings</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php
            // Fetch properties from the database
            $sql = "SELECT * FROM properties WHERE status = 'listed' ORDER BY created_at DESC LIMIT 8";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo property_card($row);
                }
            } else {
                echo "<p class='text-center'>No listings found.</p>";
            }
            ?>
        </div>
    </section>
</main>


<?php include 'includes/footer.php'; ?>