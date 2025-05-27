document.addEventListener('DOMContentLoaded', () => {
  // Modal elements
  const modal = document.getElementById('forgotPasswordModal');
  const openBtn = document.getElementById('forgotPasswordLink');
  const closeBtn = document.getElementById('modalCloseBtn');

  // Step containers
  const step1 = document.getElementById('step1');
  const step2 = document.getElementById('step2');
  const step3 = document.getElementById('step3');

  // Error/success messages
  const step1_error = document.getElementById('step1_error');
  const step2_error = document.getElementById('step2_error');
  const step3_error = document.getElementById('step3_error');
  const step3_success = document.getElementById('step3_success');

  // Inputs
  const inputUsername = document.getElementById('fp_username');
  const inputEmail = document.getElementById('fp_email');
  const inputNewPass = document.getElementById('fp_new_password');
  const inputConfirmPass = document.getElementById('fp_confirm_password');

  // Buttons
  const step1NextBtn = document.getElementById('step1_next');
  const step2NextBtn = document.getElementById('step2_next');
  const step2BackBtn = document.getElementById('step2_back');
  const step3BackBtn = document.getElementById('step3_back');
  const step3ResetBtn = document.getElementById('step3_reset');

  // Open modal and reset everything
  openBtn.addEventListener('click', (e) => {
    e.preventDefault();
    openModal();
  });

  // Close modal
  closeBtn.addEventListener('click', closeModal);

  // Close modal when clicking outside modal content
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  function openModal() {
    modal.classList.add('show');
    showStep(1);
    clearMessages();
    clearInputs();
  }

  function closeModal() {
    modal.classList.remove('show');
  }

  // Show only the specified step, hide others
  function showStep(stepNum) {
    step1.classList.toggle('hidden', stepNum !== 1);
    step2.classList.toggle('hidden', stepNum !== 2);
    step3.classList.toggle('hidden', stepNum !== 3);
    clearMessages();
  }

  // Clear all error and success messages
  function clearMessages() {
    step1_error.textContent = '';
    step2_error.textContent = '';
    step3_error.textContent = '';
    step3_success.textContent = '';
  }

  // Clear all input fields
  function clearInputs() {
    inputUsername.value = '';
    inputEmail.value = '';
    inputNewPass.value = '';
    inputConfirmPass.value = '';
  }

  // Step 1: Check username via AJAX
  step1NextBtn.addEventListener('click', () => {
    const username = inputUsername.value.trim();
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
            step1_error.textContent = data.message || 'Error checking username.';
          }
        })
        .catch(() => {
          step1_error.textContent = 'Network error. Please try again.';
        });
  });

  // Step 2: Verify email via AJAX
  step2NextBtn.addEventListener('click', () => {
    const email = inputEmail.value.trim();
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
            step2_error.textContent = data.message || 'Email verification failed.';
          }
        })
        .catch(() => {
          step2_error.textContent = 'Network error. Please try again.';
        });
  });

  // Step 2 back button
  step2BackBtn.addEventListener('click', () => {
    showStep(1);
  });

  // Step 3 back button
  step3BackBtn.addEventListener('click', () => {
    showStep(2);
  });

  // Step 3: Reset password
  step3ResetBtn.addEventListener('click', () => {
    const newPassword = inputNewPass.value;
    const confirmPassword = inputConfirmPass.value;

    if (!newPassword || !confirmPassword) {
      step3_error.textContent = 'Please fill out all password fields.';
      step3_success.textContent = '';
      return;
    }
    if (newPassword !== confirmPassword) {
      step3_error.textContent = 'Passwords do not match.';
      step3_success.textContent = '';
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
            step3_error.textContent = '';
            step3_success.textContent = data.message || 'Password reset successful!';
            setTimeout(() => {
              closeModal();
            }, 2500);
          } else {
            step3_error.textContent = data.message || 'Failed to reset password.';
            step3_success.textContent = '';
          }
        })
        .catch(() => {
          step3_error.textContent = 'Network error. Please try again.';
          step3_success.textContent = '';
        });
  });
});
