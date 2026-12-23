<?php require_once "../controller/travellerController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Traveller Dashboard</title>
    <link rel="stylesheet" href="traveller-dashboard.css">
</head>

<body>

    <header class="navbar">

        <h2>🌍 Bhromon Sathi</h2>

        <nav>
            <a href="traveller-dashboard.php" class="active">Discover</a>
            <a href="#destinations">Live Map</a>
            <a href="#bookings">My Bookings</a>
        </nav>

        <div class="header-right">
            <span class="user">👤 <?php echo htmlspecialchars($fullName); ?></span>
            <a href="login.php?action=logout" class="logout-btn">Logout</a>
        </div>

    </header>


    <main class="dashboard">

        <section class="welcome">

            <p>Assalamu Alaikum,</p>
            <h2>Where to next, <?php echo htmlspecialchars($firstName); ?>?</h2>

            <form class="search-box" method="get" action="traveller-dashboard.php#destinations" data-ajax=".categories,#destinationList,#noResults">
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <input type="text" id="searchInput" name="search"
                placeholder="Where to next in Bangladesh?" value="<?php echo htmlspecialchars($search); ?>">

                <button type="submit" id="searchBtn">Search</button>
            </form>

        </section>


        <section class="categories">

            <h3>Categories</h3>

            <form method="get" action="traveller-dashboard.php#destinations" data-ajax=".categories,#destinationList,#noResults">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">

                <?php foreach ($categories as $item): ?>
                <button type="submit" name="category" value="<?php echo $item; ?>" class="category<?php if ($category === $item) echo " active"; ?>"><?php echo $item === "all" ? "All" : $item; ?></button>
                <?php endforeach; ?>
            </form>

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
                        <form method="post" action="traveller-dashboard.php#bookings">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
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
                            <form method="post" action="traveller-dashboard.php#bookings">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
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
                            <form method="post" action="traveller-dashboard.php#bookings">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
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


            <div class="destination-list" id="destinationList">

                <?php foreach ($destinations as $row): ?>
                <div class="popular-card" data-category="<?php echo htmlspecialchars($row["category"]); ?>">

                    <img src="<?php echo htmlspecialchars($row["image"] !== "" ? $row["image"] : "Coxbazar.jpg"); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>">

                    <h4><?php echo htmlspecialchars($row["name"]); ?></h4>
                    <p><?php echo htmlspecialchars($row["location"]); ?></p>
                    <p>From ৳<?php echo number_format($row["price"]); ?> /trip</p>

                    <form method="post" action="traveller-dashboard.php#bookings">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="place" value="<?php echo htmlspecialchars($row["name"]); ?>">
                        <button type="submit" name="book" class="book-btn">Book Now</button>
                    </form>

                </div>
                <?php endforeach; ?>

            </div>

            <p id="noResults" class="empty-message"><?php if (count($destinations) === 0) echo "No destinations found."; ?></p>

        </section>


        <section id="bookings" class="booking-section">

            <h3>My Bookings</h3>

            <?php if ($message !== ""): ?>
                <p class="success-message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <?php if ($bookingErr !== ""): ?>
                <p class="error-message"><?php echo htmlspecialchars($bookingErr); ?></p>
            <?php endif; ?>

            <?php if (count($bookings) === 0): ?>
                <p id="bookingMessage">You have not made any bookings yet.</p>
            <?php else: ?>
                <div class="table-container">
                    <table>
                        <tr>
                            <th>Destination</th>
                            <th>Amount</th>
                            <th>Booked On</th>
                            <th>Status</th>
                        </tr>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking["place"]); ?></td>
                            <td>৳<?php echo number_format($booking["amount"]); ?></td>
                            <td><?php echo date("d M Y", strtotime($booking["booked_at"])); ?></td>
                            <td><span class="status <?php echo $booking["status"] === "Approved" ? "approved" : "pending"; ?>"><?php echo htmlspecialchars($booking["status"]); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>

        </section>

    </main>


<script src="ajax.js"></script>
</body>
</html>
