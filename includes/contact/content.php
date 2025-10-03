<div id="contact">
    <div class="container global">
        <div id="mes-reseaux" class="link navigable" data-aos="fade-right" data-aos-delay="100">
            <div class="title">
                <h2 class="purple-underline">Mes réseaux</h2>
            </div>
            <ul>
                <li><a href="<?= URL_LINKEDIN?>" target="_blank"><?= ICON_LINKEDIN?>&nbsp;linkedin</a></li>
                <li><a href="<?= URL_GIT?>" target="_blank"><?= ICON_GIT?>&nbsp;github</a></li>
            </ul>
        </div>
        <div id="contactez-moi" class="form navigable" data-aos="fade-right">
            <form method="POST" id="form-contact" action="">
                <h2 class="purple-underline">Contactez-moi</h2>

                <input placeholder="Nom :" type="text" id="name" name="name" required>
                <input placeholder="Objet :" type="text" id="objet" name="objet" required>
                <textarea placeholder="Message :" id="message" name="message" required></textarea>

                <button id="btn-submit" type="submit" class="button border-gradient">Envoyer</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById("form-contact");
    const btn = document.getElementById("btn-submit");

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // on stoppe l'envoie réel du formulaire

        // Récupérer les champs
        const name = document.getElementById("name").value.trim();
        const objet = document.getElementById("objet").value.trim();
        const message = document.getElementById("message").value.trim();

        // etat = en courts
        btn.disabled = true;
        btn.textContent = "Ouverture de mail en cours...";

        // Decode l'email encodé
        let email = "<?= INFO_MAIL?>";

        const subject = encodeURIComponent(`[${name}] ${objet}`);
        const body = encodeURIComponent(message);

        // Reset du formulaire
        form.reset();

        // Timeout pour laisser l'UX visible avant redirection
        setTimeout(() => {
            window.location.href = `mailto:${email}?subject=${subject}&body=${body}`;
            // Réinitialiser l'état du bouton après 3s
            setTimeout(() => {
                btn.disabled = false;
                btn.textContent = "Envoyer";
            }, 2000);
        }, 500);
    });
});

</script>