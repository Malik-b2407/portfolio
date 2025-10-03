document.addEventListener('DOMContentLoaded', () => {
    const openIframeBtn = document.getElementById('open-iframe-belindys-website');
    const closeIframeBtn = document.getElementById('close-iframe-belindys-website');
    const iframeBox = document.querySelector('.iframe-box');
    const iframe = iframeBox.querySelector('iframe');

    openIframeBtn.addEventListener('click', () => iframeBox.classList.add('open'));

    closeIframeBtn.addEventListener('click', () => {
        iframeBox.classList.remove('open');
        iframe.src = iframe.src; // reload le iframe
    });


});