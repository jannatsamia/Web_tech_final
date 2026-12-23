
<?php
/**
 * TRAVELLER DASHBOARD
 * Uses config.php + database.sql
 * Search and category filtering using PHP (no JavaScript).
 */

require_once __DIR__ . '/config.php';

$me = require_role('traveller');

// ==========================================
// 1. BOOK A DESTINATION
// ==========================================

if (is_post() && post('action') === 'book') {

    csrf_check();

    $destId = (int) post('destination_id');

    // Find destination
    $stmt = $conn->prepare(
        "SELECT id, name, price FROM destinations WHERE id = ?"
    );

    $stmt->bind_param('i', $destId);
    $stmt->execute();

    $dest = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$dest) {

        flash_set('error', 'Destination not found.');

    } else {

        // Insert booking
        $ins = $conn->prepare(
            "INSERT INTO bookings
            (traveller_id, destination_id, amount)
            VALUES (?, ?, ?)"
        );

        $ins->bind_param(
            'iid',
            $me['id'],
            $dest['id'],
            $dest['price']
        );

        $ins->execute();
        $ins->close();

        flash_set(
            'success',
            'You selected ' . $dest['name'] .
            '. Booking request submitted!'
        );
    }

    header(
        'Location: ' .
        url('Traveller dashboard/traveller.php') .
        '#bookings'
    );

    exit;
}


// ==========================================
// 2. SEARCH AND CATEGORY VALIDATION
// ==========================================

// Get search value from URL
$search = trim($_GET['search'] ?? '');

if (!is_string($search)) {
    $search = '';
}

if (strlen($search) > 100) {
    $search = substr($search, 0, 100);
}

// Get selected category
$category = $_GET['category'] ?? 'all';

// Allowed categories
$allowedCategories = [
    'all',
    'Beaches',
    'Hills',
    'Forests',
    'Heritage',
    'Lakes'
];

// Validate category
if (!in_array($category, $allowedCategories, true)) {
    $category = 'all';
}

// Limit search length
if (strlen($search) > 100) {
    $search = substr($search, 0, 100);
}


// ==========================================
// 3. TRENDING DESTINATIONS
// ==========================================

$trending = $conn->query(
    "SELECT *
     FROM destinations
     WHERE is_trending = 1
     ORDER BY id
     LIMIT 3"
)->fetch_all(MYSQLI_ASSOC);


// ==========================================
// 4. POPULAR DESTINATIONS
// PHP SEARCH + CATEGORY FILTERING
// ==========================================

$sql = "
    SELECT *
    FROM destinations
    WHERE is_trending = 0
";

$params = [];
$types = "";

// Search by destination name
if ($search !== '') {

    $sql .= " AND name LIKE ?";

    $params[] = "%" . $search . "%";
    $types .= "s";
}

