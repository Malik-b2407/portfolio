/**
 * Ce script met le scroll de la page à (0,0) frénétiquement
 * Empêche les navigateurs mobile de forcé un scroll pour placer les #link-id en haut page :
 * - résultat : le header est caché derrière la head-bar natif du navigateur
 * 
 * Rendre le script moins "brute" si possible et checker son impacte sur les performances globales
 */

function keepWindowAtTop() {
    window.scrollTo(0, 0);
}

window.addEventListener('scroll', keepWindowAtTop);
window.addEventListener('touchmove', keepWindowAtTop, { passive: false });
window.addEventListener('wheel', keepWindowAtTop, { passive: false }); // inertie (sur mobile)

// pour activer le scroll:0,0; au rechargement de la page à cause des #link-id
window.addEventListener('DOMContentLoaded', keepWindowAtTop);
window.addEventListener('load', keepWindowAtTop);

// sécure : répète le scroll:0,0; tout le temps
setInterval(keepWindowAtTop, 50);
