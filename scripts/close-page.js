document.addEventListener('DOMContentLoaded', () => {
    const closePageBtn = document.getElementById('closePageBtn');
    const openPageBtn = document.getElementById('openPageBtn');
    const mainPage = document.querySelector('#layout-app > .horizontal > .right-content');

    closePageBtn.addEventListener('click', () => {
        mainPage.classList.add('close-page');
    })
    openPageBtn.addEventListener('click', () => {
        console.log("re-open trying")
        mainPage.classList.remove('close-page');
    })

})