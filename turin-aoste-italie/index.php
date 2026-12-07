<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Turin Aoste Italie | Découverte depuis Chamonix | Alpes Transport';
$pageDescription = 'Découvrez Turin Aoste Italie : patrimoine de Turin, paysages de la Vallée d\'Aoste et conseils pour préparer votre voyage depuis Chamonix avec Alpes Transport.';
$canonical = 'https://alpestransport.fr/turin-aoste-italie/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-hero-mountains.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-mountains.webp');
$activeNav = 'destinations';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Destinations', 'item' => 'https://alpestransport.fr/destinations/'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Turin & Vallée d\'Aoste', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/turin-aoste.css')) ?>">
</head>
<body class="page-turin-aoste-italie">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- Hero -->
        <section class="tai-hero" aria-labelledby="tai-hero-title">
            <div class="tai-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-hero-mountains.webp')) ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
            </div>
            <div class="tai-hero-overlay" aria-hidden="true"></div>
            <div class="container tai-hero-content">
                <nav class="tai-breadcrumb" aria-label="Fil d'Ariane">
                    <ol>
                        <li><a href="<?= e(url('/')) ?>">Accueil</a></li>
                        <li><a href="<?= e(url('/destinations/')) ?>">Destinations</a></li>
                        <li aria-current="page">Turin & Vallée d'Aoste</li>
                    </ol>
                </nav>
                <p class="section-kicker">Italie · Piémont & Vallée d'Aoste</p>
                <h1 class="tai-hero-title" id="tai-hero-title">Turin <em>& Vallée d'Aoste</em></h1>
                <p class="tai-hero-lead">De l'architecture baroque de Turin aux panoramas de la Vallée d'Aoste, préparez une escapade transfrontalière depuis Chamonix-Mont-Blanc, avec des trajets privés organisés sur réservation.</p>
                <div class="hero-actions tai-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/">Réserver un trajet</a>
                    <a class="btn btn-outline" href="#itineraire">Préparer mon itinéraire</a>
                </div>
            </div>
        </section>

        <!-- Intro -->
        <section class="tai-intro" aria-labelledby="tai-intro-title">
            <div class="container tai-intro-grid">
                <div class="tai-intro-copy">
                    <p class="section-kicker">Deux territoires, un même massif</p>
                    <h2 id="tai-intro-title">Un séjour transfrontalier depuis Chamonix-Mont-Blanc</h2>
                    <p>De l'autre côté du massif du Mont-Blanc, l'Italie déroule deux territoires complémentaires : le Piémont, autour de Turin, et la Vallée d'Aoste, la plus petite région administrative du pays, entièrement entourée de montagnes. Depuis Chamonix-Mont-Blanc, ces deux destinations s'enchaînent naturellement dans un même voyage, reliés entre eux par le tunnel du Mont-Blanc et les cols alpins.</p>
                    <p>Ce guide Turin Aoste Italie se lit comme un carnet de voyage : découvrez la ville, ses quartiers et sa gastronomie, puis les villages et les paysages de la Vallée d'Aoste. Pour les trajets, consultez nos pages dédiées — <a href="<?= e(url('/transfert-turin-chamonix/')) ?>">transfert Turin–Chamonix</a> et <a href="<?= e(url('/options-itineraires-turin-aoste-annecy-geneve/')) ?>">itinéraires privés vers Turin, Aoste, Annecy et Genève</a> — ou passez directement à la réservation.</p>
                </div>
                <aside class="tai-intro-facts" aria-label="Repères pratiques">
                    <h3>Repères</h3>
                    <ul class="tai-facts-list">
                        <li>
                            <span class="tai-facts-label">Régions</span>
                            <span class="tai-facts-value">Piémont (Turin) & Vallée d'Aoste</span>
                        </li>
                        <li>
                            <span class="tai-facts-label">Accès depuis Chamonix</span>
                            <span class="tai-facts-value">Tunnel du Mont-Blanc et routes alpines, trajet sur réservation</span>
                        </li>
                        <li>
                            <span class="tai-facts-label">Idéal pour</span>
                            <span class="tai-facts-value">Culture, gastronomie, randonnée et sports d'hiver</span>
                        </li>
                        <li>
                            <span class="tai-facts-label">Depuis Chamonix</span>
                            <span class="tai-facts-value"><a class="service-link" href="<?= e(url('/nos-services/')) ?>">Découvrir nos services de transport privé</a></span>
                        </li>
                    </ul>
                </aside>
            </div>
        </section>

        <!-- Découvrir Turin -->
        <section class="tai-section tai-section--dark" aria-labelledby="tai-turin-title">
            <div class="container">
                <div class="tai-section-head">
                    <p class="section-kicker">1 · Ville de caractère</p>
                    <h2 id="tai-turin-title">Découvrir Turin</h2>
                    <p>Ancienne capitale du royaume de Sardaigne et première capitale de l'Italie unifiée, Turin se parcourt à pied, entre places royales, arcades et cafés historiques. La ville se découvre sans hâte : son centre est compact, sa gastronomie généreuse et sa vie culturelle dense.</p>
                </div>

                <div class="tai-editorial">
                    <figure class="tai-editorial-media">
                        <img src="<?= e(asset('images/alpes-destination-courmayeur.webp')) ?>" alt="Panneau de rue « Courmayeur », village de la Vallée d'Aoste au pied du massif du Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                        <figcaption>Courmayeur, porte d'entrée italienne du massif du Mont-Blanc.</figcaption>
                    </figure>
                    <div class="tai-editorial-body">
                        <h3>Les lieux et quartiers à explorer</h3>
                        <ul class="tai-list">
                            <li><strong>Le centre historique</strong> : les arcades, véritables signature de la ville, prolongent les rues marchandes et abritent cafés et boutiques.</li>
                            <li><strong>La Mole Antonelliana</strong> : symbole de Turin, elle domine le skyline de la ville et abrite le musée national du cinéma.</li>
                            <li><strong>Le Palais Royal et la Piazza Castello</strong> : le cœur politique de l'ancien royaume, entouré de jardins et de musées.</li>
                            <li><strong>Le cours Royal et les cafés historiques</strong> : un patrimoine vivant, entre 17e et 18e siècles, où la tradition du café turinois s'est développée.</li>
                            <li><strong>Le long du Pô et le Parco del Valentino</strong> : les jardins botaniques et le parcours des bords de fleuve, à l'écart de l'agitation.</li>
                            <li><strong>Le quartier de la Crocetta et les enclos</strong> : rues résidentielles et passages couverts typiques du centre-ville.</li>
                        </ul>
                    </div>
                </div>

                <div class="tai-editorial tai-editorial--reverse">
                    <figure class="tai-editorial-media">
                        <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>" alt="Route alpine sinueuse dans un paysage de montagne entre France, Suisse et Italie" width="1448" height="1086" loading="lazy" decoding="async">
                        <figcaption>Routes alpines : le voyage vers l'Italie fait partie de l'expérience.</figcaption>
                    </figure>
                    <div class="tai-editorial-body">
                        <h3>Turin gourmande</h3>
                        <p>Le Piémont est l'une des grandes régions culinaires d'Europe. La ville s'est imposée comme une capitale du chocolat et de la restauration traditionnelle, avec ses trattorias, ses marchés couverts et ses libations locales.</p>
                        <ul class="tai-list">
                            <li>Les marchés couverts du centre, où produits du Piémont et spécialités régionales se côtoient.</li>
                            <li>La tradition du « bicerin », café, chocolat et crème servis en un même verre.</li>
                            <li>Les vins du Piémont, issus des collines environnantes, à découvrir dans les œnobars du centre.</li>
                            <li>Les pâtisseries et confiseries turinoises, héritages d'une tradition café bien vivante.</li>
                        </ul>
                        <p class="tai-note">Vous préparez une journée d'affaires ou une escale à Turin ? <a href="<?= e(url('/voyages-daffaires/')) ?>">Nos voyages d'affaires</a> s'adaptent aux horaires de séjour et de rendez-vous.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Vallée d'Aoste -->
        <section class="tai-section tai-section--cream" aria-labelledby="tai-aoste-title">
            <div class="container">
                <div class="tai-section-head">
                    <p class="section-kicker">2 · La plus petite région d'Italie</p>
                    <h2 id="tai-aoste-title">Découvrir la Vallée d'Aoste</h2>
                    <p>Encaissée entre les plus hauts sommets d'Europe — Mont-Blanc, Cervin, Gran Paradiso — la Vallée d'Aoste se parcourt d'un village à l'autre, entre paysages, patrimoine romain et stations de montagne.</p>
                </div>

                <div class="tai-cards">
                    <article class="tai-card">
                        <div class="tai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20l6.5-11 4 6.5 2.5-4L21 20z"/><circle cx="17" cy="5.5" r="2"/></svg>
                        </div>
                        <h3>Paysages & sommets</h3>
                        <p>Vallées glaciaires, cols panoramiques et sommets emblématiques : le territoire se lit d'abord dans le paysage, du fond de la vallée aux refuges d'altitude.</p>
                    </article>
                    <article class="tai-card">
                        <div class="tai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21V9l8-5 8 5v12"/><path d="M9 21v-6h6v6"/></svg>
                        </div>
                        <h3>Villages & patrimoine</h3>
                        <p>Villages de pierre, châteaux médiévaux et l'enceinte romaine d'Aoste rappellent l'histoire d'une région carrefour entre l'Italie, la France et la Suisse.</p>
                    </article>
                    <article class="tai-card">
                        <div class="tai-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18"/><path d="M5 8l7-5 7 5"/><path d="M5 16l7 5 7-5"/></svg>
                        </div>
                        <h3>Activités de montagne</h3>
                        <p>Randonnées d'été, stations de ski d'hiver, lacs d'altitude et stations thermales : la vallée se vit au rythme des saisons, dans un cadre protégé.</p>
                    </article>
                </div>

                <div class="tai-editorial tai-editorial--reverse tai-editorial--clearance">
                    <figure class="tai-editorial-media">
                        <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée alpine enneigée, paysage de montagne entre villages et sommets" width="1448" height="1086" loading="lazy" decoding="async">
                        <figcaption>Un relief de haute montagne, typique des vallées alpines.</figcaption>
                    </figure>
                    <div class="tai-editorial-body">
                        <h3>Aoste, la Rome des Alpes</h3>
                        <p>Chef-lieu de la région, Aoste conserve un riche passé romain : l'arc d'Auguste, la porte prétorienne et les arènes témoignent d'une fondation antique, dans un cadre de vallée alpine.</p>
                        <ul class="tai-list">
                            <li>Les monuments romains au cœur de la ville, à quelques pas les uns des autres.</li>
                            <li>Le centre médiéval, ses ruelles et sa cathédrale.</li>
                            <li>Les marchés locaux, produits d'altitude et spécialités valdôtaines.</li>
                            <li>Les départs vers les stations et les vallées latérales, à quelques dizaines de minutes.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Organiser le voyage -->
        <section class="tai-section tai-section--charcoal" id="itineraire" aria-labelledby="tai-organiser-title">
            <div class="container">
                <div class="tai-section-head tai-section-head--light">
                    <p class="section-kicker">3 · Préparer son départ</p>
                    <h2 id="tai-organiser-title">Organiser un voyage depuis Chamonix</h2>
                    <p>Un séjour en Piémont ou en Vallée d'Aoste se prépare comme un itinéraire : chaque étape compte, de la traversée du massif du Mont-Blanc jusqu'au cœur de ville.</p>
                </div>

                <div class="tai-steps">
                    <article class="tai-step">
                        <span class="tai-step-num" aria-hidden="true">01</span>
                        <h3>Traverser le massif</h3>
                        <p>La liaison entre Chamonix et l'Italie emprunte le tunnel du Mont-Blanc et les routes alpines. Le trajet se prépare en fonction des horaires de séjour, de la météo de montagne et des éventuels contrôles frontaliers.</p>
                    </article>
                    <article class="tai-step">
                        <span class="tai-step-num" aria-hidden="true">02</span>
                        <h3>Enchaîner ville et vallée</h3>
                        <p>Turin et la Vallée d'Aoste se combinent dans une même boucle : centre historique et gastronomie d'un côté, villages et panoramas de l'autre, selon le temps dont vous disposez.</p>
                    </article>
                    <article class="tai-step">
                        <span class="tai-step-num" aria-hidden="true">03</span>
                        <h3>Coordonner les horaires</h3>
                        <p>Arrivées en avion, retours, escales ou journées d'affaires : les horaires déterminent le rythme du voyage. Indiquez vos contraintes lors de la réservation pour un planning cohérent.</p>
                    </article>
                    <article class="tai-step">
                        <span class="tai-step-num" aria-hidden="true">04</span>
                        <h3>Voyager sans rupture</h3>
                        <p>Un même chauffeur, un véhicule adapté aux bagages et un trajet organisé sur réservation : la continuité entre Chamonix et l'Italie, en français ou en anglais selon vos besoins.</p>
                    </article>
                </div>

                <div class="tai-cross">
                    <div class="tai-cross-copy">
                        <h3>France, Suisse, Italie : vos autres liaisons</h3>
                        <p>La région frontalière se traverse dans les trois sens. Prolongez votre itinéraire vers la <a href="<?= e(url('/transfert-geneve-chamonix/')) ?>">Suisse et l'aéroport de Genève</a>, la <a href="<?= e(url('/transfert-lyon-chamonix/')) ?>">région lyonnaise</a>, le <a href="<?= e(url('/transfert-milan-chamonix/')) ?>">nord de l'Italie</a> ou le <a href="<?= e(url('/transfert-zurich-chamonix/')) ?>">canton de Zurich</a>, avec la même organisation de trajet sur réservation.</p>
                    </div>
                    <div class="tai-cross-cta">
                        <a class="btn btn-gold" href="<?= e(url('/options-itineraires-turin-aoste-annecy-geneve/')) ?>">Voir les itinéraires privés</a>
                        <a class="btn btn-outline" href="<?= e(url('/transfert-turin-chamonix/')) ?>">Transfert Turin–Chamonix</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section class="tai-section tai-section--cream tai-faq" aria-labelledby="tai-faq-title">
            <div class="container tai-faq-grid">
                <div class="tai-faq-intro">
                    <p class="section-kicker">Questions fréquentes</p>
                    <h2 id="tai-faq-title">Préparer un voyage Turin Aoste Italie</h2>
                    <p>Les réponses aux questions les plus courantes sur la région et l'organisation d'un trajet depuis Chamonix.</p>
                </div>
                <div class="tai-faq-list">
                    <details class="tai-faq-item">
                        <summary>Quelles sont les deux destinations principales de la région ?</summary>
                        <p>Turin, capitale du Piémont, et la Vallée d'Aoste, région de haute montagne entièrement enclavée entre les plus hauts sommets d'Europe. Les deux territoires se rejoignent facilement dans un même séjour.</p>
                    </details>
                    <details class="tai-faq-item">
                        <summary>Peut-on enchaîner Turin et la Vallée d'Aoste depuis Chamonix ?</summary>
                        <p>Oui. Les deux territoires se situent de l'autre côté du massif du Mont-Blanc et se prêtent à un itinéraire combiné, en fonction du nombre de jours de séjour et des horaires de départ.</p>
                    </details>
                    <details class="tai-faq-item">
                        <summary>Comment se déroule un trajet depuis Chamonix vers l'Italie ?</summary>
                        <p>Le trajet emprunte le tunnel du Mont-Blanc et les routes alpines. Il se réserve à l'avance : les horaires sont définis selon votre point de départ, votre destination et vos contraintes de séjour, et non annoncés à l'avance.</p>
                    </details>
                    <details class="tai-faq-item">
                        <summary>Quand partir vers la Vallée d'Aoste ?</summary>
                        <p>Le territoire se visite en été comme en hiver : randonnée et villages en saison estivale, stations de ski et sports d'hiver en hiver. Le choix dépend de vos activités et des conditions de montagne.</p>
                    </details>
                    <details class="tai-faq-item">
                        <summary>Pourquoi réserver un transport privé pour ce voyage ?</summary>
                        <p>Pour conserver une seule organisation de bout en bout : point de prise en charge, bagages, escales et horaires de séjour gérés dans le même trajet, avec un chauffeur habitué aux liaisons transfrontalières.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- Destinations liées -->
        <section class="tai-section tai-section--dark tai-related" aria-labelledby="tai-related-title">
            <div class="container">
                <div class="tai-section-head tai-section-head--light">
                    <p class="section-kicker">Poursuivre l'itinéraire</p>
                    <h2 id="tai-related-title">Destinations & transferts liés</h2>
                </div>
                <div class="destination-grid">
                    <article class="destination-card">
                        <div class="destination-card-media">
                            <img src="<?= e(asset('images/alpes-destination-milan.webp')) ?>" alt="Dôme de Milan, monument emblématique de la capitale lombarde" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="destination-card-body">
                            <p class="destination-card-region">Lombardie · Italie</p>
                            <h3>Transfert Milan – Chamonix</h3>
                            <p class="destination-card-desc">Liaison vers la métropole lombarde, à prévoir sur réservation depuis la vallée.</p>
                            <div class="destination-card-links">
                                <a class="service-link" href="<?= e(url('/transfert-milan-chamonix/')) ?>">Découvrir ce transfert</a>
                            </div>
                        </div>
                    </article>
                    <article class="destination-card">
                        <div class="destination-card-media">
                            <img src="<?= e(asset('images/alpes-destination-geneve-aeroport.webp')) ?>" alt="Genève et son aéroport, plaque tournante transfrontalière" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="destination-card-body">
                            <p class="destination-card-region">Suisse · Genève</p>
                            <h3>Transfert Genève – Chamonix</h3>
                            <p class="destination-card-desc">La plaque tournante transfrontalière la plus proche, en route vers l'Italie.</p>
                            <div class="destination-card-links">
                                <a class="service-link" href="<?= e(url('/transfert-geneve-chamonix/')) ?>">Découvrir ce transfert</a>
                            </div>
                        </div>
                    </article>
                    <article class="destination-card">
                        <div class="destination-card-media">
                            <img src="<?= e(asset('images/alpes-destination-annecy.webp')) ?>" alt="Lac d'Annecy et sa vieille ville, étape française de l'itinéraire" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="destination-card-body">
                            <p class="destination-card-region">France · Haute-Savoie</p>
                            <h3>Annecy & les étapes françaises</h3>
                            <p class="destination-card-desc">Prolongez l'itinéraire côté français, entre lac et vieille ville.</p>
                            <div class="destination-card-links">
                                <a class="service-link" href="<?= e(url('/options-itineraires-turin-aoste-annecy-geneve/')) ?>">Voir les itinéraires</a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Final CTA -->
        <section class="tai-final-cta final-cta" aria-labelledby="tai-cta-title">
            <div class="tai-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
                <span class="final-cta-overlay"></span>
            </div>
            <div class="container tai-final-cta-content final-cta-content">
                <p class="section-kicker">Réservation</p>
                <h2 id="tai-cta-title">Prêt pour votre escapade italienne ?</h2>
                <p>Réservez votre trajet privé depuis Chamonix vers Turin ou la Vallée d'Aoste et voyagez en continuant à profiter des paysages alpins.</p>
                <div class="final-cta-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/">Réserver en ligne</a>
                    <a class="btn btn-outline" href="<?= e(url('/contacter-nous/')) ?>">Nous contacter</a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
