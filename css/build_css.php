<?php
// build-css.php

// créer les bundle_page1..5.css

$cssBasePath = __DIR__ . '/style'; // adapte selon l’emplacement

$outputPath = __DIR__ . '/bundle.css'; // sortie finale

// 🧱 Fichiers CSS globaux à inclure
$globalCssFiles = [
    'style.css',
    'root.css',
    'class-style.css',
    'loading_screen/loading_screen.css',
    'header/header.css',
    'header/laptop_and_tablet/both.css',
    'header/mobile/sidebar.css',
    'header/mobile/topbar.css',
    'footer/footer.css',
    'footer/top.css',
    'footer/low.css',
];

// ⚙️ Pages que tu veux inclure dans le bundle global
$targetPages = ['index']; // ajoute d’autres si besoin

$css = "";

// 🎯 Ajouter global CSS
foreach ($globalCssFiles as $file) {
    $fullPath = $cssBasePath . '/' . $file;
    if (file_exists($fullPath)) {
        $css .= "/* --- $file --- */\n";
        $css .= file_get_contents($fullPath) . "\n\n";
    } else {
        echo "⚠️ Fichier introuvable : $file\n";
    }
}


// 💾 Écriture du fichier bundle.css
file_put_contents($outputPath, $css);
echo "✅ bundle.css généré avec succès à : $outputPath\n";
