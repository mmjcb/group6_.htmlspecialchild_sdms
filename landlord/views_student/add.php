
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

            <form action="../../landlord/actions_student/add.php" method="POST" id="leaseForm" class="student-form" novalidate>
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

                    <h2>Room Assignment</h2>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="room_id">Room Number:</label>
                            <select id="room_id" name="room_id">
                                <option value="">Select Room</option>
                                <?php for ($i = 1; $i <= 30; $i++): ?>
                                    <option value="<?= $i ?>" <?= isset($data['room_id']) && $data['room_id'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                            <span class="error"><?= $errors['room_id'] ?? '' ?></span>
                        </div>

                        <div class="form-group">
                            <label for="bed_id">Bed Number:</label>
                            <select id="bed_id" name="bed_id">
                                <option value="">Select Bed</option>
                                <!-- Options will be populated dynamically -->
                            </select>
                            <span class="error"><?= $errors['bed_id'] ?? '' ?></span>
                        </div>
                    </div>


                    <div class="form-navigation">
                        <button class="buttons" type="button" onclick="prevStep()">Back</button>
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

 function setError(inputId, message) {
     const input = document.getElementById(inputId);
     const errorSpan = input.nextElementSibling; // assumes span.error is right after input
     errorSpan.textContent = message;
 }

 function clearError(inputId) {
     setError(inputId, '');
 }

 function validateStep1() {
     let isValid = true;

     // Student ID (required)
     const studentId = document.getElementById('student_id').value.trim();
     if (!studentId) {
         setError('student_id', 'Please input Student ID');
         isValid = false;
     } else {
         clearError('student_id');
     }

     // First Name (required)
     const firstName = document.getElementById('first_name').value.trim();
     if (!firstName) {
         setError('first_name', 'Please input First Name');
         isValid = false;
     } else {
         clearError('first_name');
     }

     // Last Name (required)
     const lastName = document.getElementById('last_name').value.trim();
     if (!lastName) {
         setError('last_name', 'Please input Last Name');
         isValid = false;
     } else {
         clearError('last_name');
     }

     // Barangay (required)
     const brgy = document.getElementById('brgy').value.trim();
     if (!brgy) {
         setError('brgy', 'Please input Barangay');
         isValid = false;
     } else {
         clearError('brgy');
     }

     // Municipality (required)
     const municipality = document.getElementById('municipality').value.trim();
     if (!municipality) {
         setError('municipality', 'Please input Municipality');
         isValid = false;
     } else {
         clearError('municipality');
     }

     // Province (required)
     const province = document.getElementById('province').value.trim();
     if (!province) {
         setError('province', 'Please input Province');
         isValid = false;
     } else {
         clearError('province');
     }

     // Postal Code (4 digits integer)
     const postalCode = document.getElementById('postal_code').value.trim();
     if (!postalCode) {
         setError('postal_code', 'Please input Postal Code');
         isValid = false;
     } else if (!/^\d{4}$/.test(postalCode)) {
         setError('postal_code', 'Postal Code must be exactly 4 digits');
         isValid = false;
     } else {
         clearError('postal_code');
     }

     // Contact Number (11-digit integer)
     const contactNumber = document.getElementById('contact_number').value.trim();
     if (!contactNumber) {
         setError('contact_number', 'Please input Contact Number');
         isValid = false;
     } else if (!/^\d{11}$/.test(contactNumber)) {
         setError('contact_number', 'Contact Number must be exactly 11 digits');
         isValid = false;
     } else {
         clearError('contact_number');
     }

     // Email (valid email format)
     const email = document.getElementById('email').value.trim();
     if (!email) {
         setError('email', 'Please input Email');
         isValid = false;
     } else {
         // Basic email regex
         const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
         if (!emailRegex.test(email)) {
             setError('email', 'Invalid Email format');
             isValid = false;
         } else {
             clearError('email');
         }
     }

     // Department (required)
     const department = document.getElementById('department').value;
     if (!department) {
         setError('department', 'Please select Department');
         isValid = false;
     } else {
         clearError('department');
     }

     // Program (required)
     const program = document.getElementById('program').value;
     if (!program) {
         setError('program', 'Please select Program');
         isValid = false;
     } else {
         clearError('program');
     }

     // Year Level (required)
     const yearLevel = document.getElementById('year_level').value;
     if (!yearLevel) {
         setError('year_level', 'Please select Year Level');
         isValid = false;
     } else {
         clearError('year_level');
     }

     return isValid;
 }

 function nextStep() {
     if (validateStep1()) {
         // Hide step 1, show step 2
         document.getElementById('step1').style.display = 'none';
         document.getElementById('step2').style.display = 'block';
     }
 }

 // On page load, only show step 1
 window.addEventListener('DOMContentLoaded', () => {
     document.getElementById('step1').style.display = 'block';
     document.getElementById('step2').style.display = 'none';
 });

 function validateStep2() {
     let isValid = true;

     // Start Date
     const startDate = document.getElementById('lease_startDate').value;
     if (!startDate) {
         setError('lease_startDate', 'Start date is required');
         isValid = false;
     } else {
         clearError('lease_startDate');
     }

     // End Date
     const endDate = document.getElementById('lease_endDate').value;
     if (!endDate) {
         setError('lease_endDate', 'End date is required');
         isValid = false;
     } else if (startDate && new Date(startDate) > new Date(endDate)) {
         setError('lease_endDate', 'End date must be after or equal to start date');
         isValid = false;
     } else {
         clearError('lease_endDate');
     }

     // Room Number
     const roomId = document.getElementById('room_id').value.trim();
     if (!roomId) {
         setError('room_id', 'Room number is required');
         isValid = false;
     } else {
         clearError('room_id');
     }

     // Bed Number
     const bedId = document.getElementById('bed_id').value.trim();
     if (!bedId) {
         setError('bed_id', 'Bed number is required');
         isValid = false;
     } else {
         clearError('bed_id');
     }

     return isValid;
 }

 document.addEventListener('DOMContentLoaded', () => {
     const form = document.getElementById('leaseForm'); // Make sure form has this ID
     form.addEventListener('submit', function(e) {
         if (!validateStep2()) {
             e.preventDefault(); // Block form submission
         }
     });
 });

     function updateBeds() {
     const roomId = document.getElementById('room_id').value;
     const bedSelect = document.getElementById('bed_id');
     bedSelect.innerHTML = '<option value="">Select Bed</option>';

     if (roomId) {
     for (let i = 1; i <= 8; i++) {
     const bedId = `${roomId}B${i}`;
     const option = document.createElement('option');
     option.value = bedId;
     option.textContent = bedId;
     bedSelect.appendChild(option);
 }
 }

     // Preselect if editing existing data
     const selectedBed = "<?= $data['bed_id'] ?? '' ?>";
     if (selectedBed) {
     [...bedSelect.options].forEach((opt, i) => {
     if (opt.value === selectedBed) {
     bedSelect.selectedIndex = i;
 }
 });
 }
 }

     // Call when room changes
     document.getElementById('room_id').addEventListener('change', updateBeds);

     // Populate on page load if room_id is already selected
     window.addEventListener('DOMContentLoaded', updateBeds);

    </script>

</body>
</html>
