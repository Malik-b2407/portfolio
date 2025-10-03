<div id="home">
    <div class="container global">
        <div id="accueil" class="navigable text" data-aos="fade-right" data-aos-delay="200">
            <div class="content">
                <div class="titles">
                    <h1 class="purple-underline"><?= INFO_AUTHOR?></h1>
                    <h2>Apprenti développeur informatique</h2>
                </div>
                <div class="desc">
                    <div class="welcome">
                        <p>Bienvenue sur mon portfolio</p>
                        <p>Inspiré de <span>Visual Studio Code</span></p>
                    </div>
                    <div class="tuto">
                        <p class="sidebar-text">barre de navigation</p>
                    </div>
                </div>
            </div>
        </div>
        <div id="navigation" class="navigable nav" data-aos="fade-right">
            <h2>Découvrir</h2>
            <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="<?= NAV_PROFIL?>">Profil</a></li>
                <li><a href="<?= NAV_PROJETS?>">Projet</a></li>
                <li><a href="<?= NAV_COMPETENCES?>">Compétences</a></li>
                <li><a href="<?= NAV_CONTACT?>">Contact</a></li>
                <li><a href="<?= NAV_LEGAL?>">Mentions légales</a></li>
            </ul>
        </div>
    </div>
</div>

<div id="actualites" class="navigable">
    <div class="title">
        <h2 class="purple-underline" data-aos="fade-right" data-aos-delay="150">Actualités</h2>
    </div>
    <div class="container global">
        <div class="column" data-aos="fade-right" data-aos-delay="100">
            <div class="article">
                <a href="<?= NAV_PROJETS?>#siteweb-belindys">
                    <div class="content">
                        <div class="border-image">
                            <img src="/images/projets/pro/belindys.webp" alt="photo site web belindys">
                        </div>
                        <div class="text">
                            <div class="desc">
                                <h4>Site web pro !</h4>
                                <p>Mon premier projet professionnel.</p>
                            </div>
                            <div class="date">
                                <p class="date" title="Mardi 2 octobre 2025">02/10/2025</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="article">
                <a href="<?= NAV_COMPETENCES?>#frameworks">
                    <div class="content">
                        <div class="border-image">
                            <img src="/images/competences/frameworks/laravel.png" alt="photo site web belindys">
                        </div>
                        <div class="text">
                            <div class="desc">
                                <h4>Nouvelle compétence !</h4>
                                <p>Découverte du framework Laravel.</p>
                            </div>
                            <div class="date">
                                <p class="date" title="Mercredi 24 septembre 2025">24/9/2025</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="column" data-aos="fade-right">
            <div class="article">
                <a href="<?= NAV_PROJETS?>#forum-parfum">
                    <div class="content">
                        <div class="border-image">
                            <img src="/images/projets/perso/parfum-java.webp" alt="illustration d'application de forum de parfum">
                        </div>
                        <div class="text">
                            <div class="desc">
                                <h4>Projet Java !</h4>
                                <p>Forum complet collaboratif de parfum.</p>
                            </div>
                            <div class="date">
                                <p class="date" title="Février 2025">02/2025</p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>