<?php
//$errors = [];
//$data = [];
//
//$allFields = [
//    "studentId", "firstName", "lastName", "email", "department", "program",
//    "brgy", "municipality", "province", "country", "postalCode", "yearLevel",
//    "contactNumber", "leaseId", "startDate", "endDate", "rentAmount",
//    "paymentSchedule", "roomNumber", "bedNumber"
//];
//
//if ($_SERVER["REQUEST_METHOD"] == "POST") {
//    // Trim and collect POST data
//    foreach ($allFields as $field) {
//        $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
//    }
//
//    // Validate required fields
//    foreach ($allFields as $field) {
//        if ($data[$field] === '') {
//            $errors[$field] = "This field is required.";
//        }
//    }
//
//    // Email validation
//    if (!isset($errors["email"]) && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
//        $errors["email"] = "Invalid email format.";
//    }
//
//    // Validate date formats for startDate and endDate if set and no empty errors
//    if (!isset($errors['startDate']) && !strtotime($data['startDate'])) {
//        $errors['startDate'] = "Invalid start date.";
//    }
//    if (!isset($errors['endDate']) && !strtotime($data['endDate'])) {
//        $errors['endDate'] = "Invalid end date.";
//    }
//    // Validate rentAmount as numeric positive
//    if (!isset($errors['rentAmount']) && (!is_numeric($data['rentAmount']) || $data['rentAmount'] <= 0)) {
//        $errors['rentAmount'] = "Rent amount must be a positive number.";
//    }
//
//    if (empty($errors)) {
//        echo "<p style='color: green; margin-left: 240px;'>Form submitted successfully!</p>";
//        $data = []; // clear after successful submission
//    }
//}

//if (empty($errors)) {
//    try {
//        $stmt = $pdo->prepare("
//            INSERT INTO students (
//                student_id, first_name, last_name, email, department, program,
//                barangay, municipality, province, country, postal_code,
//                year_level, contact_number, lease_id, start_date, end_date,
//                rent_amount, payment_schedule, room_number, bed_number
//            ) VALUES (
//                :studentId, :firstName, :lastName, :email, :department, :program,
//                :brgy, :municipality, :province, :country, :postalCode,
//                :yearLevel, :contactNumber, :leaseId, :startDate, :endDate,
//                :rentAmount, :paymentSchedule, :roomNumber, :bedNumber
//            )
//        ");
//
//        $stmt->execute([
//            ':studentId' => $data['studentId'],
//            ':firstName' => $data['firstName'],
//            ':lastName' => $data['lastName'],
//            ':email' => $data['email'],
//            ':department' => $data['department'],
//            ':program' => $data['program'],
//            ':brgy' => $data['brgy'],
//            ':municipality' => $data['municipality'],
//            ':province' => $data['province'],
//            ':country' => $data['country'],
//            ':postalCode' => $data['postalCode'],
//            ':yearLevel' => $data['yearLevel'],
//            ':contactNumber' => $data['contactNumber'],
//            ':leaseId' => $data['leaseId'],
//            ':startDate' => $data['startDate'],
//            ':endDate' => $data['endDate'],
//            ':rentAmount' => $data['rentAmount'],
//            ':paymentSchedule' => $data['paymentSchedule'],
//            ':roomNumber' => $data['roomNumber'],
//            ':bedNumber' => $data['bedNumber']
//        ]);
//
//        echo "<p style='color: green; margin-left: 240px;'>Form submitted and data inserted successfully!</p>";
//        $data = []; // Clear form values
//    } catch (PDOException $e) {
//        echo "<p style='color: red;'>Error inserting data: " . $e->getMessage() . "</p>";
//    }
//}
//require_once '../dbconn.php'; // Ensure this is the correct path to your dbconn.php
//$pdo = connectToDatabase(3306); // Adjust the port as necessary
//?>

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

            <form action="../../landlord/actions_student/add.php" method="POST" class="student-form" novalidate>
                <!-- STEP 1: Personal Info, Address, Contact, Education -->
                <div class="form-step" id="step1">
                    <h2>Personal Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentId">Student ID:</label>
                            <input type="text" id="student_id" name="student_id" value="<?= htmlspecialchars($data['student_id'] ?? '') ?>">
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

<!--                    <div class="form-row">-->
<!--                        <div class="form-group">-->
<!--                            <label for="country">Country:</label>-->
<!--                            <input type="text" id="country" name="country" value="--><?php //= htmlspecialchars($data['country'] ?? '') ?><!--">-->
<!--                            <span class="error">--><?php //= $errors['country'] ?? '' ?><!--</span>-->
<!--                        </div>-->

                        <div class="form-group">
                            <label for="postal_code">Postal Code:</label>
                            <input type="text" id="postal_code" name="postal_code" value="<?= htmlspecialchars($data['postalCode'] ?? '') ?>">
                            <span class="error"><?= $errors['postal_code'] ?? '' ?></span>
                        </div>
                    </div>

                    <h2>Contact Information</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="contactNumber">Contact Number:</label>
                            <input type="text" id="contact_number" name="contact_number" value="<?= htmlspecialchars($data['contactNumber'] ?? '') ?>">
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
                            <input type="text" id="lease_id" name="lease_id" value="<?= htmlspecialchars($data['lease_idd'] ?? '') ?>" />
                            <span class="error"><?= $errors['lease_id'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="startDate">Start Date:</label>
                            <input type="date" id="lease_startDate" name="lease_startDate" value="<?= htmlspecialchars($data['lease_startDate'] ?? '') ?>" />
                            <span class="error"><?= $errors['lease_startDate'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="endDate">End Date:</label>
                            <input type="date" id="lease_endDate" name="lease_endDate" value="<?= htmlspecialchars($data['lease_endDate'] ?? '') ?>" />
                            <span class="error"><?= $errors['lease_endDate'] ?? '' ?></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="rentAmount">Rent Amount:</label>
                            <input type="number" id="rent_amount" name="rent_amount" step="0.01" value="<?= htmlspecialchars($data['rent_amount'] ?? '') ?>" />
                            <span class="error"><?= $errors['rent_amount'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="paymentSchedule">Payment Schedule:</label>
                            <select id="payment_schedule" name="payment_schedule">
                                <option value="">Select Schedule</option>
                                <option value="Monthly" <?= (isset($data['payment_schedule']) && $data['payment_schedule'] === 'Monthly') ? 'selected' : '' ?>>Monthly</option>
                                <option value="Quarterly" <?= (isset($data['payment_schedule']) && $data['payment_schedule'] === 'Quarterly') ? 'selected' : '' ?>>Quarterly</option>
                                <option value="Semi-Annually" <?= (isset($data['payment_schedule']) && $data['payment_schedule'] === 'Semi-Annually') ? 'selected' : '' ?>>Semi-Annually</option>
                            </select>
                            <span class="error"><?= $errors['payment_schedule'] ?? '' ?></span>
                        </div>
                    </div>

                    <h2>Room Assignment</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="roomNumber">Room Number:</label>
                            <input type="text" id="room_id" name="room_id" value="<?= htmlspecialchars($data['room_id'] ?? '') ?>" />
                            <span class="error"><?= $errors['room_id'] ?? '' ?></span>
                        </div>
                        <div class="form-group">
                            <label for="bedNumber">Bed Number:</label>
                            <input type="text" id="bed_id" name="bed_id" value="<?= htmlspecialchars($data['bed_id'] ?? '') ?>" />
                            <span class="error"><?= $errors['bedNumberbed_id'] ?? '' ?></span>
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
