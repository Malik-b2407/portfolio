document.addEventListener('DOMContentLoaded', () => {
    const squares = document.querySelectorAll('#skills .wrap .square');
    squares.forEach(square => {
        square.addEventListener('click', (e) => {
            if (e.target.tagName === 'A') return; 
            squares.forEach(sq => {
                if (sq !== square) {
                    sq.classList.remove('flip');
                }
            });
            square.classList.toggle('flip');
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#skills .wrap .square')) {
            squares.forEach(sq => {
                sq.classList.remove('flip');
            });
        }
    });
});