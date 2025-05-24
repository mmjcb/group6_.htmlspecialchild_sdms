// Live search functionality
document.getElementById("search-input").addEventListener("keyup", function () {
    const keyword = this.value;
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "actions_student/search.php?keyword=" + encodeURIComponent(keyword), true);
    xhr.onload = function () {
        if (this.status === 200) {
            document.getElementById("student-table-body").innerHTML = this.responseText;
        }
    };
    xhr.send();
});

// Sidebar burger menu toggle
const burgerBtn = document.getElementById('burgerBtn');
const sidebar = document.querySelector('.sidebar');
const overlay = document.getElementById('overlay');

burgerBtn.addEventListener('click', () => {
    sidebar.classList.add('open');
    overlay.classList.remove('hidden');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.add('hidden');
});