// Filter by category
if ($category !== 'all') {

    $sql .= " AND category = ?";

    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id";

// Prepare query
$stmt = $conn->prepare($sql);

// Bind parameters
if (!empty($params)) {

    $stmt->bind_param($types, ...$params);

}

// Execute query
$stmt->execute();

$popular = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();


// ==========================================
// 5. MY BOOKINGS
// ==========================================

$stmt = $conn->prepare(
    "SELECT
        b.id,
        b.amount,
        b.status,
        b.created_at,
        d.name AS destination

     FROM bookings b

     JOIN destinations d
        ON d.id = b.destination_id

     WHERE b.traveller_id = ?

     ORDER BY b.id DESC"
);

$stmt->bind_param('i', $me['id']);

$stmt->execute();

$myBookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();


// ==========================================
// 6. TRAVELLER PROFILE
// ==========================================

$stmt = $conn->prepare(
    "SELECT name, email, phone, address
     FROM travellers
     WHERE id = ?"
);

$stmt->bind_param('i', $me['id']);

$stmt->execute();

$profile = $stmt->get_result()->fetch_assoc();

$stmt->close();


// ==========================================
// 7. HELPER VARIABLES
// ==========================================

$firstName = explode(' ', trim($profile['name']))[0];

$img = fn($d) => e(
    $d['image'] ?: DEFAULT_DESTINATION_IMAGE
);


// Booking form
function book_form(array $d, string $label): string
{
    return '<form method="post" action="" style="display:inline">'
         . csrf_field()
         . '<input type="hidden" name="action" value="book">'
         . '<input type="hidden" name="destination_id" value="'
         . (int)$d['id'] . '">'
         . '<button type="submit" class="book-btn">'
         . e($label)
         . '</button>'
         . '</form>';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Traveller Dashboard</title>

    <link rel="stylesheet" href="traveller_style.css">

</head>


<body>


<!-- ======================================
     NAVBAR
======================================= -->

<header class="navbar">

    <h2>🌍 Bhromon Sathi</h2>

    <nav>

        <a href="traveller.php" class="active">
            Discover
        </a>

        <a href="#destinations">
            Live Map
        </a>

        <a href="#bookings">
            My Bookings
        </a>

        <a href="#profile">
            Profile
        </a>

    </nav>


    <div class="header-right">

        <span class="user">
            👤 <?= e($me['name']) ?>
        </span>

        <a href="<?= e(url('logout.php')) ?>"
           class="logout-btn">
            Logout
        </a>

    </div>

</header>



<main class="dashboard">


    <!-- FLASH MESSAGE -->

    <?= flash_html() ?>


    <!-- ======================================
         WELCOME SECTION
    ======================================= -->

    <section class="welcome">

        <p>Assalamu Alaikum,</p>

        <h2>
            Where to next, <?= e($firstName) ?>?
        </h2>


        <!-- PHP SEARCH FORM -->

        <form method="GET"
              action="traveller.php"
              class="search-box">

            <input
                type="text"
                name="search"
                placeholder="Where to next in Bangladesh?"
                value="<?= e($search) ?>"
                maxlength="100"
            >

            <input
                type="hidden"
                name="category"
                value="<?= e($category) ?>"
            >

            <button type="submit">
                Search
            </button>

        </form>

    </section>



    <!-- ======================================
         CATEGORY SECTION
    ======================================= -->

    <section class="categories">

        <h3>Categories</h3>

        <?php

        $categories = [
            'all' => 'All',
            'Beaches' => 'Beaches',
            'Hills' => 'Hills',
            'Forests' => 'Forests',
            'Heritage' => 'Heritage',
            'Lakes' => 'Lakes'
        ];

        ?>

        <?php foreach ($categories as $value => $label): ?>

            <a
                href="?category=<?= urlencode($value) ?>&search=<?= urlencode($search) ?>"
                class="category <?= $category === $value ? 'active' : '' ?>"
            >

                <?= e($label) ?>

            </a>

        <?php endforeach; ?>

    </section>



    <!-- ======================================
         TRENDING DESTINATIONS
    ======================================= -->

    <?php if ($trending): ?>

        <?php
        $big = $trending[0];
        $small = array_slice($trending, 1);
        ?>

        <section>

            <div class="section-title">

                <h3>Trending This Month</h3>

                <a href="#destinations">
                    See all →
                </a>

            </div>


            <div class="trending-grid">


                <!-- BIG TRENDING CARD -->

                <div class="destination-card big-card">

                    <img
                        src="<?= $img($big) ?>"
                        alt="<?= e($big['name']) ?>"
                        class="destination-image"
                    >

                    <span class="tag">
                        🔥 TRENDING
                    </span>


                    <div class="card-info">

                        <h2>
                            <?= e($big['name']) ?>
                        </h2>

                        <p>
                            <?= e(
                                trim(
                                    ($big['description']
                                        ? $big['description'] . ' - '
                                        : '') .
                                    $big['location']
                                )
                            ) ?>
                        </p>

                        <?= book_form($big, 'Book Destination') ?>

                    </div>

                </div>



                <!-- SMALL TRENDING CARDS -->

                <div class="small-trending">

                    <?php foreach ($small as $d): ?>

                        <div class="destination-card">

                            <img
                                src="<?= $img($d) ?>"
                                alt="<?= e($d['name']) ?>"
                                class="destination-image"
                            >

                            <div class="card-info">

                                <h3>
                                    <?= e($d['name']) ?>
                                </h3>

                                <p>
                                    <?= e($d['location']) ?>
                                </p>

                                <?= book_form($d, 'Book Now') ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

    <?php endif; ?>



    <!-- ======================================
         POPULAR DESTINATIONS
    ======================================= -->

    <section id="destinations">

        <div class="section-title">

            <h3>Popular Destinations</h3>

            <a href="traveller.php#destinations">
                View all →
            </a>

        </div>


        <!-- SEARCH RESULT MESSAGE -->

        <?php if ($search !== '' || $category !== 'all'): ?>

            <p>
                Showing results

                <?php if ($search !== ''): ?>

                    for <strong><?= e($search) ?></strong>

                <?php endif; ?>

                <?php if ($category !== 'all'): ?>

                    in <strong><?= e($category) ?></strong>

                <?php endif; ?>

            </p>

            <a href="traveller.php">
                Clear Filters
            </a>

        <?php endif; ?>



        <div class="destination-list">


            <?php if (!empty($popular)): ?>

                <?php foreach ($popular as $d): ?>

                    <div class="popular-card">

                        <img
                            src="<?= $img($d) ?>"
                            alt="<?= e($d['name']) ?>"
                        >


                        <h4>
                            <?= e($d['name']) ?>
                        </h4>


                        <p>
                            <?= e($d['location']) ?>
                        </p>


                        <p>
                            From ৳<?= number_format((float)$d['price']) ?>
                            /trip
                        </p>


                        <?= book_form($d, 'Book Now') ?>

                    </div>

                <?php endforeach; ?>


            <?php else: ?>

                <p class="empty-message">
                    No destinations found.
                    Please try another search or category.
                </p>

            <?php endif; ?>


        </div>

    </section>



    <!-- ======================================
         MY BOOKINGS
    ======================================= -->

    <section id="bookings" class="booking-section">

        <h3>My Bookings</h3>


        <?php if (!$myBookings): ?>

            <p>
                You have not made any bookings yet.
            </p>


        <?php else: ?>


            <table style="width:100%;border-collapse:collapse;margin-top:10px">

                <tr>

                    <th style="text-align:left;padding:8px">
                        Booking
                    </th>

                    <th style="text-align:left;padding:8px">
                        Destination
                    </th>

                    <th style="text-align:left;padding:8px">
                        Date
                    </th>

                    <th style="text-align:left;padding:8px">
                        Amount
                    </th>

                    <th style="text-align:left;padding:8px">
                        Status
                    </th>

                </tr>


                <?php foreach ($myBookings as $b): ?>

                    <tr style="border-top:1px solid #ddd">

                        <td style="padding:8px">
                            #BS<?= 100 + (int)$b['id'] ?>
                        </td>

                        <td style="padding:8px">
                            <?= e($b['destination']) ?>
                        </td>

                        <td style="padding:8px">
                            <?= e(date(
                                'd M Y',
                                strtotime($b['created_at'])
                            )) ?>
                        </td>

                        <td style="padding:8px">
                            ৳<?= number_format((float)$b['amount']) ?>
                        </td>

                        <td style="padding:8px">
                            <?= e(ucfirst($b['status'])) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>


            </table>


        <?php endif; ?>

    </section>



    <!-- ======================================
         PROFILE
    ======================================= -->

    <section id="profile" class="booking-section">

        <h3>Profile</h3>


        <p>
            <strong>
                <?= e($profile['name']) ?>
            </strong>
        </p>


        <p>
            <?= e($profile['email']) ?>
            &middot;
            <?= e($profile['phone']) ?>
        </p>


        <p>
            <?= e($profile['address']) ?>
        </p>

    </section>


</main>


</body>

</html>
