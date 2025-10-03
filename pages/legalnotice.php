<?php
require_once '../autover.php';
startAutoVer();
require_once '../config.php';
$page = "MentionsLegales";
$title = "Portfolio - " . $page;
$content = SPE_INCL_LEGALNOTICE_CONTENT;
$nav = ['editeur', 'hebergement', 'propriete-intellectuelle', 'contenus-tiers', 'protection-donnees', 'cookie', 'responsabilite'];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
