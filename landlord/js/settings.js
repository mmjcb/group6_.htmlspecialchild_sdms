document.addEventListener('DOMContentLoaded', () => {
    const burgerBtn = document.getElementById('burgerBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const openUsernameModalBtn = document.querySelector('.open-username-modal-btn');
    const openPasswordModalBtn = document.getElementById('openPasswordModal');
    const closeBtns = document.querySelectorAll('.close-btn');
    const modals = document.querySelectorAll('.modal');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        checkOverlayState();
    }

    function openModal(modalId) {
        document.getElementById(modalId).classList.add('show');
        overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeModals() {
        modals.forEach(modal => modal.classList.remove('show'));
        checkOverlayState();
    }

    function checkOverlayState() {
        const anyModalOpen = Array.from(modals).some(modal => modal.classList.contains('show'));
        const sidebarOpen = sidebar.classList.contains('open');

        if (!anyModalOpen && !sidebarOpen) {
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    burgerBtn?.addEventListener('click', openSidebar);

    overlay?.addEventListener('click', () => {
        closeSidebar();
        closeModals();
    });

    closeBtns.forEach(btn => {
        btn.addEventListener('click', closeModals);
    });

    window.addEventListener('click', (e) => {
        modals.forEach(modal => {
            if (e.target === modal) {
                modal.classList.remove('show');
                checkOverlayState();
            }
        });
    });

    openUsernameModalBtn?.addEventListener('click', () => openModal('usernameModal'));
    openPasswordModalBtn?.addEventListener('click', () => openModal('passwordModal'));
});
