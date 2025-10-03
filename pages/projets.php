<?php
require_once '../autover.php';
startAutoVer();
require_once '../config.php';
$page = "Projets";
$title = "Portfolio - " . $page;
$content = SPE_INCL_PROJETS_CONTENT;
$nav = ["mon-mur", "siteweb-belindys", "futur-projet", "forum-parfum", "gestion-compte", "siteweb-responsive", "bomberman", "chess", "calendrier-dynamique", "siteweb-evenementiel"];
?>
<!DOCTYPE html>
<html lang="fr">
<?php include(ROOT_PATH . GLOBAL_INCL_HEAD); ?>
<?php include(ROOT_PATH . GLOBAL_INCL_LAYOUT); ?>
</html>
