<?php
/** ADMIN DASHBOARD - uses config.php + database.sql in this folder */
require_once __DIR__ . '/config.php';
$me = require_role('admin');

$self = url('admin dashboard/admin.php');

// ---- actions (all POST + CSRF) ----
if (is_post()) {
    csrf_check();
    $action = post('action');

    if ($action === 'approve') {
        $id = (int)post('booking_id');
        $stmt = $conn->prepare("UPDATE bookings SET status = 'approved' WHERE id = ? AND status = 'pending'");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash_set($stmt->affected_rows ? 'success' : 'error',
                  $stmt->affected_rows ? 'Booking approved successfully!' : 'This booking is already approved.');
        $stmt->close();
        header('Location: ' . $self . '#manageBookings');
        exit;
    }

    if ($action === 'add_destination') {
        $name     = post('destinationName');
        $location = post('destinationLocation');
        $category = post('destinationCategory');
        $price    = post('destinationPrice');

        if ($name === '' || $location === '') {
            flash_set('error', 'Please enter destination name and location.');
        } elseif (!in_array($category, DESTINATION_CATEGORIES, true)) {
            flash_set('error', 'Please choose a category.');
        } elseif ($price !== '' && !preg_match('/^\d{1,8}$/', $price)) {
            flash_set('error', 'Price must be a number.');
        } else {
            $priceVal = $price === '' ? 0 : (int)$price;
            try {
                $stmt = $conn->prepare("INSERT INTO destinations (name, location, category, price) VALUES (?, ?, ?, ?)");
                $stmt->bind_param('sssd', $name, $location, $category, $priceVal);
                $stmt->execute();
                $stmt->close();
                flash_set('success', 'Destination added successfully!');
            } catch (mysqli_sql_exception $ex) {
                flash_set('error', $ex->getCode() === 1062 ? 'This destination already exists.' : 'Could not add destination.');
            }
        }
        header('Location: ' . $self . '#manageDestinations');
        exit;
    }

    if ($action === 'delete_destination') {
        $id = (int)post('destination_id');
        try {
            $stmt = $conn->prepare("DELETE FROM destinations WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            flash_set('success', 'Destination deleted successfully!');
        } catch (mysqli_sql_exception $ex) {
            // foreign key: this destination already has bookings
            flash_set('error', 'This destination has bookings, so it cannot be deleted.');
        }
        header('Location: ' . $self . '#manageDestinations');
        exit;
    }
}

// ---- numbers + tables ----
$count = fn(string $sql) => (int)$conn->query($sql)->fetch_row()[0];
$totalTravellers    = $count("SELECT COUNT(*) FROM travellers");
$totalBookings      = $count("SELECT COUNT(*) FROM bookings");
$totalDestinations  = $count("SELECT COUNT(*) FROM destinations");
$pendingBookings    = $count("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");

$bookings = $conn->query(
    "SELECT b.id, b.amount, b.status, b.created_at, t.name AS traveller, d.name AS destination
     FROM bookings b
     JOIN travellers t ON t.id = b.traveller_id
     JOIN destinations d ON d.id = b.destination_id
     ORDER BY b.id DESC LIMIT 50"
)->fetch_all(MYSQLI_ASSOC);

$destinations = $conn->query("SELECT id, name, location FROM destinations ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$travellers   = $conn->query("SELECT id, name, email, status FROM travellers ORDER BY id DESC LIMIT 100")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="admin_style.css">
    <style>
        form.inline { display: inline; margin: 0; }
        .add-destination { flex-wrap: wrap; }
        .add-destination select { padding: 8px; border-radius: 6px; border: 1px solid #ccc; }
    </style>
</head>

<body>

    <header class="navbar">

        <h2>🌍 Bhromon Sathi</h2>

        <nav>
            <a href="admin.php" class="active">Dashboard</a>
            <a href="#travellers">Travellers</a>
            <a href="#manageDestinations">Destinations</a>
            <a href="#manageBookings">Bookings</a>
        </nav>

        <div class="header-right">
            <span class="user">👤 <?= e($me['name']) ?></span>
            <a href="<?= e(url('logout.php')) ?>" class="logout-btn">Logout</a>
        </div>

    </header>


    <main class="dashboard">

        <?= flash_html() ?>

        <section class="welcome">

            <p>Welcome Back, Administrator</p>
            <h2>Admin Dashboard</h2>

            <p>Manage your travel platform from one place.</p>

        </section>


        <section class="stats-grid">

            <div class="stat-card">
                <h3>Total Travellers</h3>
                <h1><?= number_format($totalTravellers) ?></h1>
                <p>Registered users</p>
            </div>

            <div class="stat-card">
                <h3>Total Bookings</h3>
                <h1 id="totalBookings"><?= number_format($totalBookings) ?></h1>
                <p>All reservations</p>
            </div>

            <div class="stat-card">
                <h3>Destinations</h3>
                <h1 id="totalDestinations"><?= number_format($totalDestinations) ?></h1>
                <p>Available destinations</p>
            </div>

            <div class="stat-card">
                <h3>Pending Bookings</h3>
                <h1 id="pendingBookings"><?= number_format($pendingBookings) ?></h1>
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
                        <?php if (!$bookings): ?>
                            <tr><td colspan="7">No bookings yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($bookings as $b): $approved = $b['status'] === 'approved'; ?>
                        <tr>
                            <td>#BS<?= 100 + (int)$b['id'] ?></td>
                            <td><?= e($b['traveller']) ?></td>
                            <td><?= e($b['destination']) ?></td>
                            <td><?= e(date('d M Y', strtotime($b['created_at']))) ?></td>
                            <td>৳<?= number_format((float)$b['amount']) ?></td>
                            <td><span class="status <?= $approved ? 'approved' : 'pending' ?>"><?= e(ucfirst($b['status'])) ?></span></td>
                            <td>
                                <form method="post" action="" class="inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                    <button type="submit" class="approve-btn" <?= $approved ? 'disabled' : '' ?>><?= $approved ? 'Approved' : 'Approve' ?></button>
                                </form>
                            </td>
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

            <form method="post" action="" class="add-destination" id="addDestinationForm">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_destination">

                <input type="text" id="destinationName" name="destinationName"
                placeholder="Enter destination name">

                <input type="text" id="destinationLocation" name="destinationLocation"
                placeholder="Enter location">

                <select name="destinationCategory" id="destinationCategory">
                    <?php foreach (DESTINATION_CATEGORIES as $c): ?>
                        <option value="<?= e($c) ?>"><?= e($c) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" id="destinationPrice" name="destinationPrice" placeholder="Price (optional)">

                <button type="submit" id="addDestination">Add Destination</button>

            </form>

            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>Destination</th>
                            <th>Location</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody id="destinationTable">
                        <?php foreach ($destinations as $d): ?>
                        <tr>
                            <td><?= e($d['name']) ?></td>
                            <td><?= e($d['location']) ?></td>
                            <td>
                                <form method="post" action="" class="inline delete-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_destination">
                                    <input type="hidden" name="destination_id" value="<?= (int)$d['id'] ?>">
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
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!$travellers): ?>
                            <tr><td colspan="4">No travellers registered yet.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($travellers as $t): ?>
                        <tr>
                            <td>TR<?= str_pad((string)$t['id'], 3, '0', STR_PAD_LEFT) ?></td>
                            <td><?= e($t['name']) ?></td>
                            <td><?= e($t['email']) ?></td>
                            <td><span class="status approved"><?= e(ucfirst($t['status'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <script src="admin_script.js"></script>

</body>
</html>
