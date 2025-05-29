function openModal() {
    document.getElementById("paymentModal").style.display = "block";
}

function closeModal() {
    document.getElementById("paymentModal").style.display = "none";
}

function closeSuccessModal() {
    document.getElementById("successModal").style.display = "none";
}

// Close modals when clicking outside
window.onclick = function (event) {
    const paymentModal = document.getElementById("paymentModal");
    const successModal = document.getElementById("successModal");

    if (event.target === paymentModal) {
        paymentModal.style.display = "none";
    }
    if (event.target === successModal) {
        successModal.style.display = "none";
    }
};

// AJAX search function
function search(input) {
    const table = document.getElementById('paymentHistory');
    const results = document.getElementById('results');

    if (input.length === 0) {
        results.innerHTML = "";
        table.style.display = 'table';
        return;
    }

    table.style.display = 'none';

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            results.innerHTML = this.responseText;
        }
    };
    xhr.open('GET', 'actions_payments/search.php?keyword=' + encodeURIComponent(input), true);
    xhr.send();
}

// Sidebar toggle for mobile
const burgerBtn = document.getElementById('burgerBtn');
const sidebar = document.querySelector('.sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

burgerBtn.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
});

sidebarOverlay.addEventListener('click', () => {
    sidebar.classList.remove('active');
    sidebarOverlay.classList.remove('active');
});
