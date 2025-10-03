
<div id="header">
    <div class="top-bar">
        <div class="space-button-open-sidebar"></div>
        <div class="tab">
            <div class="content">
                <div class="text">
                    <?= $page ?><!-- Efface le retour à la ligne et empèche l'espace '_'
                    -->.<!--
                    --><span data-i18n="0.lang"></span>
                </div>
                <div id="closePageBtn" class="xmark">
                    <?= SVG_XMARK?>
                </div>
            </div>
        </div>
    </div>
    <div class="low-bar">
        <div class="path">
            <a href="<?= NAV_HOME?>">
                <?= INFO_DOMAIN?>
            </a>
            >
            <a href="#head-page">
                <span class="icon-class"></span>
                <?= $page?>.<span data-i18n="0.sidebar.lang"></span>
            </a>
            <span class="right-arrow"></span>
            <a id="current-id" href="">
                <span></span>
            </a>
        </div>
    </div>
</div>