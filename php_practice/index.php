<?php
require_once "config.php";
$message = "";
$errors = [];
// If the form was submitted, validate it and then save it
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$age = trim($_POST["age"]);
$department = trim($_POST["department"]);
$note = trim($_POST["note"]);
// Name: required, letters and spaces only, 3 to 50 characters
if ($name === "") {
$errors["name"] = "Name is required.";
} elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
$errors["name"] = "Name can contain only letters and spaces.";
} elseif (strlen($name) < 3 || strlen($name) > 50) {
$errors["name"] = "Name must be 3 to 50 characters.";
}
// Email: required, valid email format
if ($email === "") {
$errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors["email"] = "Email format is not valid.";
}
// Age: required, whole number from 1 to 120
if ($age === "") {
$errors["age"] = "Age is required.";
} elseif (filter_var($age, FILTER_VALIDATE_INT,
["options" => ["min_range" => 1, "max_range" => 120]]) === false) {
$errors["age"] = "Age must be a whole number from 1 to 120.";
}
// Department: required, must be one of the allowed options
$allowed = ["Medicine", "Cardiology", "Dermatology", "Orthopedics"];
if ($department === "") {
$errors["department"] = "Please select a department.";
} elseif (!in_array($department, $allowed)) {
$errors["department"] = "Invalid department selected.";
}
// Note: optional, but if given it can be at most 100 characters
if ($note !== "" && strlen($note) > 100) {
$errors["note"] = "Note can be at most 100 characters.";
}
// Save only when there are no errors
if (empty($errors)) {
$age_number = (int)$age;
$sql = "INSERT INTO appointments (patient_name, email, age, department, note) ";
$sql .= "VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssiss", $name, $email, $age_number, $department, $note);
$stmt->execute();
$stmt->close();
$message = "Appointment saved successfully!";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Clinic Appointment</title>
</head>
<body>
<h1>Clinic Appointment Form</h1>
<?php if ($message): ?>
<p><b><?php echo htmlspecialchars($message); ?></b></p>
<?php endif; ?>
<?php if (!empty($errors)): ?>
<ul style="color:red;">
<?php foreach ($errors as $field => $error): ?>
<li><?php echo htmlspecialchars($error); ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>
<form method="POST">
<label>Patient Name:</label><br>
<input type="text" name="name"><br><br>
<label>Email:</label><br>
<input type="text" name="email"><br><br>
<label>Age:</label><br>
<input type="text" name="age"><br><br>
<label>Department:</label><br>
<select name="department">
<option value="">-- Select --</option>
<option value="Medicine">Medicine</option>
<option value="Cardiology">Cardiology</option>
<option value="Dermatology">Dermatology</option>
<option value="Orthopedics">Orthopedics</option>
</select><br><br>
<label>Note (optional):</label><br>
<input type="text" name="note"><br><br>
<button type="submit">Book Appointment</button>
</form>
</body>
</html>