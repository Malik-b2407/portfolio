document.addEventListener('DOMContentLoaded', () => {
    const actionBtns = document.querySelectorAll('.projet .action-box .action-btn');

    actionBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            actionBtns.forEach(el => {
                if (el !== btn) el.parentElement.classList.remove('open');
            });
            btn.parentElement.classList.toggle('open');
        });
    });
});