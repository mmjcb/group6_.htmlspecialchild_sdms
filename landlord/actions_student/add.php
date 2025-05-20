<?php
<<<<<<< HEAD
session_start();
include '../../dbconn.php'; // Make sure this is correct

try {
    // Sanitize and assign values
    $student_id = htmlspecialchars(trim($_POST['student_id']));
    $last_name = htmlspecialchars(trim($_POST['last_name']));
    $first_name = htmlspecialchars(trim($_POST['first_name']));

    $brgy = $_POST['brgy'] ?? '';
    $municipality = $_POST['municipality'] ?? '';
    $province = $_POST['province'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';

    $address = trim($brgy . ', ' . $municipality . ', ' . $province . ', ' . $postal_code);

    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $email = htmlspecialchars(trim($_POST['email']));

    $department = htmlspecialchars(trim($_POST['department']));
    $program = htmlspecialchars(trim($_POST['program']));
    $year_level = htmlspecialchars(trim($_POST['year_level']));

    $lease_id = htmlspecialchars(trim($_POST['lease_id']));
    $lease_startDate = htmlspecialchars(trim($_POST['lease_startDate']));
    $lease_endDate = htmlspecialchars(trim($_POST['lease_endDate']));
    $rent_amount = htmlspecialchars(trim($_POST['rent_amount']));
    $payment_schedule = htmlspecialchars(trim($_POST['payment_schedule']));

    $bed_id = htmlspecialchars(trim($_POST['bed_id']));
    $room_id = htmlspecialchars(trim($_POST['room_id']));

//    $payment_amount = htmlspecialchars(trim($_POST['payment_amount']));

    // Start transaction
    $conn->beginTransaction();

    // 1) Insert into students
    $stmt1 = $conn->prepare("INSERT INTO students (student_id, last_name, first_name, address, contact_number, year_level, email, program, department) 
    VALUES (:student_id, :last_name, :first_name, :address, :contact_number, :year_level, :email, :program, :department)");


    $stmt1->bindParam(':student_id', $student_id);
    $stmt1->bindParam(':last_name', $last_name);
    $stmt1->bindParam(':first_name', $first_name);
    $stmt1->bindParam(':address', $address);
    $stmt1->bindParam(':contact_number', $contact_number);
    $stmt1->bindParam(':year_level', $year_level);
    $stmt1->bindParam(':email', $email);
    $stmt1->bindParam(':program', $program);
    $stmt1->bindParam(':department', $department);

    $stmt1->execute();


    // 2) Insert into lease
    $stmt2 = $conn->prepare("INSERT INTO lease (lease_id, lease_startDate, lease_endDate, rent_amount, payment_schedule, student_id) 
    VALUES (:lease_id, :lease_startDate, :lease_endDate, :rent_amount, :payment_schedule, :student_id)");

    $stmt2->bindParam(':lease_id', $lease_id);
    $stmt2->bindParam(':lease_startDate', $lease_startDate);
    $stmt2->bindParam(':lease_endDate', $lease_endDate);
    $stmt2->bindParam(':rent_amount', $rent_amount);
    $stmt2->bindParam(':payment_schedule', $payment_schedule);
    $stmt2->bindParam(':student_id', $student_id);

    $stmt2->execute();



    // 3) Insert into room (only if not exists)
    $stmt3 = $conn->prepare("INSERT IGNORE INTO room (room_id, room_numOfBeds, room_occupiedBeds, room_vacantBeds) 
    VALUES (:room_id, 0, 0, 0)");
    $stmt3->bindParam(':room_id', $room_id);
    $stmt3->execute();

    // 4) Insert into bed
    $stmt4 = $conn->prepare("INSERT INTO bed (bed_status, room_id, student_id) 
    VALUES (:bed_status, :room_id, :student_id)");
    $stmt4->bindParam(':bed_status', $bed_status);
    $stmt4->bindParam(':room_id', $room_id);
    $stmt4->bindParam(':student_id', $student_id);
    $stmt4->execute();


    // 5) Insert into payment
    $stmt5 = $conn->prepare("INSERT INTO payment (payment_amount, lease_id, student_id) 
    VALUES (:payment_amount, :lease_id, :student_id)");
    $stmt5->bindParam(':payment_amount', $payment_amount);
    $stmt5->bindParam(':lease_id', $leaseId);
    $stmt5->bindParam(':student_id', $student_id);
    $stmt5->execute();

    // Commit the transaction
    $conn->commit();

    $_SESSION['success'] = "Saved!";
    header("Location: ../../student_inventory.php");
    exit;
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
=======
// include '../dbconnect.php'; 
// $pdo = connectToDatabase(3307); 

$errors = [];
$data = [];

$allFields = [
    "studentId", "firstName", "lastName", "email", "department", "program",
    "brgy", "municipality", "province", "country", "postalCode", "yearLevel",
    "contactNumber", "leaseId", "startDate", "endDate", "rentAmount",
    "paymentSchedule", "roomNumber", "bedNumber"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Trim and collect POST data
    foreach ($allFields as $field) {
        $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
    }

    // Validate required fields
    foreach ($allFields as $field) {
        if ($data[$field] === '') {
            $errors[$field] = "This field is required.";
        }
    }

    // Email validation
    if (!isset($errors["email"]) && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // Validate date formats for startDate and endDate
    if (!isset($errors['startDate']) && !strtotime($data['startDate'])) {
        $errors['startDate'] = "Invalid start date.";
    }
    if (!isset($errors['endDate']) && !strtotime($data['endDate'])) {
        $errors['endDate'] = "Invalid end date.";
    }

    // Validate rentAmount
    if (!isset($errors['rentAmount']) && (!is_numeric($data['rentAmount']) || $data['rentAmount'] <= 0)) {
        $errors['rentAmount'] = "Rent amount must be a positive number.";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO students (
                    student_id, first_name, last_name, email, department, program,
                    barangay, municipality, province, country, postal_code,
                    year_level, contact_number, lease_id, start_date, end_date,
                    rent_amount, payment_schedule, room_number, bed_number
                ) VALUES (
                    :studentId, :firstName, :lastName, :email, :department, :program,
                    :brgy, :municipality, :province, :country, :postalCode,
                    :yearLevel, :contactNumber, :leaseId, :startDate, :endDate,
                    :rentAmount, :paymentSchedule, :roomNumber, :bedNumber
                )
            ");

            $stmt->execute([
                ':studentId' => $data['studentId'],
                ':firstName' => $data['firstName'],
                ':lastName' => $data['lastName'],
                ':email' => $data['email'],
                ':department' => $data['department'],
                ':program' => $data['program'],
                ':brgy' => $data['brgy'],
                ':municipality' => $data['municipality'],
                ':province' => $data['province'],
                ':country' => $data['country'],
                ':postalCode' => $data['postalCode'],
                ':yearLevel' => $data['yearLevel'],
                ':contactNumber' => $data['contactNumber'],
                ':leaseId' => $data['leaseId'],
                ':startDate' => $data['startDate'],
                ':endDate' => $data['endDate'],
                ':rentAmount' => $data['rentAmount'],
                ':paymentSchedule' => $data['paymentSchedule'],
                ':roomNumber' => $data['roomNumber'],
                ':bedNumber' => $data['bedNumber']
            ]);

            echo "<p style='color: green; margin-left: 240px;'>Form submitted and data inserted successfully!</p>";
            $data = []; // Clear form data
        } catch (PDOException $e) {
            echo "<p style='color: red;'>Error inserting data: " . $e->getMessage() . "</p>";
        }
    } else {
        foreach ($errors as $field => $msg) {
            echo "<p style='color: red; margin-left: 240px;'>$field: $msg</p>";
        }
    }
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
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <h1>Add New Student Dormer</h1>

            <form method="POST" action="" class="student-form" novalidate>
                <!-- STEP 1: Personal Info, Address, Contact, Education -->
                <div class="form-step" id="step1">
                    <h2>Personal Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentId">Student ID:</label>
                            <input type="text" id="studentId" name="studentId" value="<?= htmlspecialchars($data['studentId'] ?? '') ?>">
                            <span class="error"><?= $errors['studentId'] ?? '' ?></span>
                        </div>

                        <div class="form-group">
                            <label for="firstName">First Name:</label>
                            <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($data['firstName'] ?? '') ?>">
                            <span class="error"><?= $errors['firstName'] ?? '' ?></span>
                        </div>

                        <div class="form-group">
                            <label for="lastName">Last Name:</label>
                            <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($data['lastName'] ?? '') ?>">
                            <span class="error"><?= $errors['lastName'] ?? '' ?></span>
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

                    <div class="form-row">
                        <div class="form-group">
                            <label for="country">Country:</label>
                            <input type="text" id="country" name="country" value="<?= htmlspecialchars($data['country'] ?? '') ?>">
                            <span class="error"><?= $errors['country'] ?? '' ?></span>
                        </div>

                        <div class="form-group">
                            <label for="postalCode">Postal Code:</label>
                            <input type="text" id="postalCode" name="postalCode" value="<?= htmlspecialchars($data['postalCode'] ?? '') ?>">
                            <span class="error"><?= $errors['postalCode'] ?? '' ?></span>
                        </div>
                    </div>

                    <h2>Contact Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contactNumber">Contact Number:</label>
                            <input type="text" id="contactNumber" name="contactNumber" value="<?= htmlspecialchars($data['contactNumber'] ?? '') ?>">
                            <span class="error"><?= $errors['contactNumber'] ?? '' ?></span>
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
                            <select id="yearLevel" name="yearLevel">
                                <option value="">Select Year</option>
                                <?php foreach (["1st Year", "2nd Year", "3rd Year", "4th Year"] as $year): ?>
                                    <option value="<?= $year ?>" <?= (isset($data['yearLevel']) && $data['yearLevel'] === $year) ? 'selected' : '' ?>><?= $year ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="error"><?= $errors['yearLevel'] ?? '' ?></span>
                        </div>
                    </div>

                    <input type="button" value="Next" class="buttons" onclick="nextStep()" />
                    <input type="reset" value="Reset" class="buttons" />
                    <input type="button" value="Cancel" class="buttons" onclick="window.location.href='../student_inventory.php'" />
                </div>

                <!-- STEP 2: Lease Agreement & Room Assignment -->
                <div class="form-step" id="step2">
                    <h2>Lease Agreement</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="leaseId">Lease ID:</label>
                            <input type="text" id="leaseId" name="leaseId" value="<?= htmlspecialchars($data['leaseId'] ?? '') ?>" />
                            <span class="error"><?= $errors['leaseId'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="startDate">Start Date:</label>
                            <input type="date" id="startDate" name="startDate" value="<?= htmlspecialchars($data['startDate'] ?? '') ?>" />
                            <span class="error"><?= $errors['startDate'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="endDate">End Date:</label>
                            <input type="date" id="endDate" name="endDate" value="<?= htmlspecialchars($data['endDate'] ?? '') ?>" />
                            <span class="error"><?= $errors['endDate'] ?? '' ?></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="rentAmount">Rent Amount:</label>
                            <input type="number" id="rentAmount" name="rentAmount" step="0.01" value="<?= htmlspecialchars($data['rentAmount'] ?? '') ?>" />
                            <span class="error"><?= $errors['rentAmount'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="paymentSchedule">Payment Schedule:</label>
                            <select id="paymentSchedule" name="paymentSchedule">
                                <option value="">Select Schedule</option>
                                <option value="Monthly" <?= (isset($data['paymentSchedule']) && $data['paymentSchedule'] === 'Monthly') ? 'selected' : '' ?>>Monthly</option>
                                <option value="Quarterly" <?= (isset($data['paymentSchedule']) && $data['paymentSchedule'] === 'Quarterly') ? 'selected' : '' ?>>Quarterly</option>
                                <option value="Semi-Annually" <?= (isset($data['paymentSchedule']) && $data['paymentSchedule'] === 'Semi-Annually') ? 'selected' : '' ?>>Semi-Annually</option>
                            </select>
                            <span class="error"><?= $errors['paymentSchedule'] ?? '' ?></span>
                        </div>
                    </div>

                    <h2>Room Assignment</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="roomNumber">Room Number:</label>
                            <input type="text" id="roomNumber" name="roomNumber" value="<?= htmlspecialchars($data['roomNumber'] ?? '') ?>" />
                            <span class="error"><?= $errors['roomNumber'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="bedNumber">Bed Number:</label>
                            <input type="text" id="bedNumber" name="bedNumber" value="<?= htmlspecialchars($data['bedNumber'] ?? '') ?>" />
                            <span class="error"><?= $errors['bedNumber'] ?? '' ?></span>
                        </div>
                    </div>

                    <div class="form-navigation">
                        <button class="buttons" type="button" onclick="prevStep()">Back</button>
                        <input type="submit" value="Submit" class="buttons" />
                    </div>
                </div>
            </form>
        </div>
    </div>

<script>
 function updatePrograms() {
    const dept = document.getElementById('department').value;
    const programSelect = document.getElementById('program');
    let programs = [];

    switch(dept) {
        case 'CAS':
            programs = [
                'Bachelor of Arts in English Language Studies',
                'Bachelor of Arts in Foreign Languages',
                'Bachelor of Arts in Political Science',
                'Bachelor of Science in Applied Mathematics',
                'Bachelor of Science in Biology',
                'Bachelor of Science in Chemistry'
            ];
            break;
        case 'CBM':
            programs = [
                'Bachelor of Science in Business Administration',
                'Bachelor of Science in Cooperatives Management',
                'Bachelor of Science in Hospitality Management',
                'Bachelor of Science in Tourism Management'
            ];
            break;
        case 'COC':
            programs = [
                'Bachelor of Arts in Broadcasting',
                'Bachelor of Arts in Journalism',
                'Bachelor of Science in Development Communication'
            ];
            break;
        case 'COD':
            programs = [
                'Doctor of Dental Medicine'
            ];
            break;
        case 'COE':
            programs = [
                'Bachelor of Early Childhood Education',
                'Bachelor of Elementary Education',
                'Bachelor of Secondary Education',
                'Bachelor of Special Needs Education'
            ];
            break;
        case 'CICT':
            programs = [
                'Bachelor of Library and Information Science',
                'Bachelor of Science in Computer Science',
                'Bachelor of Science in Entertainment and Multimedia Computing',
                'Bachelor of Science in Information Systems',
                'Bachelor of Science in Information Technology'
            ];
            break;
        case 'CON':
            programs = [
                'Bachelor of Science in Nursing'
            ];
            break;
        case 'COP':
            programs = [
                'Bachelor of Culture and Arts Education',
                'Bachelor of Performing Arts',
                'Bachelor of Physical Education',
                'Bachelor of Science in Exercise and Sports Sciences'
            ];
            break;
        default:
            programs = [];
    }

    programSelect.innerHTML = '<option value="">Select Program</option>';
    programs.forEach(prog => {
        const option = document.createElement('option');
        option.value = prog.trim();
        option.textContent = prog;
        programSelect.appendChild(option);
    });
}

// On page load, update programs if department already selected
window.onload = () => {
    showStep(currentStep);  // existing multi-step form code
    if(document.getElementById('department').value) {
        updatePrograms();
        const selectedProgram = "<?= $data['program'] ?? '' ?>";
        if(selectedProgram) {
            document.getElementById('program').value = selectedProgram;
        }
    }
}


    // Multi-step form logic
    let currentStep = 1;
    const totalSteps = 2;

    function showStep(step) {
        for (let i = 1; i <= totalSteps; i++) {
            const stepDiv = document.getElementById('step' + i);
            if (i === step) {
                stepDiv.classList.add('active');
            } else {
                stepDiv.classList.remove('active');
            }
        }
    }

    function nextStep() {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
            window.scrollTo(0,0);
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
            window.scrollTo(0,0);
        }
    }

    window.onload = function() {
        // Show first step by default
        showStep(currentStep);

        // Populate programs if department is preselected
        if (document.getElementById('department').value) {
            updatePrograms();
        }
    }
</script>

</body>
</html>
>>>>>>> b30718f797575f8fa7d9e33aef43cc6b46613fd0
