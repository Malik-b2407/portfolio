// window . load car le calcul des dimensions doit se faire après le chargement des images
// (sinon les dimensions sont fausses) car DOMContentLoaded est déclenché avant le chargement des images
window.addEventListener('load', () => {
        

    const wall = document.getElementById('wall');
    const container = wall.parentElement; // #wall-projects

    let isDown = false;
    let startX = 0;
    let startY = 0;
    let scrollX = 0; // position initiale horizontale
    let scrollY = 0; // position initiale verticale

    const scrollMarge = 50; // marge pour le scroll en px
    const minScrollX = scrollMarge;
    const minScrollY = scrollMarge;
    const maxScrollX = container.clientWidth - wall.scrollWidth - scrollMarge;
    const maxScrollY = container.clientHeight - wall.scrollHeight - scrollMarge;

    const scrollBoost = 1.5; // coefficient d'accélération du scroll

    const move = (x, y) => {
        if (!isDown) return;

        const dx = x - startX;
        const dy = y - startY;

        scrollX += dx*scrollBoost;
        scrollY += dy*scrollBoost;

        if (scrollX > minScrollX) scrollX = minScrollX;
        if (scrollY > minScrollY) scrollY = minScrollY;
        if (scrollX < maxScrollX) scrollX = maxScrollX;
        if (scrollY < maxScrollY) scrollY = maxScrollY;
        // wall.style.transform = `translate(${scrollX}px, ${scrollY}px)`; // car translate3d est plus performant
        wall.style.transform = `translate3d(${scrollX}px, ${scrollY}px, 0)`;

        startX = x;
        startY = y;
    };

    const start = (x, y) => {
        isDown = true;
        startX = x;
        startY = y;
    };

    const end = () => {
        isDown = false;
    };

    container.addEventListener('mousedown', e => start(e.clientX, e.clientY));
    window.addEventListener('mousemove', e => move(e.clientX, e.clientY));
    window.addEventListener('mouseup', end);

    // tactile
    wall.addEventListener('touchstart', e => {
        const t = e.touches[0];
        start(t.clientX, t.clientY);
    }, { passive: true });

    wall.addEventListener('touchmove', e => {
        const t = e.touches[0];
        move(t.clientX, t.clientY);
    }, { passive: true });

    wall.addEventListener('touchend', end);
});