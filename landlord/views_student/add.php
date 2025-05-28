<?php
require_once '../../dbconn.php';
$conn = connectToDatabase(3307);

// Read POST input
$action = $_POST['action'] ?? '';

if ($action === 'getRooms') {
    $stmt = $conn->query("SELECT room_id FROM room WHERE room_vacantBeds != 0");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

if ($action === 'getBeds') {
    $room_id = $_POST['room_id'] ?? '';
    if (!$room_id) {
        echo json_encode([]);
        exit;
    }

    $stmt = $conn->prepare("SELECT bed_id FROM bed WHERE room_id = :room_id AND bed_status = 'available'");
    $stmt->execute([':room_id' => $room_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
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
            <h2>Add New Student Dormer</h2>
            <button id="burger-btn" class="burger-btn">&#9776;</button>
        </div>

        <div id="overlay" class="overlay"></div>


        <form
                action="../../landlord/actions_student/add.php"
                method="POST"
                id="leaseForm"
                class="student-form"
                novalidate
        >
            <!-- STEP 1: Personal Info, Address, Contact, Education -->
            <div class="form-step active" id="step1">
                <!-- Personal Info -->
                <h2>Personal Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_id">Student ID:</label>
                        <input type="text" id="student_id" name="student_id"
                               value="<?= htmlspecialchars($data['student_id'] ?? '') ?>" />
                        <span class="error"><?= $errors['student_id'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" id="first_name" name="first_name"
                               value="<?= htmlspecialchars($data['first_name'] ?? '') ?>" />
                        <span class="error"><?= $errors['first_name'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" id="last_name" name="last_name"
                               value="<?= htmlspecialchars($data['last_name'] ?? '') ?>" />
                        <span class="error"><?= $errors['last_name'] ?? '' ?></span>
                    </div>
                </div>

                <!-- Address -->
                <h2>Address</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="brgy">Barangay:</label>
                        <input type="text" id="brgy" name="brgy"
                               value="<?= htmlspecialchars($data['brgy'] ?? '') ?>" />
                        <span class="error"><?= $errors['brgy'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="municipality">Municipality:</label>
                        <input type="text" id="municipality" name="municipality"
                               value="<?= htmlspecialchars($data['municipality'] ?? '') ?>" />
                        <span class="error"><?= $errors['municipality'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="province">Province:</label>
                        <input type="text" id="province" name="province"
                               value="<?= htmlspecialchars($data['province'] ?? '') ?>" />
                        <span class="error"><?= $errors['province'] ?? '' ?></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="postal_code">Postal Code:</label>
                    <input type="text" id="postal_code" name="postal_code"
                           value="<?= htmlspecialchars($data['postalCode'] ?? '') ?>" />
                    <span class="error"><?= $errors['postal_code'] ?? '' ?></span>
                </div>

                <!-- Contact -->
                <h2>Contact Information</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_number">Contact Number:</label>
                        <input type="text" id="contact_number" name="contact_number"
                               value="<?= htmlspecialchars($data['contactNumber'] ?? '') ?>" />
                        <span class="error"><?= $errors['contact_number'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address:</label>
                        <input type="text" id="email" name="email"
                               value="<?= htmlspecialchars($data['email'] ?? '') ?>" />
                        <span class="error"><?= $errors['email'] ?? '' ?></span>
                    </div>
                </div>

                <!-- Education -->
                <h2>Educational Details</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <select id="department" name="department" onchange="updatePrograms()">
                            <option value="">Select Department</option>
                            <?php
                            $departments = [
                                "CAS" => "College of Arts & Sciences",
                                "CBM" => "College of Business & Management",
                                "COC" => "College of Communication",
                                "COD" => "College of Dentistry",
                                "COE" => "College of Education",
                                "CICT" => "College of Information & Communications Technology",
                                "CON" => "College of Nursing",
                                "COP" => "College of PESCAR"
                            ];
                            foreach ($departments as $key => $name):
                                ?>
                                <option value="<?= $key ?>" <?= (isset($data['department']) && $data['department'] === $key) ? 'selected' : '' ?>>
                                    <?= $name ?>
                                </option>
                            <?php endforeach; ?>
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
                        <label for="year_level">Year Level:</label>
                        <select id="year_level" name="year_level">
                            <option value="">Select Year</option>
                            <?php foreach (["1st Year", "2nd Year", "3rd Year", "4th Year"] as $year): ?>
                                <option value="<?= $year ?>" <?= (isset($data['year_level']) && $data['year_level'] === $year) ? 'selected' : '' ?>>
                                    <?= $year ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error"><?= $errors['year_level'] ?? '' ?></span>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <input type="button" value="Next" class="buttons" onclick="nextStep()" />
                <input type="reset" value="Reset" class="buttons" />
                <input type="button" value="Cancel" class="buttons" onclick="window.location.href='../student_inventory.php'" />
            </div>

            <!-- STEP 2: Lease Agreement -->
            <div class="form-step" id="step2">
                <h2>Lease Agreement</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="lease_startDate">Start Date:</label>
                        <input type="date" id="lease_startDate" name="lease_startDate"
                               value="<?= htmlspecialchars($data['lease_startDate'] ?? '') ?>" />
                        <span class="error"><?= $errors['lease_startDate'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="lease_endDate">End Date:</label>
                        <input type="date" id="lease_endDate" name="lease_endDate"
                               value="<?= htmlspecialchars($data['lease_endDate'] ?? '') ?>" />
                        <span class="error"><?= $errors['lease_endDate'] ?? '' ?></span>
                    </div>
                </div>

                <!-- Room Assignment -->
                <h2>Room Assignment</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="room_id">Room Number:</label>
                        <select id="room_id" name="room_id">
                            <option value="">Select Room</option>
                            <?php foreach ($availableRooms as $room): ?>
                                <option value="<?= htmlspecialchars($room['room_id']) ?>"
                                    <?= (isset($data['room_id']) && $data['room_id'] == $room['room_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($room['room_number']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <span class="error"><?= $errors['room_id'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="bed_id">Bed Number:</label>
                        <select id="bed_id" name="bed_id">
                            <option value="">Select Bed</option>
                            <!-- Dynamic JS will populate -->
                        </select>
                        <span class="error"><?= $errors['bed_id'] ?? '' ?></span>
                    </div>
                </div>

                <div class="form-navigation">
                    <button type="button" class="buttons" onclick="prevStep()">Back</button>
                    <input type="submit" value="Submit" class="buttons" />
                </div>
            </div>
        </form>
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

    <script>
        const selectedProgram = <?= json_encode($data['program'] ?? '') ?>;
    </script>
    <script src="../js/add.js"></script>


</body>
</html>
