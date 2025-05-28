let currentStep = 1;
const totalSteps = 2;
let isStudentIdValid = false; // global flag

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
    } else if (!isStudentIdValid) {
        setError('student_id', 'Student ID already exists.');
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

document.addEventListener('DOMContentLoaded', () => {
    showStep(currentStep);

    const deptSelect = document.getElementById('department');
    if (deptSelect && deptSelect.value) {
        updatePrograms();

        // If you are injecting server-side value, make sure it prints safely in JS:
        const selectedProgram = "<?= addslashes($data['program'] ?? '') ?>";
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

    // Student ID validation logic moved inside DOM ready event:
    const studentIdInput = document.getElementById('student_id');
    const idFeedback = document.getElementById('idFeedback');

    if (studentIdInput) {
        studentIdInput.addEventListener('input', function () {
            const studentId = this.value.trim();
            const pattern = /^\d{4}M\d{4}$/;

            isStudentIdValid = false; // reset validity

            if (!studentId) {
                if (idFeedback) idFeedback.textContent = '';
                return;
            }

            if (!pattern.test(studentId)) {
                if (idFeedback) {
                    idFeedback.textContent = 'Invalid format. Use YYYYMXXXX (e.g., 2023M3481)';
                    idFeedback.style.color = 'red';
                }
                return;
            }

            fetch('../actions_student/add.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'checkStudentId',
                    student_id: studentId
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        if (idFeedback) {
                            idFeedback.textContent = 'Student ID already exists';
                            idFeedback.style.color = 'red';
                        }
                        isStudentIdValid = false;
                    } else {
                        if (idFeedback) {
                            idFeedback.textContent = 'Student ID is available';
                            idFeedback.style.color = 'green';
                        }
                        isStudentIdValid = true;
                    }
                })
                .catch(() => {
                    if (idFeedback) {
                        idFeedback.textContent = 'Error checking Student ID';
                        idFeedback.style.color = 'red';
                    }
                    isStudentIdValid = false;
                });
        });
    }

    // Navigation buttons event listeners
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');

    if (nextBtn) nextBtn.addEventListener('click', nextStep);
    if (prevBtn) prevBtn.addEventListener('click', prevStep);
    
});

document.addEventListener('DOMContentLoaded', () => {
  const burgerBtn = document.getElementById('burger-btn');
  const sidebar = document.querySelector('.sidebar');
  const overlay = document.getElementById('overlay');

  function openSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('active');
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
  }

  burgerBtn.addEventListener('click', () => {
    if (sidebar.classList.contains('open')) {
      closeSidebar();
    } else {
      openSidebar();
    }
  });

  overlay.addEventListener('click', closeSidebar);

  // Optional: close sidebar on window resize above mobile breakpoint
  window.addEventListener('resize', () => {
    if (window.innerWidth > 767) {
      closeSidebar();
    }
  });
});
