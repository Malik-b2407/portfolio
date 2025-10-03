<?php
if (!isset($nav) || empty($nav)) {
    $nav = ["1-$page", "2-$page"];
}
?>

<body>
    <?php include(ROOT_PATH . GLOBAL_INCL_LOADING_SCREEN); ?>
    <div id="layout-app">
        <div class="horizontal" style="display: flex; flex-wrap:nowrap;">
            <div class="left-side" tabindex="0">
                <?php include(ROOT_PATH . GLOBAL_INCL_SIDEBAR); ?>
            </div>
            <div class="right-content" style="display: flex; flex-direction:column; flex: 1;" tabindex="0">
                <?php include(ROOT_PATH . GLOBAL_INCL_BEHIND_PAGE); ?>
                <?php include(ROOT_PATH . GLOBAL_INCL_HEADER); ?>
                <div id="main">
                    <div id="head-page"></div>
                    <?php include(ROOT_PATH . $content); ?>
                    <div class="margin-bottom"></div>
                </div>
            </div>
            <?php include(ROOT_PATH . GLOBAL_INCL_FOOTER_FIXED_BAR); ?>
        </div>
    </div>
    
</body>