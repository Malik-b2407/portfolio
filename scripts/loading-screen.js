document.addEventListener('DOMContentLoaded', () => {
    const loadingScreen = document.getElementById('loading-screen');
    const counterEl = document.getElementById('loading-screen-counter');
    const choices = document.querySelectorAll('.choice-language .clickable');
    let countdown = 4; // en sec
    let langSelected = null; // langue choisi
    let timer;

    // afficher qu'une fois
    if (localStorage.getItem('loadingShown')) {
        loadingScreen.style.display = 'none';
        loadingScreen.classList.add('hidden'); // secure
        return;
    }

    function launchPage(selectedLang) {
        localStorage.setItem('selectedLang', selectedLang); // stockage pour les autres pages
        setLanguage(selectedLang);
        localStorage.setItem('loadingShown', 'true');
        if (document.readyState === "complete") {   
            loadingScreen.classList.add('hidden');
        } else {
            window.addEventListener('load', () => {
                loadingScreen.classList.add('hidden')
            });
        }
    }

    // compteur
    function startCountdown() {
        counterEl.textContent = countdown;
        timer = setInterval(() => {
            countdown--;
            counterEl.textContent = countdown;
            if (countdown <= 0) {
                clearInterval(timer);
                if (!langSelected) {
                    launchPage('java'); // java par défaut
                } else {
                    launchPage(langSelected);
                }
            }
        }, 1200);
    }

    choices.forEach(choice => {
        choice.addEventListener('click', () => {
            langSelected = choice.dataset.name;
            choices.forEach(choice => {
                choice.classList.remove('clicked');
            });
            choice.classList.add('clicked');
        });
    });

    startCountdown();
});
