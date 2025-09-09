<?php include 'includes/header.php'; ?>

<section id="hero">
    <div class="hero-content container">
        <h1>Find Your Next Perfect Place To Live</h1>
        <p>We provide a complete service for the sale, purchase, or rental of real estate.</p>
        <form id="searchForm" class="row g-3 justify-content-center align-items-center" role="search" method="POST">
            <div class="col-md-3">
                <input type="search" name="location" placeholder="Enter City (e.g., Dhaka)" class="form-control form-control-lg" />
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
            $sql = "SELECT * FROM properties ORDER BY created_at DESC LIMIT 8";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <div class="col">
                        <div class="listing-card">
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <button class="btn btn-light btn-favorite" data-property-id="<?php echo $row['id']; ?>" style="position: absolute; top: 10px; right: 10px;">
                                <i class="bi bi-heart"></i>
                            </button>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
                                <p class="card-text text-muted"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($row['address']); ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="price mb-0">৳<?php echo number_format($row['price']); ?>/mo</p>
                                    <a href="property_details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Details</a>
                                </div>
                                <hr>
                                <div class="features">
                                    <span><i class="bi bi-heptagon-fill"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                                    <span><i class="bi bi-heptagon-fill"></i> <?php echo $row['bathrooms']; ?> Baths</span>
                                    <span><i class="bi bi-heptagon-fill"></i> <?php echo $row['area_sqft']; ?> sqft</span>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No listings found.</p>";
            }
            ?>
        </div>
    </section>
</main>


<?php include 'includes/footer.php'; ?>