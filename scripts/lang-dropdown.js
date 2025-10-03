const selectedBtn = document.getElementById("selectedLangBtn");
const langList = document.getElementById("langList");
const langs = langList.querySelectorAll("li");

// langue par défaut ou choisi
let selectedLang = localStorage.getItem("selectedLang");

function updateSelectedLang(lang) {
  selectedLang = lang;
  localStorage.setItem("selectedLang", lang);
  selectedBtn.setAttribute("data-i18n","0.litt");
}

selectedBtn.addEventListener("click", (e) => {
  e.stopPropagation(); // empêche le conflit avec la fermeture du click ailleurs
  langList.classList.toggle("show");
});

// choix du langage
langs.forEach(li => {
  li.addEventListener("click", (e) => {
    e.stopPropagation();
    updateSelectedLang(li.textContent.trim());
    langList.classList.remove("show");
  });
});

// close si on click ailleur
document.addEventListener("click", () => {
  langList.classList.remove("show");
});

updateSelectedLang(selectedLang);
