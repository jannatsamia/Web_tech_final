<?php
require_once "../controller/hotelController.php";
require_once "../controller/roomController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Dashboard - Bhromon Sathi</title>
  <link rel="stylesheet" href="hotel-dashboard.css">
</head>
<body>

  <header class="topbar">
    <h1 class="logo">Bhromon Sathi</h1>
    <div class="topbar-right">
      <span><?php echo htmlspecialchars($topbarName); ?> (<?php echo htmlspecialchars($hotelId); ?>)</span>
      <a href="login.php?action=logout" class="logout">Log out</a>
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

      <div id="messages">
      <?php if ($message !== ""): ?>
        <p class="success-msg"><?php echo htmlspecialchars($message); ?></p>
      <?php endif; ?>

      <?php if ($errorMessage !== ""): ?>
        <p class="error-msg"><?php echo htmlspecialchars($errorMessage); ?></p>
      <?php endif; ?>
      </div>

      <section id="overview">
        <h2>Welcome, <?php echo htmlspecialchars($topbarName); ?></h2>
        <div class="cards">
          <div class="card">
            <p>Total Rooms</p>
            <h3 id="totalRoomsCard"><?php echo $totalRooms; ?></h3>
          </div>
          <div class="card">
            <p>Room Types</p>
            <h3 id="roomTypesCard"><?php echo $roomTypes; ?></h3>
          </div>
          <div class="card">
            <p>Pending</p>
            <h3>3</h3>
          </div>
          <div class="card">
            <p>This Month Income</p>
            <h3>৳ 54,600</h3>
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
          <tr>
            <td>Shahriar Amin</td>
            <td>Deluxe Sea View</td>
            <td>12 Dec 2026</td>
            <td>2</td>
            <td><span class="status pending">Pending</span></td>
          </tr>
          <tr>
            <td>Jannatul Naim</td>
            <td>Family Suite</td>
            <td>15 Dec 2026</td>
            <td>3</td>
            <td><span class="status confirmed">Confirmed</span></td>
          </tr>
          <tr>
            <td>Tahsinur Rahman</td>
            <td>Standard Double</td>
            <td>18 Dec 2026</td>
            <td>1</td>
            <td><span class="status pending">Pending</span></td>
          </tr>
          <tr>
            <td>Nashib Khan</td>
            <td>Deluxe Sea View</td>
            <td>20 Dec 2026</td>
            <td>2</td>
            <td><span class="status confirmed">Confirmed</span></td>
          </tr>
        </table>
      </section>

      <section id="rooms">
        <h2>My Rooms</h2>
        <table id="roomTable">
          <thead>
            <tr>
              <th>Room Name</th>
              <th>Type</th>
              <th>Price / Night</th>
              <th>Guests</th>
              <th>Available</th>
              <th>Facilities</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="roomRows">
            <?php if (count($roomRows) === 0): ?>
            <tr><td colspan="7">No rooms added yet.</td></tr>
            <?php endif; ?>

            <?php foreach ($roomRows as $room): ?>
            <tr>
              <td><?php echo htmlspecialchars($room["room_name"]); ?></td>
              <td><?php echo htmlspecialchars($room["room_type"]); ?></td>
              <td>৳ <?php echo number_format($room["price"]); ?></td>
              <td><?php echo (int) $room["guests"]; ?></td>
              <td><?php echo (int) $room["available"]; ?></td>
              <td><?php echo htmlspecialchars($room["facilities"]); ?></td>
              <td>
                <a href="hotel-dashboard.php?edit=<?php echo (int) $room["id"]; ?>#addRoom" class="edit-link">Edit</a>
                <form method="post" action="hotel-dashboard.php#rooms" class="delete-form" data-ajax="#messages,#roomRows,#totalRoomsCard,#roomTypesCard" data-confirm="Delete this room?">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?php echo (int) $room["id"]; ?>">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                  <button type="submit" class="delete-btn">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </section>

      <section id="addRoom">
        <h2><?php echo $editId > 0 ? "Update Room" : "Add New Room"; ?></h2>
        <form id="roomForm" class="box" method="post" action="hotel-dashboard.php#addRoom" novalidate>

          <input type="hidden" name="action" value="<?php echo $editId > 0 ? "update" : "add"; ?>">
          <input type="hidden" name="id" value="<?php echo $editId; ?>">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

          <div class="form-group">
            <label for="roomName">Room Name</label>
            <input type="text" id="roomName" name="roomName" placeholder="e.g. Deluxe Hill View" value="<?php echo htmlspecialchars($roomName); ?>">
            <span class="error" id="roomNameError"><?php echo $roomNameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="roomType">Room Type</label>
            <select id="roomType" name="roomType">
              <option value="">-- Select Type --</option>
              <option value="Standard" <?php if ($roomType == "Standard") echo "selected"; ?>>Standard</option>
              <option value="Deluxe" <?php if ($roomType == "Deluxe") echo "selected"; ?>>Deluxe</option>
              <option value="Suite" <?php if ($roomType == "Suite") echo "selected"; ?>>Suite</option>
            </select>
            <span class="error" id="roomTypeError"><?php echo $roomTypeErr; ?></span>
          </div>

          <div class="form-group">
            <label for="price">Price per Night (Taka)</label>
            <input type="text" id="price" name="price" placeholder="e.g. 5000" value="<?php echo htmlspecialchars($price); ?>">
            <span class="error" id="priceError"><?php echo $priceErr; ?></span>
          </div>

          <div class="form-group">
            <label for="guests">Max Guests</label>
            <input type="text" id="guests" name="guests" placeholder="1 to 6" value="<?php echo htmlspecialchars($guests); ?>">
            <span class="error" id="guestsError"><?php echo $guestsErr; ?></span>
          </div>

          <div class="form-group">
            <label for="available">Available Rooms</label>
            <input type="text" id="available" name="available" placeholder="e.g. 10" value="<?php echo htmlspecialchars($available); ?>">
            <span class="error" id="availableError"><?php echo $availableErr; ?></span>
          </div>

          <div class="form-group">
            <label>Facilities</label>
            <div class="options">
              <label><input type="checkbox" name="facility[]" value="AC" <?php if (in_array("AC", $facilities)) echo "checked"; ?>> AC</label>
              <label><input type="checkbox" name="facility[]" value="WiFi" <?php if (in_array("WiFi", $facilities)) echo "checked"; ?>> WiFi</label>
              <label><input type="checkbox" name="facility[]" value="Breakfast" <?php if (in_array("Breakfast", $facilities)) echo "checked"; ?>> Breakfast</label>
              <label><input type="checkbox" name="facility[]" value="Sea View" <?php if (in_array("Sea View", $facilities)) echo "checked"; ?>> Sea View</label>
            </div>
            <span class="error" id="facilityError"><?php echo $facilityErr; ?></span>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" placeholder="Write about the room"><?php echo htmlspecialchars($description); ?></textarea>
            <span class="error" id="descriptionError"><?php echo $descriptionErr; ?></span>
          </div>

          <button type="submit" name="add_room"><?php echo $editId > 0 ? "Update Room" : "Add Room"; ?></button>

          <?php if ($editId > 0): ?>
            <p class="cancel-edit"><a href="hotel-dashboard.php#rooms">Cancel</a></p>
          <?php endif; ?>
        </form>
      </section>

      <section id="profile">
        <h2>Hotel Profile</h2>
        <form id="profileForm" class="box" method="post" action="hotel-dashboard.php#profile" novalidate>

          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

          <div class="form-group">
            <label for="hotelName">Hotel Name</label>
            <input type="text" id="hotelName" name="hotelName" value="<?php echo htmlspecialchars($hotelName); ?>">
            <span class="error" id="hotelNameError"><?php echo $hotelNameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelEmail">Hotel Email</label>
            <input type="text" id="hotelEmail" name="hotelEmail" value="<?php echo htmlspecialchars($hotelEmail); ?>">
            <span class="error" id="hotelEmailError"><?php echo $hotelEmailErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelPhone">Phone Number</label>
            <input type="text" id="hotelPhone" name="hotelPhone" value="<?php echo htmlspecialchars($hotelPhone); ?>">
            <span class="error" id="hotelPhoneError"><?php echo $hotelPhoneErr; ?></span>
          </div>

          <div class="form-group">
            <label for="hotelAddress">Address</label>
            <textarea id="hotelAddress" name="hotelAddress" rows="3"><?php echo htmlspecialchars($hotelAddress); ?></textarea>
            <span class="error" id="hotelAddressError"><?php echo $hotelAddressErr; ?></span>
          </div>

          <button type="submit" name="save_profile">Save Profile</button>
        </form>
      </section>

    </div>
  </div>

  <script src="hotel-dashboard.js"></script>
<script src="ajax.js"></script>
</body>
</html>
