<?php ob_start() ?>

<section class="creation">
    <div class="creation__intro">
        <h1 class="creation__titre">Sceller une capsule</h1>
        <p class="creation__texte">Écris ton message, choisis une date : il restera fermé jusque-là. Le destinataire verra seulement l’extérieur de la capsule et le temps restant.</p>
    </div>

    <form class="formulaire" method="post" action="/create">
        <div class="champ">
            <label for="titre" class="champ__label">Titre</label>
            <input type="text" id="titre" name="titre" class="champ__input" placeholder="Ex : Mon premier jour de cours" required>
        </div>

        <div class="champ">
            <label for="message" class="champ__label">Message</label>
            <textarea id="message" name="message" rows="5" class="champ__input champ__input--zone" placeholder="Écris ton message ici…" required></textarea>
        </div>

        <div class="formulaire__ligne">
            <div class="champ">
                <label for="pseudo" class="champ__label">Ton prénom ou pseudo</label>
                <input type="text" id="pseudo" name="pseudo" class="champ__input" placeholder="Ex : Lina" required>
            </div>

            <div class="champ">
                <label for="destinataire" class="champ__label">Destinataire</label>
                <input type="text" id="destinataire" name="destinataire" class="champ__input" placeholder="Ex : Camille" required>
            </div>
        </div>

        <fieldset class="themes">
            <legend class="champ__label themes__legende">Thème</legend>
            <div class="themes__grille">
                <label class="theme theme--souvenir">
                    <input type="radio" name="theme" value="souvenir" checked>
                    Souvenir
                </label>
                <label class="theme theme--objectif">
                    <input type="radio" name="theme" value="objectif">
                    Objectif
                </label>
                <label class="theme theme--humour">
                    <input type="radio" name="theme" value="humour">
                    Humour
                </label>
                <label class="theme theme--defi">
                    <input type="radio" name="theme" value="defi">
                    Défi
                </label>
            </div>
        </fieldset>

        <div class="formulaire__ligne formulaire__ligne--bas">
            <div class="champ">
                <label for="date" class="champ__label">Date d’ouverture</label>
                <input type="date" id="date" name="date" class="champ__input" aria-describedby="date-aide" required>
            </div>
            <p id="date-aide" class="champ__aide">Au plus tôt demain. La capsule s’ouvrira ce jour-là.</p>
        </div>

        <button type="submit" class="bouton bouton--primaire">Sceller la capsule</button>
    </form>
</section>

<?php
render('default', true, [
	'title' => 'Sceller une capsule',
	'css' => 'pages/create',
	'content' => ob_get_clean(),
]);
?>
