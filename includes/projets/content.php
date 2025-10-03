<div id="wall-projects">
    <div id="mon-mur" class="container navigable">
        <div id="wall" class="wall">
            <div class="column">
                <div class="image-box">
                    <img src="/images/projets/pro/belindys.webp" alt="page d'accueil du site belindys">
                    <div class="more-info">
                        <a href="#siteweb-belindys">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/colab/bomberman.webp" alt="photo de l'interface de bomberman">
                    <div class="more-info">
                        <a href="#bomberman">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/colab/chess.webp" alt="échequier complet avec formulaire">
                    <div class="more-info">
                        <a href="#jeu-echecs">En savoir +</a>
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="image-box">
                    <img src="/images/projets/perso/parfum-java.webp" alt="image d'illustration application java forum">
                    <div class="more-info">
                        <a href="#forum-parfum">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/colab/siteweb-event.webp" alt="photo page site d'évenementiel">
                    <div class="more-info">
                        <a href="#siteweb-evenementiel">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/colab/calendrier.webp" alt="calendrier annuaire">
                    <div class="more-info">
                        <a href="#calendrier-dynamique">En savoir +</a>
                    </div>
                </div>
            </div>
            <div class="column">
                <div class="image-box">
                    <img src="/images/projets/perso/gestion-compte.webp" alt="formulaire de création de compte">
                    <div class="more-info">
                        <a href="#gestion-compte">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/perso/devweb.webp" alt="image de code web">
                    <div class="more-info">
                        <a href="#siteweb-responsive">En savoir +</a>
                    </div>
                </div>
                <div class="image-box">
                    <img src="/images/projets/pro/futur-projet.webp" alt="mon travail dans votre entreprise. Il n'y a rien... Pour le moment !">
                    <div class="more-info">
                        <a href="#futur-projet">En savoir +</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="projet">

    <div id="projet-pro">
        <h2>Projets professionnels</h2>
        <div class="container global">
            <div id="siteweb-belindys" class="projet navigable belindys">
                <div class="content">
                    <h3>Site web Belindys</h3>
                    <div class="illustration" >
                        <div class="border">
                            <img src="/images/projets/pro/belindys.webp" alt="page d'accueil du site belindys">
                            <div id="open-iframe-belindys-website" class="open-iframe">
                                Voir le projet
                            </div>
                            <div class="iframe-box">
                                <div id="close-iframe-belindys-website" class="head-bar">
                                    <div class="close-iframe"><?= SVG_XMARK?></div>
                                </div>
                                <div class="iframe-border">
                                    <iframe src="<?= URL_BELINDYS?>" defer></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="description-projet">
                                <div class="open-description">
                                    <!-- Doit être juste avant '.box-description' car js->[.nextElementSibling...] -->
                                </div>
                                <div class="box-description">
                                    <div class="close-description">
                                        <!-- Doit avoir '.box-description' comment parent car  js->[.parentElement...] -->
                                        <?= SVG_XMARK?>
                                    </div>
                                    <div class="box-content">
                                        <div class="head">
                                            <h3>Site web Belindys</h3>
                                            <p>Réalisation d'un site vitrine professionnel en PHP.</p>
                                        </div>
                                        <div class="category summary">
                                            <h4>Sommaire :</h4>
                                            <ul>
                                                <li><a href="#siteweb-belindys-tools">Langages & outils</a></li>
                                                <li><a href="#siteweb-belindys-structure">Structure PHP (natif)</a></li>
                                                <li><a href="#siteweb-belindys-ergonomie">Ergonomie</a></li>
                                                <li><a href="#siteweb-belindys-optimisation">Optimisation</a></li>
                                                <li><a href="#siteweb-belindys-seo">Référencement naturel (SEO)</a></li>
                                                <li><a href="#siteweb-belindys-responsive">Responsive</a></li>
                                                <li><a href="#siteweb-belindys-multilingue">Multilingue</a></li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-tools" class="category">
                                            <h4>Langages et outils</h4>
                                            <ul>
                                                <li class="tools php"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools html"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools css"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools js"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools git"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools vscode"><div class="icon"></div><span class="text"></span></li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-structure" class="category">
                                            <h4>Structure PHP</h4>
                                            <p>Environnement PHP natif (sans framework)</p>
                                            <ul>
                                                <li>Fichier <b>config.php</b> :</li>
                                                <ul>
                                                    <li>Informations de contact</li>
                                                    <li>Chemins de navigation et d’inclusions</li>
                                                    <li>Icônes et URL externes</li>
                                                </ul>
                                                <li>Includes génériques :</li>
                                                <ul>
                                                    <li>head.php</li>
                                                    <li>header.php</li>
                                                    <li>list-navigation.php</li>
                                                    <li>footer.php</li>
                                                </ul>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-ergonomie" class="category">
                                            <h4>Ergonomie</h4>
                                            <ul>
                                                <li>Navigation claire et intuitive</li>
                                                <li>Utilisation d’icônes SVG</li>
                                                <li>Menu et slider adaptés au tactile (<b>drag</b>)</li>
                                                <li>Effets <b>hover</b> sur les éléments cliquables</li>
                                                <li>Présence d’une <b>lightbox</b> pour les images</li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-optimisation" class="category">
                                            <h4>Optimisation</h4>
                                            <ul>
                                                <li>Compression des images (<b>WebP</b>)</li>
                                                <li>Fichiers CSS/JS regroupés dans des <b>bundles</b></li>
                                                <li>Scripts chargés en différé grâce à l’attribut <b>defer</b></li>
                                                <li>Téléchargement local des dépendances (aos/, fonts/ ...)</li>
                                                <li>Préchargement des polices d’écriture</li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-seo" class="category">
                                            <h4>Référencement naturel (SEO)</h4>
                                            <ul>
                                                <li>Métadonnées uniformisées dans <b>head.php</b></li>
                                                <li>Structure hiérarchique des titres (h1, h2...)</li>
                                                <li>Contenu multilingue via <b>data-i18n</b></li>
                                                <li>Intégration des avis Google via <b>API</b></li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-responsive" class="category">
                                            <h4>Responsive</h4>
                                            <ul>
                                                <li>Propriétés CSS flexibles (flex-wrap, clamp...)</li>
                                                <li>Utilisation de <b>media queries</b> (@media...)</li>
                                            </ul>
                                        </div>

                                        <div id="siteweb-belindys-multilingue" class="category">
                                            <h4>Multilingue</h4>
                                            <ul>
                                                <li>Attributs <b>data-i18n</b> pour chaque texte</li>
                                                <li>Fichiers JSON contenant les traductions</li>
                                                <li>Structure facilement extensible à d’autres langues</li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </li>
                            <li><a href="<?= URL_BELINDYS?>" target="_blank">Lien direct vers le site</a></li>
                        </ul>
                    </div>


                </div>
            </div>
            <div id="futur-projet" class="projet navigable">
                <div class="content">
                    <h3>Développement</h3>
                    <div class="illustration">
                        <div class="border">
                            <img src="/images/projets/pro/futur-projet.webp" alt="mon travail dans votre entreprise. Il n'y a rien... Pour le moment !">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right" data-aos-delay="100">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li><a href="<?= NAV_CONTACT?>">Me contacter !</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="projet-perso">
        <h2>Projets personnels</h2>
        <div class="container global">
            <div id="forum-parfum" class="projet navigable">
                <div class="content">
                    <h3>Application forum de parfum (2025)</h3>
                    <div class="illustration" >
                        <div class="border">
                            <img src="/images/projets/perso/parfum-java.webp" alt="image d'illustration application java forum">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="description-projet">
                                <div class="open-description">
                                    <!-- Doit être juste avant '.box-description' car js->[.nextElementSibling...] -->
                                </div>
                                <div class="box-description">
                                    <div class="close-description">
                                        <!-- Doit avoir '.box-description' comment parent car  js->[.parentElement...] -->
                                        <?= SVG_XMARK?>
                                    </div>
                                    <div class="box-content">
                                        <div class="head">
                                            <h3>Forum Parfum</h3>
                                            <p>
                                                Application Java de gestion et découverte de parfums avec notes, créateurs, familles et forum. <br>
                                                Inspiré de <a href="https://fragrantica.fr" target="_blank">fragrantica</a> !
                                            </p>
                                        </div>
                                        <div class="category summary">
                                            <h4>Sommaire :</h4>
                                            <ul>
                                                <li><a href="#forum-parfum-tools">Langages & outils</a></li>
                                                <li><a href="#forum-parfum-structure">Structure & organisation</a></li>
                                                <li><a href="#forum-parfum-fonctionnalites">Fonctionnalités</a></li>
                                                <li><a href="#forum-parfum-cach">Mises en cache</a></li>
                                                <li><a href="#forum-parfum-thread-safe">Gestion de la concurrence</a></li>
                                                <li><a href="#forum-parfum-algo-recherche">Algorithme de recherche</a></li>
                                                <li><a href="#forum-parfum-tests">Tests</a></li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-tools" class="category">
                                            <h4>Langages & outils</h4>
                                            <ul>
                                                <li class="tools java"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools junit"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools git"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools jetbrains"><div class="icon"></div><span class="text"></span></li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-structure" class="category">
                                            <h4>Structure & organisation :</h4>
                                            <ul>
                                                <li>Parfum : informations sur les parfums</li>
                                                <li>Famille, Marque : classification des parfums</li>
                                                <li>Note : notes olfactives présentes dans les parfums</li>
                                                <li>Utilisateur : gestion de la garde-robe, des votes et commentaires</li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-fonctionnalites" class="category">
                                            <h4>Fonctionnalités</h4>
                                            <ul>
                                                <li><b>Recherche</b> de parfums par nom, créateur, pays, maison mère ou note</li>
                                                <li>Filtrage et tri par popularité, genre, famille ou collection</li>
                                                <li>Gestion des préférences et Garde-Robe de l'utilisateur</li>
                                                <li><b>Votes</b> en fonction de : genre/tenue/longévité...</li>
                                                <li><b>Forum</b> : créer des questions et y répondre</li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-cach" class="category">
                                            <h4>Mises en cache</h4>
                                            <ul>
                                                <li>Stockage temporaire des données : calcul de <b>popularité</b>, liste de parfums</li>
                                                <li><b>Optimisation</b> du code et des temps de recherche</li>
                                                <li>Désactivation lors de nouvelles entrées</li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-thread-safe" class="category">
                                            <h4>Méthode thread-safe</h4>
                                            <ul>
                                                <li>Synchronisation des accès aux listes, par <b>Collections.synchronized</b></li>
                                                <li>Utilisation de : <b>AtomicLong</b> et <b>ConcurrentMap</b></li>
                                                <li>Prise en compte des risques de goulot d'étranglement</li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-algo-recherche" class="category">
                                            <h4>Algorithme de recherche</h4>
                                            <ul>
                                                <li>Recherche sur les collections de parfums</li>
                                                <li><b>Scoring</b> par filtre : expressions > mots > lettres</li>
                                                <li><b>Pondérations</b> en fonction de l'ancienneté et des votes utilisateurs</li>
                                            </ul>
                                        </div>

                                        <div id="forum-parfum-tests" class="category">
                                            <h4>Tests unitaires (JUnit)</h4>
                                            <ul>
                                                <li>Couverture globale des tests de <b>70%</b></li>
                                                <li>Validation de la synchronisation <b>thread-safe</b></li>
                                                <li>Tests sur l'optimisation et les caches</li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </li>
                            <li class="link-git"><a href="<?= URL_GIT_PROJET_PARFUM?>" target="_blank">Voir le dépôt sur git&nbsp;<img src="/images/competences/tools/git.png" alt="logo git"></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="gestion-compte" class="projet navigable">
                <div class="content">
                    <h3>Création de comptes (2024)</h3>
                    <div class="illustration">
                        <div class="border">
                            <img src="/images/projets/perso/gestion-compte.webp" alt="formulaire de création de compte">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right" data-aos-delay="100">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="link-git"><a href="<?= URL_GIT_PROJET_FORM_ACCOUNT?>" target="_blank">Voir le dépôt sur git&nbsp;<img src="/images/competences/tools/git.png" alt="logo git"></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="siteweb-responsive" class="projet navigable">
                <div class="content">
                    <h3>Site web Responsive (2024)</h3>
                    <div class="illustration" >
                        <div class="border">
                            <img src="/images/projets/perso/devweb.webp" alt="image de code web">
                        </div>
                    </div>
                    <p data-aos="fade-right">Réalisation de site en HTML, CSS et JavaScript. Avec pour objectif de découvrir les langages web.</p>
                </div>
            </div>

        </div>

    </div>

    <div id="projet-colab">
        <h2>Projets collaboratifs</h2>
        <div class="container global">

            <div id="bomberman" class="projet navigable">
                <div class="content">
                    <h3>Bomberman JavaFX (2025)</h3>
                    <div class="illustration" >
                        <div class="border">
                            <img src="/images/projets/colab/bomberman.webp" alt="photo de l'interface de bomberman">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="description-projet">
                                <div class="open-description">
                                    <!-- Doit être juste avant '.box-description' car js->[.nextElementSibling...] -->
                                </div>
                                <div class="box-description">
                                    <div class="close-description">
                                        <!-- Doit avoir '.box-description' comment parent car  js->[.parentElement...] -->
                                        <?= SVG_XMARK?>
                                    </div>
                                    <div class="box-content">
                                        <div class="head">
                                            <h3>Bomberman</h3>
                                            <p>Reproduction du jeu Bomberman, en Java et interface JavaFX</p>
                                        </div>
                                        <div class="category summary">
                                            <h4>Sommaire :</h4>
                                            <ul>
                                                <li><a href="#bomberman-tools">Languages & outils</a></li>
                                                <li><a href="#bomberman-objectif">Objectif</a></li>
                                                <li><a href="#bomberman-stage">Stages</a></li>
                                                <li><a href="#bomberman-enemies">Stages</a></li>
                                                <li><a href="#bomberman-commande">Commandes</a></li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-tools" class="category">
                                            <h4>Language & outils</h4>
                                            <ul>
                                                <li class="tools java"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools javafx"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools git"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools gradle"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools scenebuilder"><div class="icon"></div><span class="text"></span></li>
                                                <li class="tools jetbrains"><div class="icon"></div><span class="text"></span></li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-objectif" class="category">
                                            <h4>Objectif</h4>
                                            <ul>
                                                <li>Faire exploser les ennemis.</li>
                                                <li>Ne pas mourir (3 vies disponibles à chaque stage).</li>
                                                <li>Avancer dans les stages (niveaux).</li>
                                                <li>Obtenir le meilleur score possible.</li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-stage" class="category">
                                            <h4>Stages (niveau)</h4>
                                            <ul>
                                                <li>Le jeu commence au stage 1.</li>
                                                <li>Pour passer au stage suivant, vous devez tuer tous les ennemis.</li>
                                                <li>À chaque niveau supérieur :
                                                    <ul>
                                                        <li>La carte s'agrandit de 2 cases</li>
                                                        <li>Vous récupérez vos 3 vies</li>
                                                        <li>Vous récupérez le minimum de bombe</li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-enemies" class="category">
                                            <h4>Ennemies</h4>
                                            <ul>
                                                <li>Toucher un ennemi vous fait perdre une vie</li>
                                                <li>Les ennemis les plus forts sont plus rares et se déplacent plus rapidement</li>
                                                <li>Ils ne se déplaceront pas dans une explosion</li>
                                                <li>Tuer plusieurs ennemies avec une bombe rapporte un bonus</li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-bomb" class="category">
                                            <h4>Bombes</h4>
                                            <ul>
                                                <li>4 types de bombes : normal, colonne, ligne et large</li>
                                                <li>Détruit les murs de brique (coffre bonus derrière)</li>
                                                <li>L'explosion ne traverse pas les murs</li>
                                            </ul>
                                        </div>

                                        <div id="bomberman-chest" class="category">
                                            <h4>Coffre bonus</h4>
                                            <ul>
                                                <li>Un coffre a 33% de chance d'être caché derrière un mur</li>
                                                <li>Récompense possible :</li>
                                                <ul>
                                                    <li>30% : +1 bombe en ligne</li>
                                                    <li>30% : +1 bombe en colonne</li>
                                                    <li>10% : +1 bombe large</li>
                                                    <li>10% : +1 vie</li>
                                                    <li>20% : Aucune (coffre vide)</li>
                                                </ul>
                                            </ul>
                                        </div>

                                        <div id="bomberman-commande" class="category">
                                            <h4>Commandes</h4>
                                            <ul>
                                                <li><b>Déplacement :</b> touches fléchées, ZQSD ou WASD</li>
                                                <li><b>Placer une bombe :</b> touche E</li>
                                                <li><b>Choisir une bombe :</b> inventaire ou 1,2,3,4</li>
                                                <li><b>Quitter :</b> touche Échap.</li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </li>
                            <li class="link-git"><a href="<?= URL_GIT_PROJET_BOMBERMAN?>" target="_blank">Voir le dépôt sur git&nbsp;<img src="/images/competences/tools/git.png" alt="logo git"></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="jeu-echecs" class="projet navigable">
                <div class="content">
                    <h3>Jeu d'échecs (2024)</h3>
                    <div class="illustration">
                        <div class="border">
                            <img src="/images/projets/colab/chess.webp" alt="échequier complet avec formulaire">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right" data-aos-delay="100">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="link-git"><a href="<?= URL_GIT_PROJET_CHESS?>" target="_blank">Voir le dépôt sur git&nbsp;<img src="/images/competences/tools/git.png" alt="logo git"></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="calendrier-dynamique" class="projet navigable">
                <div class="content">
                    <h3>Calendrier dynamique (2024)</h3>
                    <div class="illustration" >
                        <div class="border">
                            <img src="/images/projets/colab/calendrier.webp" alt="calendrier annuaire">
                        </div>
                    </div>
                    <div class="action-box">
                        <div class="action-btn" data-aos="fade-right">
                            <div class="text"></div>
                            <div class="icon">
                                <?= SVG_ARROW_R?>
                            </div>
                        </div>
                        <ul class="action-list">
                            <li class="link-git"><a href="<?= URL_GIT_PROJET_CHESS?>" target="_blank">Voir le dépôt sur git&nbsp;<img src="/images/competences/tools/git.png" alt="logo git"></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div id="siteweb-evenementiel" class="projet navigable">
                <div class="content">
                    <h3>Site web événementiel (2024)</h3>
                    <div class="illustration">
                        <div class="border">
                            <img src="/images/projets/colab/siteweb-event.webp" alt="photo page site d'évenementiel">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>