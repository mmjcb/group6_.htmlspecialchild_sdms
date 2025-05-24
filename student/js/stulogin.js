const modal = document.getElementById('forgotPasswordModal');
const closeBtn = document.getElementById('modalCloseBtn');
const forgotPasswordLink = document.getElementById('forgotPasswordLink');

const step1 = document.getElementById('step1');
const step2 = document.getElementById('step2');
const step3 = document.getElementById('step3');

const step1_error = document.getElementById('step1_error');
const step2_error = document.getElementById('step2_error');
const step3_error = document.getElementById('step3_error');
const step3_success = document.getElementById('step3_success');

forgotPasswordLink.addEventListener('click', e => {
    e.preventDefault();
    openModal();
});

closeBtn.addEventListener('click', () => {
    closeModal();
});

window.addEventListener('click', (e) => {
    if (e.target === modal) {
        closeModal();
    }
});

function openModal() {
    modal.style.display = 'block';
    showStep(1);
    clearMessages();
    clearInputs();
}

function closeModal() {
    modal.style.display = 'none';
}

function showStep(num) {
    step1.classList.toggle('hidden', num !== 1);
    step2.classList.toggle('hidden', num !== 2);
    step3.classList.toggle('hidden', num !== 3);
    clearMessages();
}

function clearMessages() {
    step1_error.textContent = '';
    step2_error.textContent = '';
    step3_error.textContent = '';
    step3_success.textContent = '';
}

function clearInputs() {
    document.getElementById('fp_username').value = '';
    document.getElementById('fp_email').value = '';
    document.getElementById('fp_new_password').value = '';
    document.getElementById('fp_confirm_password').value = '';
}

// Step 1: Check username
document.getElementById('step1_next').addEventListener('click', () => {
    const username = document.getElementById('fp_username').value.trim();
    if (!username) {
        step1_error.textContent = 'Please enter your username.';
        return;
    }
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({
            ajax_action: 'check_username',
            username: username
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showStep(2);
            } else {
                step1_error.textContent = data.message;
            }
        })
        .catch(() => {
            step1_error.textContent = 'An error occurred. Please try again.';
        });
});

// Step 2: Back and Verify Email
document.getElementById('step2_back').addEventListener('click', () => {
    showStep(1);
});
document.getElementById('step2_next').addEventListener('click', () => {
    const email = document.getElementById('fp_email').value.trim();
    if (!email) {
        step2_error.textContent = 'Please enter your email address.';
        return;
    }
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({
            ajax_action: 'verify_email',
            email: email
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showStep(3);
            } else {
                step2_error.textContent = data.message;
            }
        })
        .catch(() => {
            step2_error.textContent = 'An error occurred. Please try again.';
        });
});

// Step 3: Back and Reset Password
document.getElementById('step3_back').addEventListener('click', () => {
    showStep(2);
});
document.getElementById('step3_reset').addEventListener('click', () => {
    const newPassword = document.getElementById('fp_new_password').value;
    const confirmPassword = document.getElementById('fp_confirm_password').value;
    if (!newPassword || !confirmPassword) {
        step3_error.textContent = 'Please fill out both password fields.';
        return;
    }
    if (newPassword !== confirmPassword) {
        step3_error.textContent = 'Passwords do not match.';
        return;
    }
    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({
            ajax_action: 'reset_password',
            new_password: newPassword,
            confirm_password: confirmPassword
        })
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                step3_success.textContent = data.message;
                step3_error.textContent = '';
                setTimeout(() => closeModal(), 2000);
            } else {
                step3_error.textContent = data.message;
            }
        })
        .catch(() => {
            step3_error.textContent = 'An error occurred. Please try again.';
        });
});