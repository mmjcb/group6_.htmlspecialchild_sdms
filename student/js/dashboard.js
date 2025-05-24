const burgerBtn = document.getElementById('burger-btn');
const sidebar = document.querySelector('.sidebar');
const overlay = document.createElement('div');
overlay.id = 'sidebar-overlay';
overlay.className = 'sidebar-overlay';
document.body.appendChild(overlay);

burgerBtn.addEventListener('click', () => {
    sidebar.classList.add('show');
    overlay.classList.add('show');
});

overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
});