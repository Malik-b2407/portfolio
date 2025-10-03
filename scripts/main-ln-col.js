document.addEventListener('DOMContentLoaded', () => {
    const main = document.getElementById("main");
    const lnEl = document.getElementById("ln");
    const colEl = document.getElementById("col");

    const charWidth = 9;    // largeure d'un char (au talent)
    const lineHeight = 16;  // line-height en px

    function updatePosition(x, y) {
        const rect = main.getBoundingClientRect();
        const relX = x - rect.left + main.scrollLeft;
        const relY = y - rect.top + main.scrollTop;

        let line = Math.floor(relY / lineHeight);
        let col = Math.floor(relX / charWidth);

        if (line < 0) line = 0;
        if (col < 0) col = 0;

        lnEl.textContent = line;
        colEl.textContent = col;
    }

    // souris
    main.addEventListener("mousemove", (e) => {
        updatePosition(e.clientX, e.clientY);
    });

    // tactile
    main.addEventListener("touchmove", (e) => {
        if (e.touches.length > 0) {
            const touch = e.touches[0];
            updatePosition(touch.clientX, touch.clientY);
        }
    }, { passive: true }); // n'empêche pas le scroll
});
