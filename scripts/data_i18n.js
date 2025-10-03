const defaultLang = 'java';
let listLang = ["java", "php", "c"]; // listes languages
const translationVersion = 'v1_04'; // do ++ à chaque modif des .json

function getNestedTranslation(obj, key) {
    return key.split('.').reduce((acc, k) => (acc ? acc[k] : undefined), obj);
}

function setLanguage(lang) {
    const storageKey = `translations_${lang}_${translationVersion}`;
    const cached = localStorage.getItem(storageKey);

    const applyTranslations = (translations) => {
        document.documentElement.lang = lang;
        localStorage.setItem('selectedLang', lang);

        document.querySelectorAll('[data-i18n]').forEach(el => {
            const key = el.getAttribute('data-i18n');
            const translation = getNestedTranslation(translations, key);
            if (translation) {
                el.textContent = translation;
            }
        });

        listLang.forEach(l => {
            const btns = document.getElementsByClassName(l);
            Array.from(btns).forEach(btn => btn.classList.remove("selected"));
        });
        const activeBtns = document.getElementsByClassName(lang);
        Array.from(activeBtns).forEach(btn => btn.classList.add("selected"));
    };

    if (cached) {
        applyTranslations(JSON.parse(cached));
    } else {
        fetch(`/lang/${lang}.json?v=${translationVersion}`)
            .then(res => res.json())
            .then(translations => {
                localStorage.setItem(storageKey, JSON.stringify(translations));
                applyTranslations(translations);
            })
            .catch(err => console.error('Erreur de chargement des traductions :', err));
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const savedLang = localStorage.getItem('selectedLang') || defaultLang;
    setLanguage(savedLang);

    listLang.forEach(lang => {
        const btns = document.getElementsByClassName(lang);
        Array.from(btns).forEach(btn => {
            btn.addEventListener('click', () => setLanguage(lang));
        });
    });
});
