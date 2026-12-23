<?php require_once "../controller/adminController.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="admin-dashboard.css">
</head>

<body>

    <header class="navbar">

        <h2>🌍 Bhromon Sathi</h2>

        <nav>
            <a href="admin-dashboard.php" class="active">Dashboard</a>
            <a href="#travellers">Travellers</a>
            <a href="#manageDestinations">Destinations</a>
            <a href="#manageBookings">Bookings</a>
        </nav>

        <div class="header-right">
            <span class="user">👤 <?php echo htmlspecialchars($adminName); ?></span>
            <a href="login.php?action=logout" class="logout-btn">Logout</a>
        </div>

    </header>


    <main class="dashboard">

        <section class="welcome">

            <p>Welcome Back, Administrator</p>
            <h2>Admin Dashboard</h2>

            <p>Manage your travel platform from one place.</p>

        </section>

        <div id="messages">
        <?php if ($message !== ""): ?>
            <p class="success-message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if ($errorMessage !== ""): ?>
            <p class="error-message"><?php echo htmlspecialchars($errorMessage); ?></p>
        <?php endif; ?>
        </div>



        <section class="stats-grid">

            <div class="stat-card">
                <h3>Total Travellers</h3>
                <h1><?php echo count($travellers); ?></h1>
                <p>Registered users</p>
            </div>

            <div class="stat-card">
                <h3>Total Bookings</h3>
                <h1 id="totalBookings"><?php echo count($bookings); ?></h1>
                <p>All reservations</p>
            </div>

            <div class="stat-card">
                <h3>Destinations</h3>
                <h1 id="totalDestinations"><?php echo count($destinations); ?></h1>
                <p>Available destinations</p>
            </div>

            <div class="stat-card">
                <h3>Pending Bookings</h3>
                <h1 id="pendingBookings"><?php echo $pendingCount; ?></h1>
                <p>Need confirmation</p>
            </div>

        </section>


        <section id="manageBookings">

            <div class="section-title">
                <h3>Recent Bookings</h3>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Traveller</th>
                            <th>Destination</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="bookingTable">

                        <?php if (count($bookings) === 0): ?>
                        <tr><td colspan="7">No bookings yet.</td></tr>
                        <?php endif; ?>

                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td>#BS<?php echo 100 + $booking["id"]; ?></td>
                            <td><?php echo htmlspecialchars($booking["full_name"]); ?></td>
                            <td><?php echo htmlspecialchars($booking["place"]); ?></td>
                            <td><?php echo date("d M Y", strtotime($booking["booked_at"])); ?></td>
                            <td>৳<?php echo number_format($booking["amount"]); ?></td>
                            <?php if ($booking["status"] === "Approved"): ?>
                            <td><span class="status approved">Approved</span></td>
                            <td><button class="approve-btn" disabled>Approved</button></td>
                            <?php else: ?>
                            <td><span class="status pending">Pending</span></td>
                            <td>
                                <form method="post" action="admin-dashboard.php#manageBookings" class="approve-form" data-ajax="#messages,.stats-grid,#bookingTable">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?php echo (int) $booking["id"]; ?>">
                                    <button type="submit" class="approve-btn">Approve</button>
                                </form>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <section id="manageDestinations">

            <div class="section-title">
                <h3>Manage Destinations</h3>
            </div>

            <form id="destinationForm" class="add-destination" method="post" action="admin-dashboard.php#manageDestinations" novalidate>

                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="action" value="add_destination">

                <div class="field">
                    <input type="text" id="destinationName" name="destinationName"
                    placeholder="Enter destination name" value="<?php echo htmlspecialchars($destName); ?>">
                    <span class="error" id="destinationNameError"><?php echo $destNameErr; ?></span>
                </div>

                <div class="field">
                    <input type="text" id="destinationLocation" name="destinationLocation"
                    placeholder="Enter location" value="<?php echo htmlspecialchars($destLocation); ?>">
                    <span class="error" id="destinationLocationError"><?php echo $destLocationErr; ?></span>
                </div>

                <div class="field">
                    <select id="destinationCategory" name="destinationCategory">
                        <option value="">Select category</option>
                        <?php foreach (["Beaches", "Hills", "Forests", "Heritage", "Lakes"] as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php if ($destCategory === $cat) echo "selected"; ?>><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error" id="destinationCategoryError"><?php echo $destCategoryErr; ?></span>
                </div>

                <div class="field">
                    <input type="text" id="destinationPrice" name="destinationPrice"
                    placeholder="Price per trip (Taka)" value="<?php echo htmlspecialchars($destPrice); ?>">
                    <span class="error" id="destinationPriceError"><?php echo $destPriceErr; ?></span>
                </div>

                <button type="submit" id="addDestination">Add Destination</button>

            </form>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Destination</th>
                            <th>Location</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="destinationTable">

                        <?php foreach ($destinations as $destination): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($destination["name"]); ?></td>
                            <td><?php echo htmlspecialchars($destination["location"]); ?></td>
                            <td><?php echo htmlspecialchars($destination["category"]); ?></td>
                            <td>৳<?php echo number_format($destination["price"]); ?></td>
                            <td>
                                <form method="post" action="admin-dashboard.php#manageDestinations" class="delete-form" data-ajax="#messages,.stats-grid,#destinationTable" data-confirm="Are you sure you want to delete this destination?">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                    <input type="hidden" name="action" value="delete_destination">
                                    <input type="hidden" name="id" value="<?php echo (int) $destination["id"]; ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <section id="travellers">

            <div class="section-title">
                <h3>Traveller Management</h3>
            </div>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Traveller ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($travellers as $traveller): ?>
                        <tr>
                            <td>TR<?php echo str_pad($traveller["id"], 3, "0", STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($traveller["full_name"]); ?></td>
                            <td><?php echo htmlspecialchars($traveller["email"]); ?></td>
                            <td><?php echo htmlspecialchars($traveller["phone"]); ?></td>
                            <td><?php echo date("d M Y", strtotime($traveller["created_at"])); ?></td>
                            <td><span class="status approved">Active</span></td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <script src="admin-dashboard.js"></script>

<script src="ajax.js"></script>
</body>
</html>
