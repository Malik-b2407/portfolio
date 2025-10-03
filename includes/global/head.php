<?php
$expires = 3600; // 1 heure
header("Cache-Control: max-age=$expires, public");
header("Expires: " . gmdate("D, d M Y H:i:s", time() + $expires) . " GMT");
?>

<head>
    <!-- META -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#222222" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#222222" media="(prefers-color-scheme: light)">

<?php

$page_title  = "Portfolio Malik Babahamou – Développeur informatique";
$description = "Bienvenue sur mon portfolio : découvrez mes projets, compétences techniques et mon parcours..";
$og_image    = "/images/global/logo.webp"; // par défaut

if ($page === "Accueil") {
    $page_title  = "Accueil – Portfolio Malik Babahamou";
    $description = "Bienvenue sur mon site. Je suis étudiant et je présente ici mes réalisations, compétences et projets personnels.";
} elseif ($page === "Profil") {
    $page_title  = "À propos – Portfolio Malik Babahamou";
    $description = "Découvrez mon parcours, mes motivations et mon profil d’étudiant développeur.";
} elseif ($page === "Projets") {
    $page_title  = "Projets – Portfolio Malik Babahamou";
    $description = "Visualisez mes projets web réalisés lors de mon cursus : sites, applications, expérimentations techniques.";
} elseif ($page === "Competences") {
    $page_title  = "Compétences – Portfolio Malik Babahamou";
    $description = "Mes compétences techniques : langages de programmation, frameworks, bases de données, outils de développement.";
} elseif ($page === "Contact") {
    $page_title  = "Contact – Portfolio Malik Babahamou";
    $description = "Prenez contact avec moi pour des collaborations, projets ou questions sur mes réalisations et compétences.";
}
?>

    <title><?= htmlspecialchars($page_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($page_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($og_image) ?>">
    <meta name="robots" content="index, follow">


    <!-- CSS -->
    <!-- Preload du CSS principal -->

    <!-- <link rel="preload" href="/css/bundle.css" as="style" onload="this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="/css/bundle.css"></noscript> -->

    <link rel="stylesheet" href="/css/style/style.css">
    <link rel="stylesheet" href="/css/style/root.css">
    <link rel="stylesheet" href="/css/style/class-style.css">
    
    <link rel="stylesheet" href="/css/style/loading_screen/loading_screen.css">

    <link rel="stylesheet" href="/css/style/layout/layout-app.css">
    <link rel="stylesheet" href="/css/style/layout/behind-page.css">

    <link rel="stylesheet" href="/css/style/header/header.css">

    <link rel="stylesheet" href="/css/style/sidebar/sidebar.css">
    <link rel="stylesheet" href="/css/style/sidebar/open-sidebar.css">
    
    <link rel="stylesheet" href="/css/style/footer/footer.css">
    <link rel="stylesheet" href="/css/style/footer/footer-fixed-bar.css">

    <link rel="stylesheet" href="/css/index/index.css">
    <link rel="stylesheet" href="/css/index/home.css">
    <link rel="stylesheet" href="/css/index/actualites.css">

    <link rel="stylesheet" href="/css/profil/profil.css">
    
    <link rel="stylesheet" href="/css/projets/projets.css">
    <link rel="stylesheet" href="/css/projets/wall.css">
    <link rel="stylesheet" href="/css/projets/belindys.css">
    <link rel="stylesheet" href="/css/projets/description-projet.css">

    <link rel="stylesheet" href="/css/competences/competences.css">

    <link rel="stylesheet" href="/css/contact/contact.css">

    <link rel="stylesheet" href="/css/legalnotice/legalnotice.css">

    <link rel="stylesheet" href="/aos/dist/aos.css">
    <link rel="stylesheet" href="/aos/dist/custom-aos.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">

    <!-- JS -->
    <script src="/scripts/data_i18n.js" defer></script>
    <script src="/scripts/loading-screen.js" defer></script>
    <script src="/scripts/sidebar.js" defer></script>
    <script src="/scripts/main-scroll.js" defer></script>
    <script src="/scripts/lang-dropdown.js" defer></script>
    <script src="/scripts/main-ln-col.js" defer></script>
    <script src="/scripts/close-page.js" defer></script>
    <script src="/scripts/print-current-function.js" defer></script>
    <script src="/scripts/skills-card.js" defer></script>
    <script src="/scripts/project-more-action.js" defer></script>
    <script src="/scripts/description-project.js" defer></script>
    <script src="/scripts/unable-drag-on-a.js" defer></script>
    <script src="/scripts/id-target.js" defer></script>

    <?php
    if ($page === "Projets") {
        echo '
        <script src="/scripts/wall-projects.js" defer></script>
        <script src="/scripts/open-iframe.js" defer></script>
        ';
    }
    ?>

    <script src="/aos/dist/aos.js" defer></script>
    <script defer>


    // AOS init custom :
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('main'); // ton conteneur scrollable
            const targets = container.querySelectorAll('[data-aos]');

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                        entry.target.classList.add('aos-animate');
                        } else {
                        entry.target.classList.remove('aos-animate'); // ou garde si tu veux once=true
                        }
                    });
                },
                {
                    root: container,   // <-- le conteneur scrollable
                    threshold: 0.1
                }
        );

        targets.forEach(el => observer.observe(el));
        });

    </script>

</head>
