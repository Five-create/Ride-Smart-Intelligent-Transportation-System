<?php   
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['is_admin'])) {
  header("Location: login.php");
  exit();
}

$currentPage = basename(filter_input(INPUT_SERVER, 'PHP_SELF', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$conn = new mysqli("localhost", "root", "", "tricycles_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch driver data
$driver = [];
if ($id) {
  $stmt = $conn->prepare("SELECT * FROM drivers WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $driver = $result->fetch_assoc();
  $stmt->close();
}

// Function for safe retrieval from $_POST
function safe($key) {
  return filter_input(INPUT_POST, $key, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = safe('first_name');
  $middle_name = safe('middle_name');
  $last_name = safe('last_name');
  $street = safe('street');
  $brgy = safe('brgy');
  $city = safe('city');
  $phone = safe('phone');
  $age = (int) safe('age');
  $zipcode = safe('zipcode');
  $registration_date = safe('registration_date');
  $emergency_contact = safe('emergency_contact');

  $stmt = $conn->prepare("UPDATE drivers SET
    first_name = ?, middle_name = ?, last_name = ?, street = ?, brgy = ?, city = ?, 
    phone = ?, age = ?, zipcode = ?, registration_date = ?, emergency_contact = ?
    WHERE id = ?");

  $stmt->bind_param("sssssssisssi", 
    $first_name, $middle_name, $last_name, $street, $brgy, $city,
    $phone, $age, $zipcode, $registration_date, $emergency_contact, $id
  );

  if ($stmt->execute()) {
    echo "<div style='text-align:center; margin-top: 20px;'>
            <p class='feedback' style='color:green;'>✅ Driver updated successfully.</p>
          </div>";
    $stmt->close();
    $conn->close();
    echo "<script>setTimeout(() => window.location.href='drivers_list.php', 1500);</script>";
    exit();
} else {
    echo "<div style='text-align:center; margin-top: 20px;'>
            <p class='feedback' style='color:red;'>❌ Update failed: " . htmlspecialchars($stmt->error) . "</p>
          </div>";
}

  $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Driver</title>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: #e5e5e5;
    }
    .main-content {
      padding: 50px 60px;
      background-color: #e5e5e5;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    form {
      background: #fff;
      padding: 30px;
      border-radius: 16px;
      max-width: 1200px;
      margin: 0 auto 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .form-group {
      margin-bottom: 15px;
    }
    .flex-row {
      display: flex;
      gap: 20px;
      margin-bottom: 15px;
    }
    .flex-row .form-group {
      flex: 1;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: 600;
    }
    input[type="text"], input[type="date"], input[type="tel"] {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      padding: 10px 20px;
      background: #111;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 10px;
    }
    button:hover {
      background: #333;
    }
    .feedback {
      text-align: center;
      margin: 10px 0;
      font-weight: 600;
    }
    small {
      color: gray;
      display: block;
      margin-top: 4px;
    }
  </style>
</head>
<body>
  <main class="main-content">
    <h2>Edit Driver Information</h2>
    <form method="POST">
      <div class="flex-row">
        <div class="form-group"><label>First Name</label><input type="text" name="first_name" value="<?= htmlspecialchars($driver['first_name'] ?? '') ?>" required></div>
        <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" value="<?= htmlspecialchars($driver['middle_name'] ?? '') ?>" required></div>
        <div class="form-group"><label>Last Name</label><input type="text" name="last_name" value="<?= htmlspecialchars($driver['last_name'] ?? '') ?>" required></div>
      </div>

      <div class="form-group">
        <label>Username (CTFRB Tricycle ID)</label>
        <p style="background:#f5f5f5; padding:10px; border-radius:6px;"><?= htmlspecialchars($driver['username'] ?? '') ?></p>
        <small>NOT EDITABLE</small>
      </div>

      <div class="flex-row">
        <div class="form-group"><label>Street</label><input type="text" name="street" value="<?= htmlspecialchars($driver['street'] ?? '') ?>" required></div>
        <div class="form-group"><label>Barangay</label><input type="text" name="brgy" value="<?= htmlspecialchars($driver['brgy'] ?? '') ?>" required></div>
        <div class="form-group"><label>City</label><input type="text" name="city" value="<?= htmlspecialchars($driver['city'] ?? '') ?>" required></div>
      </div>

      <div class="flex-row">
        <div class="form-group"><label>Zip Code</label><input type="text" name="zipcode" value="<?= htmlspecialchars($driver['zipcode'] ?? '') ?>" required></div>
        <div class="form-group"><label>Age</label><input type="text" name="age" value="<?= htmlspecialchars($driver['age'] ?? '') ?>" readonly><small>NOT EDITABLE</small></div>
        <div class="form-group"><label>Date of Birth</label><input type="date" name="dob" value="<?= htmlspecialchars($driver['dob'] ?? '') ?>" readonly><small>NOT EDITABLE</small></div>
      </div>

      <div class="flex-row">
        <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" value="<?= htmlspecialchars($driver['phone'] ?? '') ?>" required></div>
        <div class="form-group"><label>Emergency Contact</label><input type="text" name="emergency_contact" value="<?= htmlspecialchars($driver['emergency_contact'] ?? '') ?>" required></div>
      </div>

      <!-- 📌 GROUPED into one line -->
      <div class="flex-row">
        <div class="form-group"><label>Date of Registration</label><input type="date" name="registration_date" value="<?= htmlspecialchars($driver['registration_date'] ?? '') ?>" required></div>
        <div class="form-group"><label>License Number</label><input type="text" value="<?= htmlspecialchars($driver['license_number'] ?? '') ?>" readonly><small>NOT EDITABLE</small></div>
        <div class="form-group"><label>Plate Number</label><input type="text" value="<?= htmlspecialchars($driver['plate_number'] ?? '') ?>" readonly><small>NOT EDITABLE</small></div>
      </div>

      <button type="submit">Update Driver</button>
      <a href="drivers_list.php"><button type="button" style="background:#777; margin-left:10px;">Cancel</button></a>
    </form>
  </main>
</body>
</html>
