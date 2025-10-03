<?php
require_once '../autover.php';
startAutoVer();
require_once '../config.php';
$page = "Profil";
$title = "Portfolio - " . $page;
$content = SPE_INCL_PROFIL_CONTENT;
$nav = ['profil', 'formation', 'soft-skills', 'langues', 'situation'];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
