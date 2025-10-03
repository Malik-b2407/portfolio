document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const toggleSidebar = document.getElementById('open-sidebar');
    const navButton = document.querySelectorAll('#sidebar a');
    const dropdownTopBtn = document.getElementById('dropdown-top');
    const rightContent = document.querySelector('#layout-app .right-content');
    const mainPage = document.getElementById('main');

    toggleSidebar.addEventListener('click', () => {
        sidebar.classList.toggle('open');
    });

    rightContent.addEventListener('click', () => {
        sidebar.classList.remove('open');
    });

    dropdownTopBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        dropdownTopBtn.classList.toggle('clicked');
    });
    document.addEventListener("click", () => {
        dropdownTopBtn.classList.remove('clicked');
    });

    navButton.forEach((btn) => {
        btn.addEventListener('click', () => {
            sidebar.classList.remove('open');
        });
    });

    if (document.querySelector('#home') !== null) { // active seulement sur la page d'accueil
        const sidebarTuto = document.querySelector('#home p.sidebar-text');
        sidebarTuto.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('open');
        });
    }

    // variable (pour le tactile)
    let touchStartX = 0;
    let touchStartY = 0;
    let touchEndX = 0;
    let isDragging = false;
    let allowSwipeToOpen = false;

    const dragThreshold = 50;       // empêche le swipe par micro-déplacement
    const edgeSwipeLimit = 100;      // marge du bord gauche qui autorise le swipe

    function handleTouchStart(e) {
        if (e.touches.length !== 1) return;

        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
        isDragging = true;

        // Le swipte (ouvrir) se fait à partir de la gauche (edgeLimit->100px)
        allowSwipeToOpen = touchStartX <= edgeSwipeLimit;
    }

    function handleTouchMove(e) {
        if (!isDragging) return;

        const touchX = e.touches[0].clientX;
        const touchY = e.touches[0].clientY;
        const deltaX = touchX - touchStartX;
        const deltaY = touchY - touchStartY;

        // déplacement horizontal empêche le scroll vertical
        if (Math.abs(deltaX) > Math.abs(deltaY)) {
            e.preventDefault();
        }
    }

    function handleTouchEnd(e) {
        if (!isDragging) return;

        touchEndX = e.changedTouches[0].clientX;
        const deltaX = touchEndX - touchStartX;

        if (Math.abs(deltaX) > dragThreshold) {
            if (deltaX > 0 && allowSwipeToOpen) {
                // Swipe droite from gauche -> ouvrir
                sidebar.classList.add('open');
            } else if (deltaX < 0) {
                // Swipe gauche -> fermer
                sidebar.classList.remove('open');
            }
        }

        isDragging = false;
        allowSwipeToOpen = false;
    }

    // Écouteurs tactiles
    document.addEventListener('touchstart', handleTouchStart, { passive: false });
    document.addEventListener('touchmove', handleTouchMove, { passive: false });
    document.addEventListener('touchend', handleTouchEnd);
});
