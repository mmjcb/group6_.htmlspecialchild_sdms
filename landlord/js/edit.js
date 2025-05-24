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

// Listen for department changes
document.getElementById('department').addEventListener('change', updatePrograms);

// Optionally update on page load
window.onload = () => {
    updatePrograms();
};

// On page load, update programs if department already selected
window.onload = () => {
    showStep(currentStep);

    const dept = document.getElementById('department').value;
    const selectedProgram = "<?= $data['program'] ?? '' ?>";

    if (dept) {
        updatePrograms();

        // Wait a short moment to ensure options are populated
        setTimeout(() => {
            const programSelect = document.getElementById('program');
            [...programSelect.options].forEach((opt, i) => {
                if (opt.value === "<?= $data['program'] ?? '' ?>") {
                    programSelect.selectedIndex = i;
                }
            });
        }, 200);

    }
};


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

function validateStep1() {
    let isValid = true;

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

function setError(fieldId, message) {
    // Find the error element next to the input field
    const errorElem = document.querySelector(`#${fieldId} ~ .error`);
    if (errorElem) {
        errorElem.textContent = message;
        errorElem.style.color = 'red';
    }
}

function clearError(fieldId) {
    const errorElem = document.querySelector(`#${fieldId} ~ .error`);
    if (errorElem) {
        errorElem.textContent = '';
    }
}



