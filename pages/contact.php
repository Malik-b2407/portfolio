<?php
require_once '../autover.php';
startAutoVer();
require_once '../config.php';
$page = "Contact";
$title = "Portfolio - " . $page;
$content = SPE_INCL_CONTACT_CONTENT;
$nav = ["mes-reseaux", "contactez-moi"];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
