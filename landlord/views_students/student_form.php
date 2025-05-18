<?php
$errors = [];
$data = [];

$allFields = [
    "studentId", "firstName", "lastName", "email", "department", "program",
    "brgy", "municipality", "province", "country", "postalCode", "yearLevel"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($allFields as $field) {
        $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
        if ($data[$field] === '') {
            $errors[$field] = "This field is required.";
        }
    }

    if (!isset($errors["email"]) && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    if (empty($errors)) {
        echo "<p style='color: green; margin-left: 240px;'>Form submitted successfully!</p>";
        $data = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CTRL+Room</title>
    <link rel="stylesheet" href="../css/student_form.css">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">
    <script>
        const programs = {
            CICT: ["BSIT", "BSIS", "BSCS", "BSEMC", "BLIS"],
            COE: ["BEED", "BSED Mathematics", "BSED Science", "BSED English"]
        };

        function updatePrograms() {
            const dept = document.getElementById("department").value;
            const programSelect = document.getElementById("program");
            programSelect.innerHTML = "<option value=''>Select Program</option>";

            if (programs[dept]) {
                programs[dept].forEach(program => {
                    const opt = document.createElement("option");
                    opt.value = program;
                    opt.text = program;
                    programSelect.add(opt);
                });
            }
        }

        window.onload = function() {
            <?php if (!empty($data['department'])): ?>
                document.getElementById("department").value = "<?= htmlspecialchars($data['department']) ?>";
                updatePrograms();
                document.getElementById("program").value = "<?= htmlspecialchars($data['program']) ?>";
            <?php endif; ?>
        };
    </script>
</head>
<body>
    <div class="layout">
        <div class="sidebar">
            <img src="/images/ctrlroom l.png" alt="logo" class="logo">
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="student_inventory.php">Students</a></li>
                <li><a href="room_inventory.php">Room</a></li>
                <li><a href="payments.php">Payments</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <form method="POST" action="">
                <label for="studentId">Student ID:</label>
                <input type="text" id="studentId" name="studentId" value="<?= htmlspecialchars($data['studentId'] ?? '') ?>">
                <span class="error"><?= $errors['studentId'] ?? '' ?></span>

                <label for="firstName">First Name:</label>
                <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($data['firstName'] ?? '') ?>">
                <span class="error"><?= $errors['firstName'] ?? '' ?></span>

                <label for="lastName">Last Name:</label>
                <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($data['lastName'] ?? '') ?>">
                <span class="error"><?= $errors['lastName'] ?? '' ?></span>

                <label for="brgy">Barangay:</label>
                <input type="text" id="brgy" name="brgy" value="<?= htmlspecialchars($data['brgy'] ?? '') ?>">
                <span class="error"><?= $errors['brgy'] ?? '' ?></span>

                <label for="municipality">Municipality:</label>
                <input type="text" id="municipality" name="municipality" value="<?= htmlspecialchars($data['municipality'] ?? '') ?>">
                <span class="error"><?= $errors['municipality'] ?? '' ?></span>

                <label for="province">Province:</label>
                <input type="text" id="province" name="province" value="<?= htmlspecialchars($data['province'] ?? '') ?>">
                <span class="error"><?= $errors['province'] ?? '' ?></span>

                <label for="country">Country:</label>
                <input type="text" id="country" name="country" value="<?= htmlspecialchars($data['country'] ?? '') ?>">
                <span class="error"><?= $errors['country'] ?? '' ?></span>

                <label for="postalCode">Postal Code:</label>
                <input type="text" id="postalCode" name="postalCode" value="<?= htmlspecialchars($data['postalCode'] ?? '') ?>">
                <span class="error"><?= $errors['postalCode'] ?? '' ?></span>

                <label for="email">Email Address:</label>
                <input type="text" id="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>">
                <span class="error"><?= $errors['email'] ?? '' ?></span>

                <label for="department">Department:</label>
                <select id="department" name="department" onchange="updatePrograms()">
                    <option value="">Select Department</option>
                    <option value="CICT" <?= (isset($data['department']) && $data['department'] === 'CICT') ? 'selected' : '' ?>>College of Information and Communication Technology</option>
                    <option value="COE" <?= (isset($data['department']) && $data['department'] === 'COE') ? 'selected' : '' ?>>College of Education</option>
                </select>
                <span class="error"><?= $errors['department'] ?? '' ?></span>

                <label for="program">Program:</label>
                <select id="program" name="program">
                    <option value="">Select Program</option>
                </select>
                <span class="error"><?= $errors['program'] ?? '' ?></span>

                <label for="yearLevel">Year Level:</label>
                <select id="yearLevel" name="yearLevel">
                    <option value="">Select Year Level</option>
                    <?php
                    $years = ["1st Year", "2nd Year", "3rd Year", "4th Year"];
                    foreach ($years as $year) {
                        $selected = (isset($data['yearLevel']) && $data['yearLevel'] === $year) ? 'selected' : '';
                        echo "<option value=\"$year\" $selected>$year</option>";
                    }
                    ?>
                </select>
                <span class="error"><?= $errors['yearLevel'] ?? '' ?></span>

                <br><br>
                <input type="submit" value="Next" class="submit-btn" />
            </form>
        </div>
    </div>
</body>
</html>
