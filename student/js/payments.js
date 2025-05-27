// Sidebar toggle code
const burgerBtn = document.getElementById('burgerBtn');
const sidebar = document.querySelector('.sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

burgerBtn?.addEventListener('click', () => {
    sidebar.classList.toggle('active');
    sidebarOverlay.classList.toggle('active');
});

sidebarOverlay?.addEventListener('click', () => {
    sidebar.classList.remove('active');
    sidebarOverlay.classList.remove('active');
});

function openModal() {
    document.getElementById("paymentModal").style.display = "block";
}

function closeModal() {
    document.getElementById("paymentModal").style.display = "none";
}

function closeSuccessModal() {
    document.getElementById("successModal").style.display = "none";
}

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

function search(input) {
    var table = document.getElementById('paymentHistory');

    if (input.length === 0) {
        document.getElementById('results').innerHTML = "";
        table.style.display = 'table';
        return;
    }

    table.style.display = 'none';

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById('results').innerHTML = this.responseText;
        }
    }
    xhr.open('GET', 'actions_payments/search.php?keyword=' + encodeURIComponent(input), true);
    xhr.send();
}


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


function search(input) {
    var table = document.getElementById('paymentHistory');

    if (input.length === 0) {
        document.getElementById('results').innerHTML = "";
        table.style.display = 'table';
        return;
    }

    table.style.display = 'none';

    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            document.getElementById('results').innerHTML = this.responseText;
        }
    }
    xhr.open('GET', 'actions_payments/search.php?keyword=' + encodeURIComponent(input), true);
    xhr.send();
}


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



