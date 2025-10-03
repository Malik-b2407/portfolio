

<div id="sidebar">
    <div class="top">
        <div class="left">Explorer</div>
        <div id="dropdown-top" class="right">
            <span>
                &#9632;&ensp;&#9632;&ensp;&#9632;
            </span>
            <div class="dropdown">
                <div class="text"><a href="<?= URL_GIT_PROJET_PORTFOLIO?>" target="_blank">Voir le portfolio sur gitlab</a></div>
            </div>
        </div>
    </div>
    <div id="open-sidebar">
        <div class="hamburger">
            <div class="top-salad"></div>
            <div class="mid-salad"></div>
            <div class="low-salad"></div>
        </div>
    </div>
    <div class="content">
        <div class="nav">
            <ul>
                <li class="folder open"><?= INFO_DOMAIN?></li>
                <ul>
                    <li class="folder <?php if ($page === "Accueil") echo "open main-page"; ?>" ><a href="<?= NAV_HOME?>">Accueil.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "Accueil") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>

                    <li class="folder <?php if ($page === "Profil") echo "open main-page"; ?>" ><a href="<?= NAV_PROFIL?>">Profil.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "Profil") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>


                    <li class="folder <?php if ($page === "Projets") echo "open main-page"; ?>" ><a href="<?= NAV_PROJETS?>">Projet.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "Projets") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>

                    <li class="folder <?php if ($page === "Competences") echo "open main-page"; ?>" ><a href="<?= NAV_COMPETENCES?>">Competences.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "Competences") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>

                    <li class="folder <?php if ($page === "Contact") echo "open main-page"; ?>" ><a href="<?= NAV_CONTACT?>">Contact.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "Contact") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>

                    <li class="folder <?php if ($page === "MentionsLegales") echo "open main-page"; ?>" ><a href="<?= NAV_LEGAL?>">MentionsLegales.<span data-i18n="0.sidebar.lang"></span></a></li>
                    <?php
                    if ($page === "MentionsLegales") {
                        include(ROOT_PATH . GLOBAL_INCL_SIDEBAR_LIST_NAV);
                    }
                    ?>


                    <div class="separate delete-on-mobile"></div>
                    <li class="folder open inactive delete-on-mobile">interfaces</li>
                    <ul class="delete-on-mobile">
                        <li class="class">Page.<span data-i18n="0.lang"></span></li>
                    </ul>
                    <li class="folder open inactive delete-on-mobile">utils</li>
                    <ul class="delete-on-mobile">
                        <li class="class">Logger.<span data-i18n="0.lang"></span></li>
                        <li class="class">DateHelper.<span data-i18n="0.lang"></span></li>
                    </ul>
                    <li class="folder open inactive delete-on-mobile">exceptions</li>
                    <ul class="delete-on-mobile">
                        <li class="class">InvalidEmailException.<span data-i18n="0.lang"></span></li>
                        <li class="class">ProjetNotFoundException.<span data-i18n="0.lang"></span></li>
                    </ul>
                    <li class="folder open inactive delete-on-mobile">tests</li>
                    <ul class="delete-on-mobile">
                        <li class="class test">AccueilTest.<span data-i18n="0.lang"></span></li>
                        <li class="class test">ProfilTest.<span data-i18n="0.lang"></span></li>
                        <li class="class test">ProjetTest.<span data-i18n="0.lang"></span></li>
                        <li class="class test">CompetencesTest.<span data-i18n="0.lang"></span></li>
                        <li class="class test">ContactTest.<span data-i18n="0.lang"></span></li>
                        <li class="class test">MentionsLegalesTest.<span data-i18n="0.lang"></span></li>
                    </ul>
                    <li class="md inactive delete-on-mobile">README.md</li>
                </ul>
            </ul>
        </div>
    </div>
</div>