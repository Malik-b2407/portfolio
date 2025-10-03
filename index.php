<?php 
require_once 'autover.php';
startAutoVer();
require_once 'config.php';
$page = "Accueil";
$title = "Portfolio - " . $page;
$content = SPE_INCL_INDEX_CONTENT;
$nav = ["accueil", "navigation", "actualites"];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
