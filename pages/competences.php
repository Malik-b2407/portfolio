<?php
require_once '../autover.php';
startAutoVer();
require_once '../config.php';
$page = "Competences";
$title = "Portfolio - " . $page;
$content = SPE_INCL_COMPETENCES_CONTENT;
$nav = ['developpement', 'web', 'base-de-donnees', 'systeme', 'outils', 'frameworks'];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
