<?php
session_start();
require_once __DIR__ . "/config.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "Traveller") {
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION["user_id"];
$fullName = $_SESSION["full_name"];
$nameParts = explode(" ", $fullName);
$firstName = $nameParts[0];

$bookingErr = "";
$message = "";

if (isset($_GET["msg"]) && $_GET["msg"] === "booked") {
    $message = "Your booking request has been submitted.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["book"])) {

    $place = trim($_POST["place"] ?? "");

    if ($place === "") {
        $bookingErr = "Please select a destination.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM destinations WHERE name = ?");
        $stmt->bind_param("s", $place);
        $stmt->execute();
        $destination = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$destination) {
            $bookingErr = "This destination does not exist.";
        } else {
            $stmt = $conn->prepare("SELECT id FROM bookings WHERE user_id = ? AND place = ? AND status = 'Pending'");
            $stmt->bind_param("is", $userId, $place);
            $stmt->execute();
            $oldBooking = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($oldBooking) {
                $bookingErr = "You already have a pending booking for " . $place . ".";
            }
        }
    }

    if ($bookingErr === "") {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, place) VALUES (?, ?)");
        $stmt->bind_param("is", $userId, $place);
        $stmt->execute();
        $stmt->close();

        header("Location: traveller.php?msg=booked#bookings");
        exit();
    }
}

$destinations = $conn->query("SELECT name, location, category, price, image FROM destinations ORDER BY id");

$stmt = $conn->prepare("SELECT place, status, booked_at FROM bookings WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$bookings = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveller Dashboard</title>
    <link rel="stylesheet" href="traveller_style.css">
</head>

<body>

    <header class="navbar">

        <h2>🌍 Bhromon Sathi</h2>

        <nav>
            <a href="traveller.php" class="active">Discover</a>
            <a href="#destinations">Live Map</a>
            <a href="#bookings">My Bookings</a>
            <a href="../logout.php">Log out</a>
        </nav>

        <span class="user">👤 <?php echo htmlspecialchars($fullName); ?></span>

    </header>


    <main class="dashboard">

        <section class="welcome">

            <p>Assalamu Alaikum,</p>
            <h2>Where to next, <?php echo htmlspecialchars($firstName); ?>?</h2>

            <div class="search-box">
                <input type="text" id="searchInput"
                placeholder="Where to next in Bangladesh?">

                <button id="searchBtn">Search</button>
            </div>

        </section>


        <section class="categories">

            <h3>Categories</h3>

            <button class="category active" data-category="all">All</button>
            <button class="category" data-category="Beaches">Beaches</button>
            <button class="category" data-category="Hills">Hills</button>
            <button class="category" data-category="Forests">Forests</button>
            <button class="category" data-category="Heritage">Heritage</button>
            <button class="category" data-category="Lakes">Lakes</button>

        </section>


        <section>

            <div class="section-title">
                <h3>Trending This Month</h3>
                <a href="#destinations">See all →</a>
            </div>

            <div class="trending-grid">

                <div class="destination-card big-card">
                   <img src="Coxbazar.jpg" alt="Cox's Bazar" class="destination-image">
                    <span class="tag">🔥 TRENDING</span>

                    <div class="card-info">
                        <h2>Cox's Bazar</h2>
                        <p>World's longest sandy beach - Chattogram Division</p>
                        <form method="post" action="traveller.php#bookings">
                            <input type="hidden" name="place" value="Cox's Bazar">
                            <button type="submit" name="book" class="book-btn">Book Destination</button>
                        </form>
                    </div>

                </div>


                <div class="small-trending">
                    <div class="destination-card">
                          <img src="sreemangal.jpg" alt="Sreemangal" class="destination-image">

                          <div class="card-info">
                            <h3>Sreemangal</h3>
                            <p>Tea Capital - Sylhet</p>
                            <form method="post" action="traveller.php#bookings">
                                <input type="hidden" name="place" value="Sreemangal">
                                <button type="submit" name="book" class="book-btn">Book Now</button>
                            </form>
                          </div>
                    </div>

                    <div class="destination-card">
                        <img src="shundorban.jpg" alt="Sundarbans" class="destination-image">
                        <div class="card-info">
                            <h3>Sundarbans</h3>
                            <p>Mangrove Forest - Khulna</p>
                            <form method="post" action="traveller.php#bookings">
                                <input type="hidden" name="place" value="Sundarbans">
                                <button type="submit" name="book" class="book-btn">Book Now</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </section>


        <section id="destinations">

            <div class="section-title">
                <h3>Popular Destinations</h3>
                <a href="#destinations">View all →</a>
            </div>


            <div class="destination-list">

                <?php while ($row = $destinations->fetch_assoc()): ?>
                <div class="popular-card" data-category="<?php echo htmlspecialchars($row["category"]); ?>">

                    <img src="<?php echo htmlspecialchars($row["image"]); ?>">

                    <h4><?php echo htmlspecialchars($row["name"]); ?></h4>
                    <p><?php echo htmlspecialchars($row["location"]); ?></p>
                    <p>From ৳<?php echo number_format($row["price"]); ?> /trip</p>

                    <form method="post" action="traveller.php#bookings">
                        <input type="hidden" name="place" value="<?php echo htmlspecialchars($row["name"]); ?>">
                        <button type="submit" name="book" class="book-btn">Book Now</button>
                    </form>

                </div>
                <?php endwhile; ?>

            </div>

            <p id="noResults" class="empty-message"></p>

        </section>


        <section id="bookings" class="booking-section">

            <h3>My Bookings</h3>

            <?php if ($message !== ""): ?>
                <p class="success-message"><?php echo $message; ?></p>
            <?php endif; ?>

            <?php if ($bookingErr !== ""): ?>
                <p class="error-message"><?php echo htmlspecialchars($bookingErr); ?></p>
            <?php endif; ?>

            <?php if ($bookings->num_rows === 0): ?>
                <p id="bookingMessage">You have not made any bookings yet.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Destination</th>
                            <th>Booked On</th>
                            <th>Status</th>
                        </tr>
                        <?php while ($booking = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking["place"]); ?></td>
                            <td><?php echo date("d M Y", strtotime($booking["booked_at"])); ?></td>
                            <td><span class="status pending"><?php echo htmlspecialchars($booking["status"]); ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
            <?php endif; ?>

        </section>

    </main>

    <script src="traveller_script.js"></script>

</body>
</html>
