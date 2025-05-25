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

// Open modal and inject student ID
document.addEventListener('click', function (e) {
    if (e.target.closest('.delete-btn')) {
        const btn = e.target.closest('.delete-btn');
        const studentId = btn.dataset.id;
        document.getElementById('deleteStudentId').value = studentId;
        document.getElementById('deleteModal').classList.remove('hidden');
        overlay.classList.remove('hidden');
    }
});

// Cancel modal
document.getElementById('cancelDeleteBtn').addEventListener('click', () => {
    document.getElementById('deleteModal').classList.add('hidden');
    overlay.classList.add('hidden');
});

// Also hide modal if overlay is clicked (optional UX)
overlay.addEventListener('click', () => {
    document.getElementById('deleteModal').classList.add('hidden');
    overlay.classList.add('hidden');
    sidebar.classList.remove('open'); // keep existing sidebar behavior
});
