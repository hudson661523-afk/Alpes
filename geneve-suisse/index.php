<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Genève Suisse : guide de la ville et du lac Léman | Alpes Transport';
$pageDescription = 'Découvrez Genève, Suisse : le Jet d’Eau, la vieille ville, le lac Léman et les quartiers internationaux. Préparez aussi votre trajet privé depuis Chamonix.';
$canonical = 'https://alpestransport.fr/geneve-suisse/';
$ogImage = 'https://alpestransport.fr' . asset('images/geneve-suisse-jet-deau-lac-leman.webp');
$ogType = 'website';
$preloadImage = asset('images/geneve-suisse-jet-deau-lac-leman.webp');
$activeNav = 'destinations';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Genève, Suisse', 'item' => $canonical],
        ],
    ],
    [
        '@type' => 'TouristDestination',
        '@id' => $canonical . '#destination',
        'name' => 'Genève',
        'description' => 'Genève, en Suisse, au bord du lac Léman : le Jet d’Eau, la vieille ville, les quartiers internationaux et les deux rives du Rhône.',
        'url' => $canonical,
        'containedInPlace' => ['@type' => 'Country', 'name' => 'Suisse'],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => 46.2044, 'longitude' => 6.1432],
        'includesAttraction' => [
            ['@type' => 'TouristAttraction', 'name' => 'Le Jet d’Eau'],
            ['@type' => 'TouristAttraction', 'name' => 'La vieille ville de Genève'],
            ['@type' => 'TouristAttraction', 'name' => 'Le Palais des Nations'],
            ['@type' => 'TouristAttraction', 'name' => 'Le lac Léman'],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/geneve-suisse.css')) ?>">
</head>
<body class="page-geneve-suisse">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- 1 · Hero -->
        <section class="gs-hero" aria-labelledby="gs-hero-title">
            <div class="gs-hero-media">
                <img
                    src="<?= e(asset('images/geneve-suisse-jet-deau-lac-leman.webp')) ?>"
                    alt="Le Jet d’Eau s’élève devant le lac Léman, avec les Alpes en arrière-plan (illustration éditoriale)"
                    width="2400"
                    height="1350"
                    fetchpriority="high"
                    decoding="async"
                >
            </div>
            <div class="gs-hero-scrim" aria-hidden="true"></div>

            <div class="container gs-hero-inner">
                <div class="gs-hero-panel">
                    <nav class="gs-breadcrumb" aria-label="Fil d’Ariane">
                        <ol>
                            <li><a href="/">Accueil</a></li>
                            <li aria-current="page"><span class="gs-breadcrumb-sep" aria-hidden="true">/</span> Genève, Suisse</li>
                        </ol>
                    </nav>

                    <p class="gs-kicker"><span class="gs-kicker-line" aria-hidden="true"></span>Genève · Suisse</p>

                    <h1 class="gs-hero-title" id="gs-hero-title">Genève Suisse&nbsp;: la ville <em>entre lac et montagnes</em></h1>

                    <p class="gs-hero-lead">Une cité internationale posée au bout du lac Léman, où les ruelles médiévales côtoient les quais, les parcs et les grandes organisations. Voici ce qu’il faut voir à Genève, et comment la rejoindre depuis Chamonix.</p>

                    <div class="hero-actions gs-hero-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            Réserver un trajet privé
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a class="btn gs-btn-ghost" href="#geneve-en-un-regard">Découvrir la ville</a>
                    </div>

                    <p class="gs-hero-credit">Illustration éditoriale · le Jet d’Eau et le lac Léman</p>
                </div>
            </div>
        </section>

        <!-- Sommaire -->
        <nav class="gs-index" aria-label="Sommaire de la page">
            <div class="container">
                <ol class="gs-index-list">
                    <li><a href="#geneve-en-un-regard"><span aria-hidden="true">01</span>Un regard</a></li>
                    <li><a href="#lac-leman"><span aria-hidden="true">02</span>Le lac</a></li>
                    <li><a href="#vieille-ville"><span aria-hidden="true">03</span>La vieille ville</a></li>
                    <li><a href="#geneve-internationale"><span aria-hidden="true">04</span>Genève internationale</a></li>
                    <li><a href="#deux-rives"><span aria-hidden="true">05</span>Deux rives</a></li>
                    <li><a href="#une-journee"><span aria-hidden="true">06</span>Une journée</a></li>
                </ol>
            </div>
        </nav>

        <!-- 2 · Genève en un regard -->
        <section class="gs-section gs-look" id="geneve-en-un-regard" aria-labelledby="gs-look-title">
            <div class="container gs-look-grid">
                <div class="gs-look-head">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">01</span><span class="gs-kicker-line" aria-hidden="true"></span>La ville</p>
                    <h2 id="gs-look-title">Genève <em>en un regard</em></h2>
                </div>

                <div class="gs-look-body">
                    <p>Genève Suisse tient ensemble des registres que peu de villes parviennent à marier&nbsp;: une vieille ville de pierre et de ruelles, un front de lac ouvert sur les montagnes, et l’un des quartiers diplomatiques les plus denses d’Europe. Le tout à taille humaine, dans un canton francophone où l’on passe vite d’une rive à l’autre.</p>
                    <p>La ville s’est construite là où le Rhône quitte le lac Léman. Cette géographie explique beaucoup de son caractère&nbsp;: les quais organisent la promenade, le lac adoucit la lumière et les Alpes ferment l’horizon. Elle éclaire aussi sa vocation internationale, entre aéroport, organisations et institutions scientifiques.</p>

                    <dl class="gs-facts">
                        <div class="gs-fact">
                            <dt>Canton</dt>
                            <dd>Genève</dd>
                        </div>
                        <div class="gs-fact">
                            <dt>Lac</dt>
                            <dd>Léman</dd>
                        </div>
                        <div class="gs-fact">
                            <dt>Langue</dt>
                            <dd>Français</dd>
                        </div>
                        <div class="gs-fact">
                            <dt>Monnaie</dt>
                            <dd>Franc suisse</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- 3 · Le lac Léman -->
        <section class="gs-section gs-lake" id="lac-leman" aria-labelledby="gs-lake-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">02</span><span class="gs-kicker-line" aria-hidden="true"></span>Le lac</p>
                    <h2 id="gs-lake-title">Genève Suisse <em>et le lac Léman</em></h2>
                </header>

                <div class="gs-lake-grid">
                    <div class="gs-body">
                        <p>Le lac Léman est l’un des plus grands lacs d’Europe occidentale, et Genève en occupe l’extrémité. La ville lui doit ses promenades, ses bains publics et l’une de ses images les plus célèbres&nbsp;: le Jet d’Eau, haut de 140 mètres, qui projette 500 litres d’eau par seconde à 200&nbsp;km/h. Visible depuis les quais et le pont du Mont-Blanc, il s’est imposé comme le signal de la ville, dressé face aux Alpes.</p>
                        <p>La promenade se poursuit d’un parc à l’autre. Le Jardin anglais, sur la rive gauche, abrite l’Horloge fleurie&nbsp;; les Bains des Pâquis, sur la rive droite, offrent une baignade en plein lac et une vue directe sur la rade. Pour prendre de la distance, les bateaux de la Compagnie générale de navigation sur le lac Léman desservent les ports du lac, dont plusieurs en France voisine.</p>
                        <p class="gs-note">Les horaires et les escales varient selon la saison&nbsp;: le site de <a href="https://www.cgn.ch/" target="_blank" rel="noopener noreferrer">la CGN</a> et celui de <a href="https://www.geneve.com/" target="_blank" rel="noopener noreferrer">Genève Tourisme</a> donnent les informations à jour.</p>
                    </div>

                    <ul class="gs-escales" aria-label="Trois façons d’approcher le lac">
                        <li>
                            <span class="gs-escale-num" aria-hidden="true">01</span>
                            <h3>Le Jet d’Eau</h3>
                            <p>Cent quarante mètres d’eau au bout du Jardin anglais, face au large et aux sommets.</p>
                        </li>
                        <li>
                            <span class="gs-escale-num" aria-hidden="true">02</span>
                            <h3>Les Bains des Pâquis</h3>
                            <p>Bains publics sur la rive droite, ouverts à la baignade comme à la flânerie.</p>
                        </li>
                        <li>
                            <span class="gs-escale-num" aria-hidden="true">03</span>
                            <h3>Les Mouettes</h3>
                            <p>Petits bateaux jaunes qui traversent la rade d’une rive à l’autre, d’un quai à l’autre.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 4 · La vieille ville -->
        <section class="gs-section gs-heritage" id="vieille-ville" aria-labelledby="gs-heritage-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">03</span><span class="gs-kicker-line" aria-hidden="true"></span>Le patrimoine</p>
                    <h2 id="gs-heritage-title">La vieille ville, <em>cœur historique</em></h2>
                </header>

                <div class="gs-editorial">
                    <figure class="gs-figure">
                        <div class="gs-figure-media">
                            <img
                                src="<?= e(asset('images/geneve-suisse-vieille-ville-saint-pierre.webp')) ?>"
                                alt="Toits et façades de la vieille ville de Genève, dominés par la cathédrale Saint-Pierre (illustration éditoriale)"
                                width="1600"
                                height="1200"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <figcaption>La vieille ville et la cathédrale Saint-Pierre, vues depuis les hauteurs de la cité. Illustration éditoriale.</figcaption>
                    </figure>

                    <div class="gs-body">
                        <h3>La cathédrale Saint-Pierre</h3>
                        <p>La vieille ville occupe la colline de la rive gauche, au-dessus des quais. On y monte par des ruelles étroites, entre façades anciennes et cours discrètes, jusqu’à la cathédrale Saint-Pierre. Devenue temple protestant après la Réforme, elle domine la ville&nbsp;; ses tours offrent l’un des points de vue les plus complets sur le lac et les toits.</p>

                        <h3>Du Bourg-de-Four aux Bastions</h3>
                        <p>Autour de la place du Bourg-de-Four, cœur commerçant du quartier depuis des siècles, les terrasses occupent l’espace laissé par les marchés d’autrefois. Un peu plus bas, le parc des Bastions aligne le Mur des Réformateurs, tandis que la Maison Tavel rappelle l’histoire domestique de la cité. Le quartier se visite à pied, sans itinéraire rigide.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5 · Genève internationale -->
        <section class="gs-section gs-international" id="geneve-internationale" aria-labelledby="gs-international-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">04</span><span class="gs-kicker-line" aria-hidden="true"></span>Genève internationale</p>
                    <h2 id="gs-international-title">La ville <em>des organisations</em></h2>
                </header>

                <div class="gs-editorial gs-editorial--reverse">
                    <figure class="gs-figure">
                        <div class="gs-figure-media">
                            <img
                                src="<?= e(asset('images/geneve-suisse-palais-des-nations.webp')) ?>"
                                alt="Le Palais des Nations et son parc, à Genève (illustration éditoriale)"
                                width="1600"
                                height="1200"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <figcaption>Le Palais des Nations, dans le parc de l’Ariana. Illustration éditoriale.</figcaption>
                    </figure>

                    <div class="gs-body">
                        <h3>Le Palais des Nations</h3>
                        <p>Genève doit une partie de son visage aux organisations qui s’y sont installées au XXe siècle. Le Palais des Nations, construit pour la Société des Nations dans le parc de l’Ariana, accueille aujourd’hui l’office européen des Nations unies. Plus de 40 organisations internationales et des centaines d’ONG y ont leur siège ou une représentation&nbsp;; leurs abords, entre pelouses et grands arbres, contrastent avec l’agitation du centre.</p>

                        <h3>Le CERN et la Genève scientifique</h3>
                        <p>À Meyrin, le CERN explore la matière depuis 1954 avec le Grand collisionneur de hadrons, un anneau de 27 kilomètres. L’organisation propose des expositions et des visites selon un calendrier précis, à vérifier avant de venir. Entre ces deux pôles, Genève abrite aussi le siège du Comité international de la Croix-Rouge, fondé dans la ville au XIXe siècle.</p>

                        <p class="gs-note">Pour préparer une visite&nbsp;: <a href="https://www.unog.ch/" target="_blank" rel="noopener noreferrer">l’Office des Nations unies à Genève</a> et le <a href="https://home.cern/" target="_blank" rel="noopener noreferrer">CERN</a>.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6 · Deux rives -->
        <section class="gs-banks" id="deux-rives" aria-labelledby="gs-banks-title">
            <div class="container">
                <header class="gs-banks-head">
                    <p class="gs-kicker gs-kicker--light"><span class="gs-kicker-num" aria-hidden="true">05</span><span class="gs-kicker-line" aria-hidden="true"></span>Deux rives</p>
                    <h2 id="gs-banks-title">Deux rives, <em>deux manières de vivre la ville</em></h2>
                    <p class="gs-banks-lead">Le Rhône sépare Genève en deux. Chaque rive a son rythme, ses habitudes et son point de vue sur le lac.</p>
                </header>

                <div class="gs-banks-grid">
                    <article class="gs-bank gs-bank--dark">
                        <p class="gs-bank-label">Rive gauche</p>
                        <h3>La pierre et les musées</h3>
                        <p>C’est la rive de la vieille ville et des collections. On y trouve le Jardin anglais et son Horloge fleurie, les ruelles de la Cité, le quartier des Eaux-Vives et, plus au sud, Carouge, ancienne ville savoyarde aux allures italiennes. Une rive de pierre, de culture et de flânerie.</p>
                        <ul class="gs-bank-list">
                            <li>Jardin anglais</li>
                            <li>Vieille ville</li>
                            <li>Eaux-Vives</li>
                            <li>Carouge</li>
                        </ul>
                    </article>

                    <span class="gs-bank-divider" aria-hidden="true"></span>

                    <article class="gs-bank gs-bank--light">
                        <p class="gs-bank-label">Rive droite</p>
                        <h3>Les quais et le mouvement</h3>
                        <p>Autour de la gare Cornavin et du quartier des Pâquis, la ville arrive, travaille et repart. Le quai du Mont-Blanc longe le lac, les Bains des Pâquis invitent à la baignade et les organisations internationales occupent les quartiers nord. Une rive de mouvement et d’horizons lointains.</p>
                        <ul class="gs-bank-list">
                            <li>Cornavin</li>
                            <li>Pâquis</li>
                            <li>Quai du Mont-Blanc</li>
                            <li>Nations</li>
                        </ul>
                    </article>
                </div>

                <figure class="gs-banks-media">
                    <img
                        src="<?= e(asset('images/geneve-suisse-quai-mont-blanc.webp')) ?>"
                        alt="Promenade du quai du Mont-Blanc le long du lac Léman, à Genève (illustration éditoriale)"
                        width="1800"
                        height="1200"
                        loading="lazy"
                        decoding="async"
                    >
                    <figcaption>Le quai du Mont-Blanc et le lac Léman, côté rive droite. Illustration éditoriale.</figcaption>
                </figure>
            </div>
        </section>

        <!-- 7 · Une journée -->
        <section class="gs-section gs-day" id="une-journee" aria-labelledby="gs-day-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">06</span><span class="gs-kicker-line" aria-hidden="true"></span>Un fil conducteur</p>
                    <h2 id="gs-day-title">Une journée à Genève, <em>trois temps</em></h2>
                    <p class="gs-chapter-lead">De l’histoire au large, puis aux quais&nbsp;: un rythme simple pour découvrir la ville sans courir.</p>
                </header>

                <ol class="gs-day-grid">
                    <li>
                        <span class="gs-day-num" aria-hidden="true">01</span>
                        <h3>Matin</h3>
                        <p>Commencer par la vieille ville, la cathédrale Saint-Pierre et la place du Bourg-de-Four, avant que les ruelles ne se remplissent.</p>
                    </li>
                    <li>
                        <span class="gs-day-num" aria-hidden="true">02</span>
                        <h3>Après-midi</h3>
                        <p>Descendre vers le Jardin anglais, longer le lac et prendre le temps de regarder le Jet d’Eau. Pour les curieux de science ou de diplomatie, le quartier des Nations mérite le détour.</p>
                    </li>
                    <li>
                        <span class="gs-day-num" aria-hidden="true">03</span>
                        <h3>Soir</h3>
                        <p>Finir sur les quais, côté Mont-Blanc ou côté Pâquis, quand la lumière tombe sur les Alpes. Les terrasses et les Mouettes offrent alors une autre ville.</p>
                    </li>
                </ol>

                <p class="gs-day-move">Le centre se parcourt à pied et les trams comme les Mouettes permettent de passer d’une rive à l’autre sans voiture. Si vous repartez le soir vers Chamonix, gardez une marge pour la sortie de la ville et les contrôles éventuels à la frontière.</p>

                <p class="gs-day-note">Suggestion de rythme, à adapter selon vos horaires, vos centres d’intérêt et la saison.</p>
            </div>
        </section>

        <!-- 8 · Quand venir -->
        <section class="gs-section gs-seasons" id="quand-venir" aria-labelledby="gs-seasons-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">07</span><span class="gs-kicker-line" aria-hidden="true"></span>Les saisons</p>
                    <h2 id="gs-seasons-title">Quand venir <em>à Genève</em></h2>
                </header>

                <ul class="gs-season-grid">
                    <li>
                        <p class="gs-season-name">Printemps</p>
                        <p>Les parcs reverdissent, les quais se remplissent et la lumière devient plus douce sur le lac. Une saison agréable pour marcher.</p>
                    </li>
                    <li>
                        <p class="gs-season-name">Été</p>
                        <p>Les soirées s’étirent, les bains du lac deviennent le centre de la vie locale et les bateaux sortent en nombre. Les journées peuvent être chaudes.</p>
                    </li>
                    <li>
                        <p class="gs-season-name">Automne</p>
                        <p>Les rives prennent des couleurs plus froides, la saison culturelle reprend et les promenades restent belles. Une période calme pour les musées.</p>
                    </li>
                    <li>
                        <p class="gs-season-name">Hiver</p>
                        <p>Genève Suisse renoue avec l’Escalade, la fête qui commémore l’attaque de 1602&nbsp;: costumes, cortèges et marmites en chocolat. Les marchés de Noël et les musées occupent les journées plus courtes.</p>
                    </li>
                </ul>

                <p class="gs-note">En pratique, la ville se parcourt agréablement toute l’année&nbsp;: les rives sont exposées au vent et la bise se fait parfois sentir le soir. Les horaires des musées, des bateaux et des sites varient selon la saison&nbsp;: mieux vaut les vérifier avant de partir.</p>
            </div>
        </section>

        <!-- 9 · Depuis Chamonix -->
        <section class="gs-section gs-travel" id="depuis-chamonix" aria-labelledby="gs-travel-title">
            <div class="container gs-travel-grid">
                <div class="gs-travel-copy">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">08</span><span class="gs-kicker-line" aria-hidden="true"></span>Depuis Chamonix</p>
                    <h2 id="gs-travel-title">Rejoindre Genève <em>en privé</em></h2>
                    <p>Rejoindre Genève Suisse depuis Chamonix se fait par la route, en traversant la frontière franco-suisse. L’itinéraire descend la vallée de l’Arve avant de rejoindre les rives du lac. Sa durée dépend de la circulation, de la météo et des contrôles&nbsp;: elle ne peut pas être garantie à l’avance.</p>
                    <p>Alpes Transport organise ces trajets sur réservation, depuis l’aéroport de Genève (GVA), la gare Cornavin ou une adresse dans la ville, dans un sens comme dans l’autre. Les passagers, les bagages et les équipements particuliers sont précisés à la réservation, et la prise en charge est confirmée avec vous. Pour un vol, précisez votre horaire d’arrivée&nbsp;; pour un séjour, l’adresse de votre hébergement.</p>
                    <p>À la réservation, indiquez le nombre de passagers, le volume des bagages et, le cas échéant, les équipements particuliers&nbsp;: skis, poussette ou fauteuil. Le point de rendez-vous est ensuite confirmé avec le chauffeur. Côté suisse comme côté français, une pièce d’identité peut être demandée à la frontière.</p>
                    <p>Selon votre programme, un <a href="/transferts-aeroport/">transfert aéroport</a> ou un <a href="/chauffeur-prive-chamonix/">chauffeur privé dans la vallée de Chamonix</a> peut compléter le trajet. Les horaires de l’aéroport sont à vérifier sur le site de <a href="https://www.gva.ch/fr/" target="_blank" rel="noopener noreferrer">Genève Aéroport</a>.</p>
                </div>

                <ul class="gs-travel-list" aria-label="Pages de trajet vers Genève">
                    <li>
                        <a href="/transfert-geneve-chamonix/">
                            <span>
                                <strong>Transfert Genève – Chamonix</strong>
                                <small>Le trajet organisé, de l’aéroport ou du centre</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </li>
                    <li>
                        <a href="/taxi-geneve-chamonix/">
                            <span>
                                <strong>Taxi Genève – Chamonix</strong>
                                <small>La solution taxi, sur réservation</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </li>
                    <li>
                        <a href="/chauffeur-prive-geneve-chamonix/">
                            <span>
                                <strong>Chauffeur privé Genève – Chamonix</strong>
                                <small>Le service avec chauffeur, dans les deux sens</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </li>
                </ul>
            </div>
        </section>

        <!-- 10 · Autour du lac -->
        <section class="gs-section gs-related" id="rives-du-leman" aria-labelledby="gs-related-title">
            <div class="container">
                <header class="gs-chapter">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">09</span><span class="gs-kicker-line" aria-hidden="true"></span>Autour du lac</p>
                    <h2 id="gs-related-title">Genève <em>et les rives du Léman</em></h2>
                    <p class="gs-chapter-lead">Genève ouvre naturellement sur le reste du lac et des Alpes. Ces étapes prolongent le voyage, à organiser sur réservation depuis Chamonix — retrouvez-les aussi dans <a href="/destinations/">toutes les destinations desservies depuis Chamonix</a>.</p>
                </header>

                <div class="gs-related-grid">
                    <a class="gs-related-card" href="/service-touristique/">
                        <span class="gs-related-media">
                            <img src="<?= e(asset('images/alpes-destination-montreux.webp')) ?>" alt="Excursion privée entre Chamonix et Montreux, en Suisse" width="1448" height="1086" loading="lazy" decoding="async">
                        </span>
                        <span class="gs-related-body">
                            <span class="gs-related-region">Suisse · Riviera vaudoise</span>
                            <h3>Montreux</h3>
                            <p>Les rives du Léman, les quais fleuris et le château de Chillon, au bord du lac.</p>
                            <span class="gs-related-link">Voir le service touristique</span>
                        </span>
                    </a>

                    <a class="gs-related-card" href="/service-touristique/">
                        <span class="gs-related-media">
                            <img src="<?= e(asset('images/alpes-destination-annecy.webp')) ?>" alt="Excursion privée entre Chamonix et Annecy" width="1448" height="1086" loading="lazy" decoding="async">
                        </span>
                        <span class="gs-related-body">
                            <span class="gs-related-region">France · Haute-Savoie</span>
                            <h3>Annecy</h3>
                            <p>Le lac et la vieille ville, de l’autre côté de la frontière, entre canaux et montagnes.</p>
                            <span class="gs-related-link">Voir le service touristique</span>
                        </span>
                    </a>

                    <a class="gs-related-card" href="/service-touristique/">
                        <span class="gs-related-media">
                            <img src="<?= e(asset('images/alpes-destination-courmayeur.webp')) ?>" alt="Trajet privé entre Chamonix et Courmayeur en Italie" width="1448" height="1086" loading="lazy" decoding="async">
                        </span>
                        <span class="gs-related-body">
                            <span class="gs-related-region">Italie · Vallée d’Aoste</span>
                            <h3>Courmayeur</h3>
                            <p>Le versant italien du Mont-Blanc, par le tunnel, entre villages et sommets.</p>
                            <span class="gs-related-link">Voir le service touristique</span>
                        </span>
                    </a>

                    <a class="gs-related-card" href="/service-touristique/">
                        <span class="gs-related-media">
                            <img src="<?= e(asset('images/alpes-destination-interlaken.webp')) ?>" alt="Voyage privé entre Chamonix et Interlaken en Suisse" width="1448" height="1086" loading="lazy" decoding="async">
                        </span>
                        <span class="gs-related-body">
                            <span class="gs-related-region">Suisse · Oberland bernois</span>
                            <h3>Interlaken</h3>
                            <p>Entre les lacs de Thoune et de Brienz, au cœur des Alpes bernoises.</p>
                            <span class="gs-related-link">Voir le service touristique</span>
                        </span>
                    </a>
                </div>

                <p class="gs-related-more">Pour aller plus loin&nbsp;: <a href="/turin-aoste-italie/">Turin et la Vallée d’Aoste</a>, et les <a href="/options-itineraires-turin-aoste-annecy-geneve/">itinéraires vers Genève, Annecy et l’Italie</a>.</p>
            </div>
        </section>

        <!-- 11 · FAQ -->
        <section class="gs-section gs-faq" id="faq" aria-labelledby="gs-faq-title">
            <div class="container gs-faq-grid">
                <div class="gs-faq-head">
                    <p class="gs-kicker"><span class="gs-kicker-num" aria-hidden="true">10</span><span class="gs-kicker-line" aria-hidden="true"></span>Questions fréquentes</p>
                    <h2 id="gs-faq-title">Préparer <em>votre visite</em></h2>
                    <p>Les réponses aux questions les plus courantes avant un séjour ou une journée à Genève.</p>
                </div>

                <div class="gs-faq-list">
                    <details class="gs-faq-item">
                        <summary>Que voir à Genève en une journée&nbsp;?<span class="gs-faq-icon" aria-hidden="true"></span></summary>
                        <p>L’essentiel tient en trois temps&nbsp;: la vieille ville et la cathédrale Saint-Pierre le matin, le Jardin anglais et le Jet d’Eau ensuite, puis le quartier des Nations ou un musée. Les quais, eux, se découvrent à toute heure.</p>
                    </details>
                    <details class="gs-faq-item">
                        <summary>Où se trouve le Jet d’Eau&nbsp;?<span class="gs-faq-icon" aria-hidden="true"></span></summary>
                        <p>À l’extrémité du Jardin anglais, sur la rive gauche, face au lac. Il est visible depuis les quais, le pont du Mont-Blanc et une partie de la rive droite.</p>
                    </details>
                    <details class="gs-faq-item">
                        <summary>Comment rejoindre le centre depuis l’aéroport&nbsp;?<span class="gs-faq-icon" aria-hidden="true"></span></summary>
                        <p>L’aéroport de Genève (GVA) dispose d’une gare ferroviaire reliée à la gare Cornavin, ainsi que d’un accès en transports publics et en taxi. Un transfert privé peut aussi être réservé à l’avance, avec prise en charge à l’arrivée.</p>
                    </details>
                    <details class="gs-faq-item">
                        <summary>Faut-il une voiture pour visiter Genève&nbsp;?<span class="gs-faq-icon" aria-hidden="true"></span></summary>
                        <p>Non. Le centre se parcourt à pied et le réseau de tram et de bus est dense. Une voiture devient utile pour les excursions autour du lac ou vers les Alpes, où un chauffeur privé évite de chercher une place.</p>
                    </details>
                    <details class="gs-faq-item">
                        <summary>Peut-on organiser un trajet privé entre Chamonix et Genève&nbsp;?<span class="gs-faq-icon" aria-hidden="true"></span></summary>
                        <p>Oui, sur réservation. La prise en charge peut se faire à l’aéroport, à la gare Cornavin ou à une adresse précise, dans un sens comme dans l’autre. La durée dépend des conditions de circulation et de la frontière, sans engagement d’horaire fixe.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- 12 · Final CTA -->
        <section class="gs-final" aria-labelledby="gs-final-title">
            <div class="gs-final-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="container gs-final-inner">
                <p class="gs-kicker gs-kicker--light"><span class="gs-kicker-line" aria-hidden="true"></span>Votre séjour</p>
                <h2 id="gs-final-title">Votre prochaine visite à Genève <em>commence par un trajet</em></h2>
                <p>Un trajet privé depuis Chamonix, une prise en charge à l’aéroport ou une journée au bord du lac&nbsp;: indiquez-nous votre programme, nous préparons votre trajet.</p>
                <div class="hero-actions gs-final-actions">
                    <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                        Réserver en ligne
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">Nous appeler</a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
