const searchInput = document.getElementById('searchInput');
const filterSelect = document.getElementById('filterSelect');
const roomCards = document.querySelectorAll('.room-card');

function filterRooms() {
    const query = searchInput.value.trim().toLowerCase();
    const filter = filterSelect.value;

    roomCards.forEach(card => {
        const name = card.dataset.name;         // room_id (lowercase)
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

searchInput.addEventListener('input', filterRooms);
filterSelect.addEventListener('change', filterRooms);

    // Sidebar toggle
    const burgerBtn = document.getElementById('burger-btn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.overlay');

    burgerBtn.addEventListener('click', () => {
        sidebar.classList.add('active');
        overlay.classList.add('active');
    });

    overlay.addEventListener('click', () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });