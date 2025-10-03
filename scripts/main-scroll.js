
document.addEventListener('DOMContentLoaded', () => {
    const main = document.getElementById('main');

    main.addEventListener('scroll', () => {
        if (main.scrollTop > 0) {
            document.body.classList.add('scrolled');
        } else {
            document.body.classList.remove('scrolled');
        }
    });
})