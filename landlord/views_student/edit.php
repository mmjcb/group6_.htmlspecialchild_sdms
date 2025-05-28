<?php
global $conn;
session_start();
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid or missing student ID.");
}
$id = $_GET['id'];

try {
    // Get student
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_id = :student_id");
    $stmt->execute(['student_id' => $id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        die("Student not found.");
    }

    // Get lease
    $stmtLease = $conn->prepare("SELECT * FROM lease WHERE student_id = :student_id LIMIT 1");
    $stmtLease->execute(['student_id' => $id]);
    $lease = $stmtLease->fetch(PDO::FETCH_ASSOC);

    // Initialize bed and room
    $bed = $room = [];

    // If lease found, use bed_id to get bed and room
    if ($lease && isset($lease['bed_id'])) {
        $stmtBed = $conn->prepare("SELECT * FROM bed WHERE bed_id = :bed_id LIMIT 1");
        $stmtBed->execute(['bed_id' => $lease['bed_id']]);
        $bed = $stmtBed->fetch(PDO::FETCH_ASSOC);

        if ($bed && isset($bed['room_id'])) {
            $stmtRoom = $conn->prepare("SELECT * FROM room WHERE room_id = :room_id LIMIT 1");
            $stmtRoom->execute(['room_id' => $bed['room_id']]);
            $room = $stmtRoom->fetch(PDO::FETCH_ASSOC);
        }
    }

    // Combine all data
    $data = array_merge(
        $student,
        $lease ?: [],
        $bed ?: [],
        $room ?: []
    );

    if (!empty($data['address'])) {
        $parts = explode(',', $data['address']);
        $data['brgy'] = trim($parts[0] ?? '');
        $data['municipality'] = trim($parts[1] ?? '');
        $data['province'] = trim($parts[2] ?? '');
        $data['postal_code'] = trim($parts[3] ?? '');
    } else {
        $data['brgy'] = $data['municipality'] = $data['province'] = $data['postal_code'] = '';
    }

} catch (PDOException $e) {
    $errorInfo = $e->errorInfo;
    echo "SQLSTATE: " . $errorInfo[0] . "<br>";
    echo "Error Code: " . $errorInfo[1] . "<br>";
    echo "Error Message: " . htmlspecialchars($errorInfo[2]) . "<br>";
    die("Database error: " . htmlspecialchars($e->getMessage()));
}

$errors = []; // Initialize for form use
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="../css/add.css" />
    <link rel="icon" type="image/x-icon" href="/images/favicon.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <style>
        /* Basic styles for errors */
        .error { color: red; font-size: 0.9em; }
        .form-step { display: none; }
        .form-step.active { display: block; }
        .buttons { margin: 10px 5px; }
    </style>
</head>
<body>
<div class="layout">
    <div class="sidebar">
        <img src="/images/ctrlroom l.png" alt="logo" class="logo" />
        <ul>
            <li><a href="../dashboard.php">Dashboard</a></li>
            <li><a href="../student_inventory.php">Students</a></li>
            <li><a href="../room_inventory.php">Room</a></li>
            <li><a href="../payments.php">Payments</a></li>
            <li><a href="../settings.php">Settings</a></li>
            <li><a href="#" onclick="openLogoutModal()">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <!-- New header with burger button -->
        <div class="div2">
            <h2>Edit Student Dormer Information</h2>
            <button id="burger-btn" class="burger-btn">&#9776;</button>
        </div>

        <div id="overlay" class="overlay"></div>

        <form action="../../landlord/actions_student/edit.php" method="POST" class="student-form" novalidate onsubmit="return validateStep1()">
            <!-- STEP 1: Personal Info, Address, Contact, Education -->
            <div class="form-step" id="step1">
                <h2>Personal Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="studentId">Student ID:</label>
                        <input type="text" id="student_id" name="student_id_display" value="<?= htmlspecialchars($data['student_id'] ?? '') ?>" readonly>
                        <input type="hidden" name="student_id" value="<?= htmlspecialchars($data['student_id'] ?? '') ?>">
                        <span class="error"><?= $errors['student_id'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="firstName">First Name:</label>
                        <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($data['first_name'] ?? '') ?>">
                        <span class="error"><?= $errors['first_name'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="lastName">Last Name:</label>
                        <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($data['last_name'] ?? '') ?>">
                        <span class="error"><?= $errors['last_name'] ?? '' ?></span>
                    </div>
                </div>

                <h2>Address</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="brgy">Barangay:</label>
                        <input type="text" id="brgy" name="brgy" value="<?= htmlspecialchars($data['brgy'] ?? '') ?>">
                        <span class="error"><?= $errors['brgy'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="municipality">Municipality:</label>
                        <input type="text" id="municipality" name="municipality" value="<?= htmlspecialchars($data['municipality'] ?? '') ?>">
                        <span class="error"><?= $errors['municipality'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="province">Province:</label>
                        <input type="text" id="province" name="province" value="<?= htmlspecialchars($data['province'] ?? '') ?>">
                        <span class="error"><?= $errors['province'] ?? '' ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="postal_code">Postal Code:</label>
                    <input type="text" id="postal_code" name="postal_code" value="<?= htmlspecialchars($data['postal_code'] ?? '') ?>">
                    <span class="error"><?= $errors['postal_code'] ?? '' ?></span>
                </div>
            </div>

            <h2>Contact Information</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="contactNumber">Contact Number:</label>
                    <input type="text" id="contact_number" name="contact_number" value="<?= htmlspecialchars($data['contact_number'] ?? '') ?>">
                    <span class="error"><?= $errors['contact_number'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="text" id="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                    <span class="error"><?= $errors['email'] ?? '' ?></span>
                </div>
            </div>

            <h2>Educational Details</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="department">Department:</label>
                    <select id="department" name="department" onchange="updatePrograms()">
                        <option value="">Select Department</option>
                        <option value="CAS" <?= (isset($data['department']) && $data['department'] === 'CAS') ? 'selected' : '' ?>>College of Arts & Sciences</option>
                        <option value="CBM" <?= (isset($data['department']) && $data['department'] === 'CBM') ? 'selected' : '' ?>>College of Business & Management</option>
                        <option value="COC" <?= (isset($data['department']) && $data['department'] === 'COC') ? 'selected' : '' ?>>College of Communication</option>
                        <option value="COD" <?= (isset($data['department']) && $data['department'] === 'COD') ? 'selected' : '' ?>>College of Dentistry</option>
                        <option value="COE" <?= (isset($data['department']) && $data['department'] === 'COE') ? 'selected' : '' ?>>College of Education</option>
                        <option value="CICT" <?= (isset($data['department']) && $data['department'] === 'CICT') ? 'selected' : '' ?>>College of Information & Communications Technology</option>
                        <option value="CON" <?= (isset($data['department']) && $data['department'] === 'CON') ? 'selected' : '' ?>>College of Nursing</option>
                        <option value="COP" <?= (isset($data['department']) && $data['department'] === 'COP') ? 'selected' : '' ?>>College of PESCAR</option>
                    </select>
                    <span class="error"><?= $errors['department'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="program">Program:</label>
                    <select id="program" name="program">
                        <option value="">Select Program</option>
                    </select>
                    <span class="error"><?= $errors['program'] ?? '' ?></span>
                </div>

                <div class="form-group">
                    <label for="yearLevel">Year Level:</label>
                    <select id="year_level" name="year_level">
                        <option value="">Select Year</option>
                        <?php foreach (["1st Year", "2nd Year", "3rd Year", "4th Year"] as $year): ?>
                            <option value="<?= $year ?>" <?= (isset($data['year_level']) && $data['year_level'] === $year) ? 'selected' : '' ?>><?= $year ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?= $errors['year_level'] ?? '' ?></span>
                </div>
            </div>

            <input type="submit" value="Update" class="buttons" />
            <input type="reset" value="Reset" class="buttons" />
            <input type="button" value="Cancel" class="buttons" onclick="window.location.href='../student_inventory.php'" />

    </form>
</div>
</div>

<!-- Logout Modal -->
<div id="logout-modal-overlay" class="logout-modal-overlay">
  <div class="logout-modal-content">
    <i class="fa-solid fa-right-from-bracket logout-modal-icon"></i>
    <h2>Log Out Confirmation</h2>
    <p>Are you sure you want to end your session?</p>
    <form action="../logout.php" method="POST" class="logout-modal-actions">
      <button type="submit" class="logout-btn-danger">Log Out</button>
      <button type="button" onclick="closeLogoutModal()" class="logout-btn-cancel">Cancel</button>
    </form>
  </div>
</div>

<!-- Modal Styles -->
<style>
.logout-modal-overlay {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(2px);
  z-index: 9999;
}

.logout-modal-content {
  position: absolute;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  background: #ffffff;
  padding: 2rem 2.5rem;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  width: 90%;
  max-width: 350px;
  text-align: center;
  font-family: Poppins, sans-serif;
}

.logout-modal-content h2 {
  margin-top: 1rem;
  font-size: 1.5rem;
  color: black;
}

.logout-modal-content p {
  color: black;
  margin: 0.5rem 0 1.5rem;
}

.logout-modal-icon {
  font-size: 5rem;
  color: rgb(0, 0, 0);
}

.logout-modal-actions {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.logout-btn-danger {
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(0, 0, 0);
  color: white;
}

.logout-btn-cancel {
  padding: 0.6rem 1.2rem;
  border-radius: 4px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s ease;
  background: rgb(255, 255, 255);
  color: black;
  border: 1px solid #000000;
}
</style>

<!-- Script to Open/Close Modal -->
<script>
function openLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'block';
}
function closeLogoutModal() {
  document.getElementById('logout-modal-overlay').style.display = 'none';
}
</script>

<script src="../js/edit.js"></script>

</body>
</html>




