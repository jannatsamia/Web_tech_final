<?php
/** HOTEL DASHBOARD - uses config.php + database.sql in this folder */
require_once __DIR__ . '/config.php';
$me      = require_role('hotel');
$hotelId = (int)$me['id'];
$self    = url('hotel dashboard/hotel-dashboard.php');

$facilityOptions = ['AC', 'WiFi', 'Breakfast', 'Sea View'];
$roomErrors = [];
$profileErrors = [];

if (is_post()) {
    csrf_check();
    $action = post('action');

    // ---------- add room ----------
    if ($action === 'add_room') {
        $roomName   = post('roomName');
        $roomType   = post('roomType');
        $price      = post('price');
        $guests     = post('guests');
        $available  = post('available');
        $description = post('description');
        $facilities = array_values(array_intersect($facilityOptions, (array)($_POST['facility'] ?? [])));

        if ($roomName === '') {
            $roomErrors['roomName'] = 'Room name is required.';
        } elseif (!preg_match('/^[A-Za-z ]+$/', $roomName)) {
            $roomErrors['roomName'] = 'Only letters and spaces are allowed.';
        }

        if ($roomType === '' || !in_array($roomType, ROOM_TYPES, true)) {
            $roomErrors['roomType'] = 'Please select a room type.';
        }

        if ($price === '') {
            $roomErrors['price'] = 'Price is required.';
        } elseif (!preg_match('/^[0-9]+$/', $price)) {
            $roomErrors['price'] = 'Price must be a number.';
        } elseif ((int)$price < ROOM_PRICE_MIN || (int)$price > ROOM_PRICE_MAX) {
            $roomErrors['price'] = 'Price must be between ' . ROOM_PRICE_MIN . ' and ' . ROOM_PRICE_MAX . '.';
        }

        if ($guests === '') {
            $roomErrors['guests'] = 'Max guests is required.';
        } elseif (!preg_match('/^[1-6]$/', $guests)) {
            $roomErrors['guests'] = 'Guests must be a number from 1 to 6.';
        }

        if ($available === '') {
            $roomErrors['available'] = 'Available rooms is required.';
        } elseif (!preg_match('/^[0-9]{1,5}$/', $available)) {
            $roomErrors['available'] = 'Available rooms must be a number.';
        }

        if (!$facilities) {
            $roomErrors['facility'] = 'Select at least one facility.';
        }

        if ($description === '') {
            $roomErrors['description'] = 'Description is required.';
        } elseif (str_len($description) < 10) {
            $roomErrors['description'] = 'Description must be at least 10 characters.';
        }

        if (!$roomErrors) {
            $priceVal = (int)$price;
            $guestVal = (int)$guests;
            $availVal = (int)$available;
            $facText  = implode(',', $facilities);
            $stmt = $conn->prepare(
                "INSERT INTO rooms (hotel_id, name, type, price, max_guests, available, facilities, description)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('issiiiss', $hotelId, $roomName, $roomType, $priceVal, $guestVal, $availVal, $facText, $description);
            $stmt->execute();
            $stmt->close();
            flash_set('success', 'Room added successfully!');
            header('Location: ' . $self . '#rooms');
            exit;
        }
    }

    // ---------- save hotel profile ----------
    if ($action === 'save_profile') {
        $hName    = post('hotelName');
        $hEmail   = strtolower(post('hotelEmail'));
        $hPhone   = post('hotelPhone');
        $hAddress = post('hotelAddress');

        if ($hName === '') {
            $profileErrors['hotelName'] = 'Hotel name is required.';
        } elseif (str_len($hName) < 3) {
            $profileErrors['hotelName'] = 'Hotel name must be at least 3 characters.';
        }

        if ($hEmail === '') {
            $profileErrors['hotelEmail'] = 'Email is required.';
        } elseif (!valid_email($hEmail)) {
            $profileErrors['hotelEmail'] = 'Invalid email address.';
        } else {
            $chk = $conn->prepare("SELECT 1 FROM hotels WHERE email = ? AND id <> ? LIMIT 1");
            $chk->bind_param('si', $hEmail, $hotelId);
            $chk->execute();
            if ($chk->get_result()->num_rows) {
                $profileErrors['hotelEmail'] = 'This email is used by another hotel.';
            }
            $chk->close();
        }

        if ($hPhone === '') {
            $profileErrors['hotelPhone'] = 'Phone number is required.';
        } elseif (!preg_match('/^01[0-9]{9}$/', $hPhone)) {
            $profileErrors['hotelPhone'] = 'Phone must be 11 digits and start with 01.';
        }

        if ($hAddress === '') {
            $profileErrors['hotelAddress'] = 'Address is required.';
        } elseif (str_len($hAddress) < 10) {
            $profileErrors['hotelAddress'] = 'Address must be at least 10 characters.';
        }

        if (!$profileErrors) {
            $stmt = $conn->prepare("UPDATE hotels SET name = ?, email = ?, phone = ?, address = ? WHERE id = ?");
            $stmt->bind_param('ssssi', $hName, $hEmail, $hPhone, $hAddress, $hotelId);
            $stmt->execute();
            $stmt->close();
            $_SESSION['auth']['name'] = $hName;
            flash_set('success', 'Hotel profile saved successfully!');
            header('Location: ' . $self . '#profile');
            exit;
        }
    }

    // ---------- confirm a booking ----------
    if ($action === 'confirm_booking') {
        $bid = (int)post('booking_id');
        $stmt = $conn->prepare("UPDATE room_bookings SET status = 'confirmed' WHERE id = ? AND hotel_id = ? AND status = 'pending'");
        $stmt->bind_param('ii', $bid, $hotelId);
        $stmt->execute();
        $stmt->close();
        flash_set('success', 'Booking confirmed.');
        header('Location: ' . $self . '#bookings');
        exit;
    }
}

// ---------- data ----------
$stmt = $conn->prepare("SELECT name, hotel_code, email, phone, address FROM hotels WHERE id = ?");
$stmt->bind_param('i', $hotelId);
$stmt->execute();
$hotel = $stmt->get_result()->fetch_assoc();
$stmt->close();

function one_value(mysqli $conn, string $sql, int $hotelId): float
{
    $s = $conn->prepare($sql);
    $s->bind_param('i', $hotelId);
    $s->execute();
    $v = $s->get_result()->fetch_row()[0];
    $s->close();
    return (float)$v;
}
$totalRooms    = (int)one_value($conn, "SELECT COALESCE(SUM(available),0) FROM rooms WHERE hotel_id = ?", $hotelId);
$totalBookings = (int)one_value($conn, "SELECT COUNT(*) FROM room_bookings WHERE hotel_id = ?", $hotelId);
$pending       = (int)one_value($conn, "SELECT COUNT(*) FROM room_bookings WHERE hotel_id = ? AND status = 'pending'", $hotelId);
$income        = one_value($conn,
    "SELECT COALESCE(SUM(total_amount),0) FROM room_bookings
     WHERE hotel_id = ? AND status = 'confirmed'
       AND YEAR(check_in) = YEAR(CURDATE()) AND MONTH(check_in) = MONTH(CURDATE())", $hotelId);

$stmt = $conn->prepare(
    "SELECT rb.id, rb.guest_name, rb.check_in, rb.nights, rb.status, r.name AS room_name
     FROM room_bookings rb JOIN rooms r ON r.id = rb.room_id
     WHERE rb.hotel_id = ? ORDER BY rb.id DESC LIMIT 50"
);
$stmt->bind_param('i', $hotelId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$stmt = $conn->prepare("SELECT name, type, price, max_guests, available FROM rooms WHERE hotel_id = ? ORDER BY id");
$stmt->bind_param('i', $hotelId);
$stmt->execute();
$rooms = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$postedFacilities = (array)($_POST['facility'] ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Dashboard - Bhromon Sathi</title>
  <link rel="stylesheet" href="hotel-dashboard.css">
  <style>.inline{display:inline;margin:0}</style>
</head>
<body>

  <header class="topbar">
    <h1 class="logo">Bhromon Sathi</h1>
    <div class="topbar-right">
      <span><?= e($hotel['name']) ?> (<?= e($hotel['hotel_code']) ?>)</span>
      <a href="<?= e(url('logout.php')) ?>" class="logout">Log out</a>
    </div>
  </header>

  <div class="main">

    <nav class="sidebar">
      <a href="#overview">Overview</a>
      <a href="#bookings">Bookings</a>
      <a href="#rooms">My Rooms</a>
      <a href="#addRoom">Add Room</a>
      <a href="#profile">Hotel Profile</a>
    </nav>

    <div class="content">

      <?= flash_html() ?>

      <section id="overview">
        <h2>Welcome, Hotel Manager</h2>
        <div class="cards">
          <div class="card">
            <p>Total Rooms</p>
            <h3><?= $totalRooms ?></h3>
          </div>
          <div class="card">
            <p>Total Bookings</p>
            <h3><?= $totalBookings ?></h3>
          </div>
          <div class="card">
            <p>Pending</p>
            <h3><?= $pending ?></h3>
          </div>
          <div class="card">
            <p>This Month Income</p>
            <h3>৳ <?= number_format($income) ?></h3>
          </div>
        </div>
      </section>

      <section id="bookings">
        <h2>Recent Bookings</h2>
        <table>
          <tr>
            <th>Guest</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Nights</th>
            <th>Status</th>
          </tr>
          <?php if (!$bookings): ?>
            <tr><td colspan="5">No bookings yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td><?= e($b['guest_name']) ?></td>
            <td><?= e($b['room_name']) ?></td>
            <td><?= e(date('d M Y', strtotime($b['check_in']))) ?></td>
            <td><?= (int)$b['nights'] ?></td>
            <td>
              <span class="status <?= $b['status'] === 'confirmed' ? 'confirmed' : 'pending' ?>"><?= e(ucfirst($b['status'])) ?></span>
              <?php if ($b['status'] === 'pending'): ?>
                <form method="post" action="" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="confirm_booking">
                  <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                  <button type="submit">Confirm</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </section>

      <section id="rooms">
        <h2>My Rooms</h2>
        <table id="roomTable">
          <tr>
            <th>Room Name</th>
            <th>Type</th>
            <th>Price / Night</th>
            <th>Guests</th>
            <th>Available</th>
          </tr>
          <?php if (!$rooms): ?>
            <tr><td colspan="5">No rooms added yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($rooms as $r): ?>
          <tr>
            <td><?= e($r['name']) ?></td>
            <td><?= e($r['type']) ?></td>
            <td>৳ <?= number_format((float)$r['price']) ?></td>
            <td><?= (int)$r['max_guests'] ?></td>
            <td><?= (int)$r['available'] ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </section>

      <section id="addRoom">
        <h2>Add New Room</h2>
        <form id="roomForm" class="box" method="post" action="#addRoom" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_room">

          <div class="form-group">
            <label for="roomName">Room Name</label>
            <input type="text" id="roomName" name="roomName" placeholder="e.g. Deluxe Hill View" value="<?= isset($roomErrors) && $roomErrors ? old('roomName') : '' ?>" class="<?= eb($roomErrors, 'roomName') ?>">
            <span class="error" id="roomNameError"><?= e($roomErrors['roomName'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="roomType">Room Type</label>
            <select id="roomType" name="roomType" class="<?= eb($roomErrors, 'roomType') ?>">
              <option value="">-- Select Type --</option>
              <?php foreach (ROOM_TYPES as $t): ?>
                <option value="<?= e($t) ?>" <?= $roomErrors && post('roomType') === $t ? 'selected' : '' ?>><?= e($t) ?></option>
              <?php endforeach; ?>
            </select>
            <span class="error" id="roomTypeError"><?= e($roomErrors['roomType'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="price">Price per Night (Taka)</label>
            <input type="text" id="price" name="price" placeholder="e.g. 5000" value="<?= $roomErrors ? old('price') : '' ?>" class="<?= eb($roomErrors, 'price') ?>">
            <span class="error" id="priceError"><?= e($roomErrors['price'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="guests">Max Guests</label>
            <input type="text" id="guests" name="guests" placeholder="1 to 6" value="<?= $roomErrors ? old('guests') : '' ?>" class="<?= eb($roomErrors, 'guests') ?>">
            <span class="error" id="guestsError"><?= e($roomErrors['guests'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="available">Available Rooms</label>
            <input type="text" id="available" name="available" placeholder="e.g. 10" value="<?= $roomErrors ? old('available') : '' ?>" class="<?= eb($roomErrors, 'available') ?>">
            <span class="error" id="availableError"><?= e($roomErrors['available'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label>Facilities</label>
            <div class="options">
              <?php foreach ($facilityOptions as $f): ?>
                <label><input type="checkbox" name="facility[]" value="<?= e($f) ?>" <?= $roomErrors && in_array($f, $postedFacilities, true) ? 'checked' : '' ?>> <?= e($f) ?></label>
              <?php endforeach; ?>
            </div>
            <span class="error" id="facilityError"><?= e($roomErrors['facility'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" placeholder="Write about the room" class="<?= eb($roomErrors, 'description') ?>"><?= $roomErrors ? old('description') : '' ?></textarea>
            <span class="error" id="descriptionError"><?= e($roomErrors['description'] ?? '') ?></span>
          </div>

          <button type="submit">Add Room</button>
        </form>
      </section>

      <section id="profile">
        <h2>Hotel Profile</h2>
        <form id="profileForm" class="box" method="post" action="#profile" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save_profile">

          <div class="form-group">
            <label for="hotelName">Hotel Name</label>
            <input type="text" id="hotelName" name="hotelName" value="<?= $profileErrors ? old('hotelName') : e($hotel['name']) ?>" class="<?= eb($profileErrors, 'hotelName') ?>">
            <span class="error" id="hotelNameError"><?= e($profileErrors['hotelName'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="hotelEmail">Hotel Email</label>
            <input type="text" id="hotelEmail" name="hotelEmail" value="<?= $profileErrors ? old('hotelEmail') : e($hotel['email']) ?>" class="<?= eb($profileErrors, 'hotelEmail') ?>">
            <span class="error" id="hotelEmailError"><?= e($profileErrors['hotelEmail'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="hotelPhone">Phone Number</label>
            <input type="text" id="hotelPhone" name="hotelPhone" value="<?= $profileErrors ? old('hotelPhone') : e($hotel['phone']) ?>" class="<?= eb($profileErrors, 'hotelPhone') ?>">
            <span class="error" id="hotelPhoneError"><?= e($profileErrors['hotelPhone'] ?? '') ?></span>
          </div>

          <div class="form-group">
            <label for="hotelAddress">Address</label>
            <textarea id="hotelAddress" name="hotelAddress" rows="3" class="<?= eb($profileErrors, 'hotelAddress') ?>"><?= $profileErrors ? old('hotelAddress') : e($hotel['address']) ?></textarea>
            <span class="error" id="hotelAddressError"><?= e($profileErrors['hotelAddress'] ?? '') ?></span>
          </div>

          <button type="submit">Save Profile</button>
        </form>
      </section>

    </div>
  </div>

  <script src="hotel-dashboard.js"></script>
</body>
</html>
