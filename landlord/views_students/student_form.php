<?php
$errors = [];
$data = [];

// All fields are now required
$allFields = [
    "studentId", "firstName", "lastName", "email", "department", "program",
    "brgy", "municipality", "province", "country", "postalCode", "yearLevel"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Trim and collect POST data for all fields
    foreach ($allFields as $field) {
        $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
        if ($data[$field] === '') {
            $errors[$field] = "This field is required.";
        }
    }

    // Validate email format if no empty email error
    if (!isset($errors["email"]) && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
    }

    // If no errors, process data
    if (empty($errors)) {
        echo "<p style='color: green;'>Form submitted successfully!</p>";
        // Clear the form data (optional)
        $data = [];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Room Application Form</title>
    <style>
        body {
            font-family: Poppins, sans-serif;
            font-size: 12px;
        }
        select, option, input {
            font-family: inherit;
            font-size: inherit;
            margin-bottom: 4px;
        }
        .error {
            color: red;
            font-size: 11px;
            margin-left: 5px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
    </style>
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

<form method="POST" action="">

    <!-- Student Info -->
    <label for="studentId">Student ID:</label>
    <input type="text" id="studentId" name="studentId" value="<?= isset($data['studentId']) ? htmlspecialchars($data['studentId']) : '' ?>">
    <span class="error"><?= isset($errors['studentId']) ? $errors['studentId'] : '' ?></span><br>

    <label for="firstName">First Name:</label>
    <input type="text" id="firstName" name="firstName" value="<?= isset($data['firstName']) ? htmlspecialchars($data['firstName']) : '' ?>">
    <span class="error"><?= isset($errors['firstName']) ? $errors['firstName'] : '' ?></span><br>

    <label for="lastName">Last Name:</label>
    <input type="text" id="lastName" name="lastName" value="<?= isset($data['lastName']) ? htmlspecialchars($data['lastName']) : '' ?>">
    <span class="error"><?= isset($errors['lastName']) ? $errors['lastName'] : '' ?></span><br>

    <!-- Address -->
    <label for="brgy">Barangay:</label>
    <input type="text" id="brgy" name="brgy" value="<?= isset($data['brgy']) ? htmlspecialchars($data['brgy']) : '' ?>">
    <span class="error"><?= isset($errors['brgy']) ? $errors['brgy'] : '' ?></span><br>

    <label for="municipality">Municipality:</label>
    <input type="text" id="municipality" name="municipality" value="<?= isset($data['municipality']) ? htmlspecialchars($data['municipality']) : '' ?>">
    <span class="error"><?= isset($errors['municipality']) ? $errors['municipality'] : '' ?></span><br>

    <label for="province">Province:</label>
    <input type="text" id="province" name="province" value="<?= isset($data['province']) ? htmlspecialchars($data['province']) : '' ?>">
    <span class="error"><?= isset($errors['province']) ? $errors['province'] : '' ?></span><br>

    <label for="country">Country:</label>
    <input type="text" id="country" name="country" value="<?= isset($data['country']) ? htmlspecialchars($data['country']) : '' ?>">
    <span class="error"><?= isset($errors['country']) ? $errors['country'] : '' ?></span><br>

    <label for="postalCode">Postal Code:</label>
    <input type="text" id="postalCode" name="postalCode" value="<?= isset($data['postalCode']) ? htmlspecialchars($data['postalCode']) : '' ?>">
    <span class="error"><?= isset($errors['postalCode']) ? $errors['postalCode'] : '' ?></span><br>

    <!-- Contact and Academic Info -->
    <label for="email">Email Address:</label>
    <input type="text" id="email" name="email" value="<?= isset($data['email']) ? htmlspecialchars($data['email']) : '' ?>">
    <span class="error"><?= isset($errors['email']) ? $errors['email'] : '' ?></span><br>

    <label for="department">Department:</label>
    <select id="department" name="department" onchange="updatePrograms()">
        <option value="">Select Department</option>
        <option value="CICT" <?= (isset($data['department']) && $data['department'] === 'CICT') ? 'selected' : '' ?>>College of Information and Communication Technology</option>
        <option value="COE" <?= (isset($data['department']) && $data['department'] === 'COE') ? 'selected' : '' ?>>College of Education</option>
    </select>
    <span class="error"><?= isset($errors['department']) ? $errors['department'] : '' ?></span><br>

    <label for="program">Program:</label>
    <select id="program" name="program">
        <option value="">Select Program</option>
    </select>
    <span class="error"><?= isset($errors['program']) ? $errors['program'] : '' ?></span><br>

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
    <span class="error"><?= isset($errors['yearLevel']) ? $errors['yearLevel'] : '' ?></span><br><br>

    <input type="submit" value="Next">
</form>

</body>
</html>
