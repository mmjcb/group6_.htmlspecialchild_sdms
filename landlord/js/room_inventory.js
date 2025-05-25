document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("bedModal");
    const modalBody = document.getElementById("modal-body");
    const closeBtn = document.querySelector(".close-btn");

    const burgerBtn = document.getElementById("burger-btn");
    const sidebar = document.querySelector(".sidebar");
    const overlay = document.querySelector(".overlay");

    const searchInput = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterSelect');
    const roomCards = document.querySelectorAll('.room-card');

    // === SIDEBAR TOGGLE ===
    if (burgerBtn && sidebar && overlay) {
        burgerBtn.addEventListener("click", () => {
            sidebar.classList.toggle("active");
            overlay.classList.toggle("active");
        });

        overlay.addEventListener("click", () => {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
        });
    }

    // === MODAL OPEN ===
    document.querySelectorAll(".view-btn").forEach(button => {
        button.addEventListener("click", function () {

            const roomId = this.getAttribute("data-room-id");
            if (!roomId || !modal || !modalBody) return;

            modal.style.display = "block";
            modalBody.innerHTML = "Loading...";

            fetch(`../landlord/views_bed/view.php?room_id=${roomId}`)
                .then(res => res.text())
                .then(html => modalBody.innerHTML = html)
                .catch(() => modalBody.innerHTML = "<p>Error loading beds.</p>");
        });
    });

    // === MODAL CLOSE ===
    closeBtn?.addEventListener("click", () => {
        modal.style.display = "none";
    });

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    });

    // === FILTER & SEARCH ===
    function filterRooms() {
        const query = searchInput?.value.trim().toLowerCase() || "";
        const filter = filterSelect?.value || "all";

        roomCards.forEach(card => {
            const name = card.dataset.name?.toLowerCase() || "";
            const available = card.dataset.available;
            const occupied = card.dataset.occupied;

            const matchesSearch = name.includes(query);
            const matchesFilter =
                filter === 'all' ||
                (filter === 'available' && available === 'yes') ||
                (filter === 'occupied' && occupied === 'yes');

            card.style.display = matchesSearch && matchesFilter ? 'flex' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterRooms);
    if (filterSelect) filterSelect.addEventListener('change', filterRooms);
});
