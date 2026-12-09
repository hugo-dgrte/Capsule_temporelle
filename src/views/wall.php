<?php ob_start() ?>

<section class="mur">
    <h1 class="mur__titre">Le mur</h1>
    <form class="filtres" method="get" action="/wall">
        <fieldset class="filtres__etat">
            <legend class="filtres__legende">État</legend>
            <label class="filtre">
                <input type="radio" name="etat" value="toutes" checked>
                Toutes
            </label>
            <label class="filtre">
                <input type="radio" name="etat" value="scellees">
                Scellées
            </label>
            <label class="filtre">
                <input type="radio" name="etat" value="ouvertes">
                Ouvertes
            </label>
        </fieldset>

        <label class="filtres__destinataire">Destinataire
            <select name="destinataire" class="filtres__select">
                <option value="">Tous</option>
                <option>Hugo</option>
                <option>Max</option>
                <option>Lina</option>
                <option>Nina</option>
                <option>Yanis</option>
            </select>
        </label>

        <button type="submit" class="bouton bouton--primaire">Filtrer</button>
    </form>

    <div class="mur__grille">
        <a href="/details?status=ouverte" class="capsule capsule--ouverte capsule--souvenir">
            <div class="capsule__badges">
                <span class="capsule__theme">Souvenir</span>
                <span class="capsule__etat">Ouverte</span>
            </div>
            <h2 class="capsule__titre">Mon premier jour de cours</h2>
            <p class="capsule__meta">De Lina · Pour Camille</p>
            <p class="capsule__message">Je ne connais encore personne et j’ai peur de ne pas suivre. Quand tu liras ce message, tu auras sûrement fait des progrès énormes.</p>
            <p class="capsule__date">Ouverte le 09/11/2026</p>
        </a>

        <a href="/details?status=scellee" class="capsule capsule--scellee capsule--defi">
            <div class="capsule__badges">
                <span class="capsule__theme">Défi</span>
                <span class="capsule__etat">Scellée</span>
            </div>
            <h2 class="capsule__titre">Défi : 30 jours de code</h2>
            <p class="capsule__meta">De Sara · Pour Hugo</p>
            <img src="/assets/img/gribouillis.svg" alt="Message scellé" class="capsule__gribouillis">
            <p class="capsule__restant">S’ouvre dans 10 jours</p>
            <p class="capsule__date">Ouverture le 19/12/2026</p>
        </a>

        <a href="/details?status=ouverte" class="capsule capsule--ouverte capsule--humour">
            <div class="capsule__badges">
                <span class="capsule__theme">Humour</span>
                <span class="capsule__etat">Ouverte</span>
            </div>
            <h2 class="capsule__titre">La blague du premier semestre</h2>
            <p class="capsule__meta">De Tom · Pour Inès</p>
            <p class="capsule__message">Tu te souviens du jour où le projecteur a affiché les mauvaises diapos ? On en rit encore.</p>
            <p class="capsule__date">Ouverte le 31/08/2026</p>
        </a>

        <a href="/details?status=scellee" class="capsule capsule--scellee capsule--objectif">
            <div class="capsule__badges">
                <span class="capsule__theme">Objectif</span>
                <span class="capsule__etat">Scellée</span>
            </div>
            <h2 class="capsule__titre">Es-tu devenu développeur ?</h2>
            <p class="capsule__meta">De Hugo · Pour Kévin</p>
            <img src="/assets/img/gribouillis.svg" alt="Message scellé" class="capsule__gribouillis">
            <p class="capsule__restant">S’ouvre dans 11 mois</p>
            <p class="capsule__date">Ouverture le 24/11/2027</p>
        </a>

        <a href="/details?status=ouverte" class="capsule capsule--ouverte capsule--souvenir">
            <div class="capsule__badges">
                <span class="capsule__theme">Souvenir</span>
                <span class="capsule__etat">Ouverte</span>
            </div>
            <h2 class="capsule__titre">Merci pour vos cours</h2>
            <p class="capsule__meta">De Nina · Pour M. Lambert</p>
            <p class="capsule__message">Vos cours m’ont donné envie de continuer dans ce métier. Merci d’avoir été patient.</p>
            <p class="capsule__date">Ouverte le 08/12/2026</p>
        </a>

        <a href="/details?status=scellee" class="capsule capsule--scellee capsule--defi">
            <div class="capsule__badges">
                <span class="capsule__theme">Défi</span>
                <span class="capsule__etat">Scellée</span>
            </div>
            <h2 class="capsule__titre">Pari sur le projet de fin d’année</h2>
            <p class="capsule__meta">De Emma · Pour Théo</p>
            <img src="/assets/img/gribouillis.svg" alt="Message scellé" class="capsule__gribouillis">
            <p class="capsule__restant">S’ouvre dans 1 mois</p>
            <p class="capsule__date">Ouverture le 23/01/2027</p>
        </a>
    </div>
</section>

<?php
render('default', true, [
	'title' => 'Le mur',
	'css' => 'pages/wall',
	'content' => ob_get_clean(),
]);
?>