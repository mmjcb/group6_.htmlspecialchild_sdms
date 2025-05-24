<?php
include '../../dbconn.php';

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
            <li><a href="../logout.php">Logout</a></li>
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

    <script>
        function updatePrograms() {
            const dept = document.getElementById('department').value;
            const programSelect = document.getElementById('program');
            let programs = [];

            switch (dept) {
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
                    programs = ['Doctor of Dental Medicine'];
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
                    programs = ['Bachelor of Science in Nursing'];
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

        function showStep(step) {
            const totalSteps = 2;
            for (let i = 1; i <= totalSteps; i++) {
                const stepDiv = document.getElementById('step' + i);
                if (stepDiv) {
                    stepDiv.classList.toggle('active', i === step);
                }
            }
            window.scrollTo(0, 0);
        }

        function setError(inputId, message) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const errorSpan = input.nextElementSibling;
            if (errorSpan) {
                errorSpan.textContent = message;
            }
        }

        function clearError(inputId) {
            setError(inputId, '');
        }

        function validateStep1() {
            let isValid = true;
            const studentId = document.getElementById('student_id').value.trim();
            const studentIdPattern = /^\d{4}M\d{4}$/;

            if (!studentId) {
                setError('student_id', 'Please input Student ID');
                isValid = false;
            } else if (!studentIdPattern.test(studentId)) {
                setError('student_id', 'Invalid format. Use YYYYMXXXX (e.g., 2023M3481)');
                isValid = false;
            } else {
                clearError('student_id');
            }

            const requiredFields = [
                ['first_name', 'First Name'],
                ['last_name', 'Last Name'],
                ['brgy', 'Barangay'],
                ['municipality', 'Municipality'],
                ['province', 'Province'],
                ['contact_number', 'Contact Number'],
                ['email', 'Email'],
                ['department', 'Department'],
                ['program', 'Program'],
                ['year_level', 'Year Level']
            ];

            requiredFields.forEach(([id, label]) => {
                const value = document.getElementById(id)?.value.trim() || '';
                if (!value) {
                    setError(id, `Please input ${label}`);
                    isValid = false;
                } else {
                    clearError(id);
                }
            });

            const postalCode = document.getElementById('postal_code')?.value.trim() || '';
            if (!/^\d{4}$/.test(postalCode)) {
                setError('postal_code', 'Postal Code must be exactly 4 digits');
                isValid = false;
            } else {
                clearError('postal_code');
            }

            const contact = document.getElementById('contact_number')?.value.trim() || '';
            if (!/^\d{11}$/.test(contact)) {
                setError('contact_number', 'Contact Number must be exactly 11 digits');
                isValid = false;
            }

            const email = document.getElementById('email')?.value.trim() || '';
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                setError('email', 'Invalid Email format');
                isValid = false;
            }

            return isValid;
        }

        function validateStep2() {
            let isValid = true;

            const start = document.getElementById('lease_startDate')?.value;
            const end = document.getElementById('lease_endDate')?.value;

            if (!start) {
                setError('lease_startDate', 'Start date is required');
                isValid = false;
            } else {
                clearError('lease_startDate');
            }

            if (!end) {
                setError('lease_endDate', 'End date is required');
                isValid = false;
            } else if (start && new Date(start) > new Date(end)) {
                setError('lease_endDate', 'End date must be after or equal to start date');
                isValid = false;
            } else {
                clearError('lease_endDate');
            }

            const room = document.getElementById('room_id')?.value.trim() || '';
            const bed = document.getElementById('bed_id')?.value.trim() || '';

            if (!room) {
                setError('room_id', 'Room number is required');
                isValid = false;
            } else {
                clearError('room_id');
            }

            if (!bed) {
                setError('bed_id', 'Bed number is required');
                isValid = false;
            } else {
                clearError('bed_id');
            }

            return isValid;
        }

        function nextStep() {
            if (currentStep === 1 && !validateStep1()) return;
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        }

        function populateRooms() {
            const roomSelect = document.getElementById('room_id');
            roomSelect.innerHTML = '<option value="">Select Room</option>';

            fetch('../actions_student/add.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'getRooms' })
            })
                .then(response => response.json())
                .then(rooms => {
                    rooms.forEach(room => {
                        const option = document.createElement('option');
                        option.value = room.room_id;
                        option.textContent = room.room_id;
                        roomSelect.appendChild(option);
                    });
                });
        }

        function updateBeds() {
            const roomId = document.getElementById('room_id').value;
            const bedSelect = document.getElementById('bed_id');

            bedSelect.innerHTML = '<option value="">Select Bed</option>';

            if (!roomId) return;

            fetch('../actions_student/add.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'getBeds',
                    room_id: roomId
                })
            })
                .then(response => response.json())
                .then(beds => {
                    beds.forEach(bed => {
                        const option = document.createElement('option');
                        option.value = bed.bed_id;
                        option.textContent = bed.bed_id;
                        bedSelect.appendChild(option);
                    });
                });
        }

        let currentStep = 1;
        const totalSteps = 2;

        document.addEventListener('DOMContentLoaded', () => {
            showStep(currentStep);

            const deptSelect = document.getElementById('department');
            if (deptSelect && deptSelect.value) {
                updatePrograms();
                const selectedProgram = "<?= $data['program'] ?? '' ?>";
                if (selectedProgram) {
                    const programSelect = document.getElementById('program');
                    if (programSelect) programSelect.value = selectedProgram;
                }
            }

            populateRooms();
            updateBeds();

            const roomSelect = document.getElementById('room_id');
            if (roomSelect) {
                roomSelect.addEventListener('change', updateBeds);
            }

            if (deptSelect) {
                deptSelect.addEventListener('change', updatePrograms);
            }

            const form = document.getElementById('leaseForm');
            if (form) {
                form.addEventListener('submit', e => {
                    if (currentStep === 2 && !validateStep2()) {
                        e.preventDefault();
                    }
                });
            }

            // Sidebar toggling
            const burgerBtn = document.getElementById('burger-btn');
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.getElementById('overlay');

            burgerBtn.addEventListener('click', function () {
                sidebar.classList.add('active');
                overlay.style.display = 'block';
            });

            overlay.addEventListener('click', function () {
                sidebar.classList.remove('active');
                overlay.style.display = 'none';
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    sidebar.classList.remove('active');
                    overlay.style.display = 'none';
                }
            });
        });
    </script>


</body>
</html>
