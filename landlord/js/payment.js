document.addEventListener("DOMContentLoaded", function () {
    // Live Search
    const searchInput = document.getElementById("search-input");
    const tableBody = document.getElementById("student-table-body");

    if (searchInput && tableBody) {
        searchInput.addEventListener("keyup", function () {
            const keyword = this.value.trim();
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "actions_student/search.php?keyword=" + encodeURIComponent(keyword), true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    tableBody.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        });
    }

    // Burger Menu Toggle
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.querySelector('.sidebar'); // FIXED
    const overlay = document.getElementById('overlay');

    if (burgerBtn && sidebar && overlay) {
        burgerBtn.addEventListener('click', () => {
            sidebar.classList.add('open');
            overlay.classList.remove('hidden');
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.add('hidden');
        });
    }
});
