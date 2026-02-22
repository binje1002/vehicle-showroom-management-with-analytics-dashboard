<?php
session_start();
include "config/db.php";

$query = "SELECT * FROM vehicles";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Vehicles | binJe Wheels</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- ===== FILTER UI (INLINE / INTERNAL CSS) ===== -->
    <style>
        .vehicle-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            align-items: center;
            background: #ffffff;
            padding: 18px 22px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            max-width: 900px;
            margin: 0 auto;
        }

        .vehicle-filters input,
        .vehicle-filters select {
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 14px;
            min-width: 180px;
        }
/* ===== FIX FILTER TEXT VISIBILITY ===== */
.vehicle-filters input,
.vehicle-filters select {
    color: #111827;          /* visible dark text */
    background: #ffffff;
}

.vehicle-filters input::placeholder {
    color: #6b7280;          /* visible placeholder */
}

        .vehicle-filters input:focus,
        .vehicle-filters select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37,99,235,0.15);
        }
    </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<?php include "navbar.php"; ?>

<section class="vehicles-page">
    <h2>Available Vehicles</h2>
    <p class="subtitle">Browse our wide range of bikes and scooters</p>

    <!-- ===== FILTER BAR ===== -->
    <div class="vehicle-filters">
        <input type="text" id="searchInput" placeholder="Search vehicle...">

        <select id="typeFilter">
            <option value="all">All Types</option>
            <option value="electric">Electric</option>
            <option value="motorcycle">Motorcycle</option>
            <option value="scooter">Scooter</option>
        </select>

        <select id="priceFilter">
            <option value="default">Sort by Price</option>
            <option value="low">Low → High</option>
            <option value="high">High → Low</option>
        </select>
    </div>

    <br><br>

    <!-- ===== VEHICLE GRID ===== -->
    <div class="vehicle-grid">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="vehicle-card"
                 data-name="<?= strtolower($row['name']); ?>"
                 data-type="<?= strtolower($row['type']); ?>"
                 data-price="<?= $row['price']; ?>">

                <img src="assets/images/<?= htmlspecialchars($row['image']); ?>"
                     alt="<?= htmlspecialchars($row['name']); ?>">

                <h3><?= htmlspecialchars($row['name']); ?></h3>

                <p>
                    <?= htmlspecialchars($row['engine_cc']); ?> •
                    <?= htmlspecialchars($row['type']); ?> •
                    <?= htmlspecialchars($row['mileage']); ?>
                </p>

                <span class="price">₹ <?= number_format($row['price']); ?></span>

                <!-- STOCK STATUS -->
                <?php if ($row['quantity'] > 0): ?>
                    <span class="status active">In Stock</span>
                <?php else: ?>
                    <span class="status inactive">Out of Stock</span>
                <?php endif; ?>

                <!-- ACTIONS -->
                <div class="card-actions">
                    <a href="vehicle_details.php?vehicle_id=<?= $row['vehicle_id']; ?>"
                       class="btn secondary">
                        View Details
                    </a>

                    <?php if ($row['quantity'] > 0): ?>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer'): ?>
                            <a href="booking.php?vehicle_id=<?= $row['vehicle_id']; ?>"
                               class="btn primary">
                                Book Now
                            </a>
                        <?php else: ?>
                            <a href="auth/login.php"
                               class="btn primary">
                                Login to Book
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn primary" disabled
                                style="opacity:0.6;cursor:not-allowed;">
                            Out of Stock
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<footer>
    © 2025 binJe Wheels — Vehicle Catalogue
</footer>

<!-- ===== FILTER + SORT SCRIPT ===== -->
<script>
const searchInput = document.getElementById("searchInput");
const typeFilter = document.getElementById("typeFilter");
const priceFilter = document.getElementById("priceFilter");
const grid = document.querySelector(".vehicle-grid");

function filterVehicles() {
    const search = searchInput.value.toLowerCase();
    const type = typeFilter.value;

    document.querySelectorAll(".vehicle-card").forEach(card => {
        const name = card.dataset.name;
        const vType = card.dataset.type;

        const visible =
            name.includes(search) &&
            (type === "all" || vType === type);

        card.style.display = visible ? "block" : "none";
    });
}

function sortVehicles() {
    const cards = Array.from(document.querySelectorAll(".vehicle-card"));
    if (priceFilter.value === "default") return;

    cards.sort((a, b) => {
        const pa = +a.dataset.price;
        const pb = +b.dataset.price;
        return priceFilter.value === "low" ? pa - pb : pb - pa;
    });

    cards.forEach(card => grid.appendChild(card));
}

searchInput.addEventListener("input", filterVehicles);
typeFilter.addEventListener("change", filterVehicles);
priceFilter.addEventListener("change", sortVehicles);
</script>

</body>
</html>
