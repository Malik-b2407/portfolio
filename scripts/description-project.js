document.addEventListener('DOMContentLoaded', () => {
    const boxDescProjets = document.querySelectorAll('.projet .description-projet .box-description');
    const closeDescProjets = document.querySelectorAll('.projet .box-description .close-description');
    const openDescProjets = document.querySelectorAll('.projet .description-projet .open-description');

    openDescProjets.forEach(btn => {
        btn.addEventListener('click', () => {
            boxDescProjets.forEach(box => box.classList.remove('open'));
            btn.nextElementSibling.classList.add('open');
        });
    });

    closeDescProjets.forEach(btn => {
        btn.addEventListener('click', () => {
            btn.parentElement.classList.remove('open');
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.box-description') && !e.target.closest('.open-description')) {
            boxDescProjets.forEach(box => box.classList.remove('open'));
        }
    })
});