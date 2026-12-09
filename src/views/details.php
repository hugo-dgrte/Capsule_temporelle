<?php ob_start() ?>

<section class="detail">
    <a href="/wall" class="detail__retour">← Retour au mur</a>

    <div class="detail__contenu">
        <?php if ($status === 'ouverte') { ?>
            <article class="capsule capsule--ouverte capsule--souvenir capsule--grande">
                <div class="capsule__badges">
                    <span class="capsule__theme">Souvenir</span>
                    <span class="capsule__etat">Ouverte</span>
                </div>
                <h1 class="capsule__titre">Mon premier jour de cours</h1>
                <p class="capsule__meta">De Lina · Pour Camille</p>
                <p class="capsule__message">Je ne connais encore personne et j’ai peur de ne pas suivre. Quand tu liras ce message, tu auras sûrement fait des progrès énormes.</p>
                <p class="capsule__date">Écrite le 11/08/2026 · Ouverte le 09/11/2026</p>
            </article>

            <div class="carte">
                <p class="carte__petit">Ouverte le</p>
                <p class="carte__grand">9 novembre</p>
                <p class="carte__moyen">2026</p>
                <p class="carte__texte">Lina a écrit ce message le 11 août 2026.</p>
            </div>
        <?php } else { ?>
            <article class="capsule capsule--scellee capsule--defi capsule--grande">
                <div class="capsule__badges">
                    <span class="capsule__theme">Défi</span>
                    <span class="capsule__etat">Scellée</span>
                </div>
                <h1 class="capsule__titre">Défi : 30 jours de code</h1>
                <p class="capsule__meta">De Sara · Pour Hugo</p>
                <img src="/assets/img/gribouillis.svg" alt="Message scellé" class="capsule__gribouillis">
                <p class="capsule__restant">S’ouvre dans 10 jours</p>
                <p class="capsule__date">Écrite le 19/11/2026 · Ouverture le 19/12/2026</p>
            </article>

            <div class="carte">
                <p class="carte__petit">Encore</p>
                <p class="carte__grand">10</p>
                <p class="carte__moyen">jours avant l’ouverture</p>
                <p class="carte__texte">Le message de Sara sera lisible le 19 décembre 2026.</p>
            </div>
        <?php } ?>
    </div>
</section>

<?php
render('default', true, [
	'title' => 'Détails',
	'css' => 'pages/details',
	'content' => ob_get_clean(),
]);
?>
