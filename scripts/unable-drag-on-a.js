/**
 * Fix-bug du wall > 'en savoir +' draggable (sur mobile)
 * Appliqué à tout les A car ça n'est pas nécessaire
 * 
 * À faire : centré la fonction sur le #wall pour améliorer les performances 
 */

document.addEventListener('DOMContentLoaded', () => {

    // empêche le drag de tout les liens <a>
    document.querySelectorAll('a').forEach(a => a.setAttribute('draggable', 'false'));
});