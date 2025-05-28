// Live search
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
    const burgerBtn = document.querySelector('.burger-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.createElement('div');
    overlay.classList.add('overlay');
    document.body.appendChild(overlay);

    burgerBtn.addEventListener('click', () => {
        sidebar.classList.add('open');
        overlay.classList.add('show');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    });

overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.add('hidden');

    // If modal is open, close it too
    const modal = document.getElementById('deleteModal');
    if (modal) modal.classList.add('hidden');
});

// Modal logic (if modal exists)
const cancelBtn = document.getElementById('cancelDeleteBtn');
if (cancelBtn) {
    cancelBtn.addEventListener('click', () => {
        document.getElementById('deleteModal').classList.add('hidden');
        overlay.classList.add('hidden');
    });
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.delete-btn');
    if (btn) {
        const studentId = btn.dataset.id;
        document.getElementById('deleteStudentId').value = studentId;
        document.getElementById('deleteModal').classList.remove('hidden');
        overlay.classList.remove('hidden');
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("deleteModal");
    const studentIdInput = document.getElementById("deleteStudentId");
    const deleteMessage = document.getElementById("deleteMessage");
    const cancelBtn = modal.querySelector(".cancel-btn");

    document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            const id = this.getAttribute("data-id");
            const name = this.getAttribute("data-name");
            studentIdInput.value = id;
            deleteMessage.textContent = `Are you sure you want to delete ${name}?`;
            modal.classList.remove("hidden");
        });
    });

    cancelBtn.addEventListener("click", () => {
        modal.classList.add("hidden");
    });

    // Optional: close modal on ESC
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            modal.classList.add("hidden");
        }
    });
});