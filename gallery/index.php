<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Galerie photos chauffeur privé à Chamonix | Alpes Transport';
$pageDescription = "Découvrez la galerie Alpes Transport : véhicules avec chauffeur, transferts aéroport, Chamonix, Mont-Blanc et destinations alpines. Réservez votre trajet privé.";
$canonical = 'https://alpestransport.fr/gallery/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-destination-vallee-chamonix.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-destination-vallee-chamonix.webp');
$activeNav = '';

$galleryImages = [
    // Notre flotte (real provided photos, optimized WebP copies; originals preserved)
    ['src' => 'images/alpes-flotte-transfert-neige-montagne.webp', 'w' => 1600, 'h' => 1187, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Véhicule avec chauffeur Alpes Transport lors d’un transfert privé sous la neige dans les Alpes', 'caption' => 'Transfert privé en conditions hivernales'],
    ['src' => 'images/alpes-flotte-vehicule-chauffeur-neige.webp', 'w' => 1200, 'h' => 1600, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Véhicule avec chauffeur privé sur une route alpine enneigée près de Chamonix', 'caption' => 'Route alpine enneigée'],
    ['src' => 'images/alpes-flotte-transfert-prive-nuit.webp', 'w' => 1200, 'h' => 1600, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Véhicule avec chauffeur préparé pour un transfert privé en soirée', 'caption' => 'Transfert privé en soirée'],
    ['src' => 'images/alpes-flotte-chauffeur-prive-ville.webp', 'w' => 1200, 'h' => 1600, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Chauffeur privé au volant lors d’un déplacement urbain', 'caption' => 'Déplacement avec chauffeur privé'],
    ['src' => 'images/alpes-flotte-vehicule-premium-route.webp', 'w' => 1200, 'h' => 1600, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Véhicule premium avec chauffeur sur la route pour un trajet privé', 'caption' => 'Trajet privé sur mesure'],
    ['src' => 'images/alpes-flotte-vehicule-tout-terrain-alpes.webp', 'w' => 1024, 'h' => 768, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'Véhicule tout-terrain avec chauffeur pour les routes alpines', 'caption' => 'Confort sur les routes alpines'],
    ['src' => 'images/alpes-flotte-vehicule-chauffeur-prive.webp', 'w' => 1024, 'h' => 768, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'V?hicule avec chauffeur pour un transfert priv? en montagne', 'caption' => 'V?hicule avec chauffeur'],
    ['src' => 'images/alpes-flotte-transfert-aeroport-prive.webp', 'w' => 1076, 'h' => 1518, 'cat' => 'flotte', 'label' => 'Notre flotte', 'alt' => 'V?hicule avec chauffeur pr?par? pour un transfert a?roport', 'caption' => 'D?part transfert a?roport'],

    // Chamonix & Mont-Blanc
    ['src' => 'images/alpes-destination-vallee-chamonix.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'chamonix', 'label' => 'Chamonix & Mont-Blanc', 'alt' => 'Vallée de Chamonix et massif du Mont-Blanc dans les Alpes françaises', 'caption' => 'Vallée de Chamonix-Mont-Blanc'],
    ['src' => 'images/alpes-hero-valley.webp', 'w' => 1672, 'h' => 941, 'cat' => 'chamonix', 'label' => 'Chamonix & Mont-Blanc', 'alt' => 'Vue alpine sur la vallée de Chamonix au pied du Mont-Blanc', 'caption' => 'Au cœur de la vallée alpine'],
    ['src' => 'images/alpes-about-chamonix.webp', 'w' => 1536, 'h' => 1024, 'cat' => 'chamonix', 'label' => 'Chamonix & Mont-Blanc', 'alt' => 'Panorama de Chamonix entouré par les montagnes alpines', 'caption' => 'Chamonix, porte des Alpes'],
    ['src' => 'images/alpes-chamonix-alpine-tour.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'chamonix', 'label' => 'Chamonix & Mont-Blanc', 'alt' => 'Route alpine et paysage de montagne près de Chamonix-Mont-Blanc', 'caption' => 'Route alpine du Mont-Blanc'],

    // Transferts & Aéroports
    ['src' => 'images/alpes-airport-transfer.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'aeroports', 'label' => 'Transferts & Aéroports', 'alt' => 'Transfert aéroport privé avec chauffeur vers Chamonix', 'caption' => 'Transfert aéroport sur réservation'],
    ['src' => 'images/alpes-destination-geneve-aeroport.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'aeroports', 'label' => 'Transferts & Aéroports', 'alt' => 'Aéroport de Genève, point de départ pour un transfert vers Chamonix', 'caption' => 'Aéroport de Genève'],
    ['src' => 'images/alpes-lyon-saint-exupery-airport.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'aeroports', 'label' => 'Transferts & Aéroports', 'alt' => 'Aéroport de Lyon-Saint-Exupéry pour un transfert privé vers les Alpes', 'caption' => 'Lyon-Saint-Exupéry'],
    ['src' => 'images/zurich-airport-private-transfer.webp', 'w' => 1586, 'h' => 992, 'cat' => 'aeroports', 'label' => 'Transferts & Aéroports', 'alt' => 'Transfert privé à l’aéroport de Zurich pour rejoindre Chamonix', 'caption' => 'Aéroport de Zurich'],
    ['src' => 'images/zurich-chamonix-alpine-transfer.webp', 'w' => 1586, 'h' => 992, 'cat' => 'aeroports', 'label' => 'Transferts & Aéroports', 'alt' => 'Trajet privé entre Zurich et Chamonix à travers les paysages alpins', 'caption' => 'Route Zurich – Chamonix'],

    // Destinations Alpines
    ['src' => 'images/alpes-destination-montreux.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Montreux au bord du lac Léman, destination desservie depuis Chamonix', 'caption' => 'Montreux, lac Léman'],
    ['src' => 'images/alpes-destination-annecy.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Annecy et ses canaux, destination alpine depuis Chamonix', 'caption' => 'Annecy'],
    ['src' => 'images/alpes-destination-courmayeur.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Courmayeur au pied du Mont-Blanc côté italien', 'caption' => 'Courmayeur'],
    ['src' => 'images/alpes-destination-megeve.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Village alpin de Megève dans les Alpes françaises', 'caption' => 'Megève'],
    ['src' => 'images/alpes-destination-interlaken.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Interlaken entre lacs et montagnes en Suisse', 'caption' => 'Interlaken'],
    ['src' => 'images/alpes-destination-milan.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'destinations', 'label' => 'Destinations alpines', 'alt' => 'Milan, destination accessible en transfert privé depuis Chamonix', 'caption' => 'Milan'],

    // Voyages & Occasions
    ['src' => 'images/alpes-voyages-pour-mariages-et-evenements.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'occasions', 'label' => 'Voyages & Occasions', 'alt' => 'Transport privé pour mariage et événement dans les Alpes', 'caption' => 'Mariages et événements'],
    ['src' => 'images/alpes-voyages-daffaires.webp', 'w' => 1672, 'h' => 941, 'cat' => 'occasions', 'label' => 'Voyages & Occasions', 'alt' => 'Chauffeur privé pour un voyage d’affaires au départ de Chamonix', 'caption' => 'Voyages d’affaires'],
    ['src' => 'images/alpes-evenements-occasions-speciales.webp', 'w' => 1672, 'h' => 941, 'cat' => 'occasions', 'label' => 'Voyages & Occasions', 'alt' => 'Service de transport privé pour une occasion spéciale dans les Alpes', 'caption' => 'Occasions spéciales'],
    ['src' => 'images/alpes-private-chauffeur.webp', 'w' => 1448, 'h' => 1086, 'cat' => 'occasions', 'label' => 'Voyages & Occasions', 'alt' => 'Chauffeur privé Alpes Transport pour un déplacement sur mesure', 'caption' => 'Service chauffeur privé'],
];

$imageObjects = [];
foreach ($galleryImages as $img) {
    $imageObjects[] = [
        '@type' => 'ImageObject',
        'contentUrl' => 'https://alpestransport.fr' . asset($img['src']),
        'url' => 'https://alpestransport.fr' . asset($img['src']),
        'caption' => $img['caption'],
        'name' => $img['caption'],
    ];
}

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Galerie', 'item' => $canonical],
        ],
    ],
    [
        '@type' => ['CollectionPage', 'ImageGallery'],
        '@id' => $canonical . '#gallery',
        'url' => $canonical,
        'name' => 'Galerie photos Alpes Transport',
        'description' => $pageDescription,
        'inLanguage' => 'fr-FR',
        'isPartOf' => ['@id' => 'https://alpestransport.fr/#website'],
        'about' => ['@id' => 'https://alpestransport.fr/#business'],
        'hasPart' => $imageObjects,
    ],
];

$categories = [
    ['key' => 'all', 'label' => 'Toutes les photos'],
    ['key' => 'flotte', 'label' => 'Notre flotte'],
    ['key' => 'chamonix', 'label' => 'Chamonix & Mont-Blanc'],
    ['key' => 'aeroports', 'label' => 'Transferts & Aéroports'],
    ['key' => 'destinations', 'label' => 'Destinations alpines'],
    ['key' => 'occasions', 'label' => 'Voyages & Occasions'],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/gallery.css')) ?>">
</head>
<body class="page-gallery">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">

        <!-- HERO -->
        <section class="gl-hero" aria-labelledby="gl-hero-title">
            <div class="gl-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="gl-hero-overlay" aria-hidden="true"></div>
            <div class="container gl-hero-inner">
                <div class="gl-hero-copy">
                    <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>GALERIE ALPES TRANSPORT</p>
                    <p class="gl-kicker">L’esprit du voyage alpin</p>
                    <h1 class="gl-hero-title" id="gl-hero-title">Galerie photos <em>Alpes Transport</em></h1>
                    <p class="gl-hero-lead">Un aperçu en images de l’univers Alpes Transport : véhicules avec chauffeur, routes alpines, transferts aéroport et destinations autour de Chamonix-Mont-Blanc.</p>
                    <div class="hero-actions gl-hero-actions">
                        <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                            RÉSERVER UN TRAJET
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="#galerie">
                            DÉCOUVRIR LA GALERIE
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v13m-5-5 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                    </div>
                </div>
                <aside class="gl-hero-panel" aria-label="Repères de la galerie">
                    <p class="gl-panel-label">EN IMAGES</p>
                    <ul class="gl-panel-list">
                        <li><span class="gl-panel-name">Véhicules</span><span class="gl-panel-value">Flotte avec chauffeur</span></li>
                        <li><span class="gl-panel-name">Territoire</span><span class="gl-panel-value">Chamonix &amp; Mont-Blanc</span></li>
                        <li><span class="gl-panel-name">Trajets</span><span class="gl-panel-value">Aéroports &amp; destinations alpines</span></li>
                        <li><span class="gl-panel-name">Sur réservation</span><span class="gl-panel-value">Voyages privés &amp; occasions</span></li>
                    </ul>
                    <p class="gl-panel-note">Chaque trajet est organisé sur réservation, selon votre itinéraire et vos besoins.</p>
                </aside>
            </div>
        </section>

        <!-- INTRO / FILTERS + GRID -->
        <section class="gl-gallery section-paper" id="galerie" aria-labelledby="gl-gallery-title">
            <div class="container">
                <div class="gl-gallery-head">
                    <div class="gl-gallery-head-copy">
                        <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>COLLECTION</p>
                        <h2 id="gl-gallery-title">L&rsquo;esprit du voyage <span class="gold">alpin</span></h2>
                        <p class="gl-gallery-lead">De la vall?e de Chamonix aux a?roports de la r?gion, cette galerie rassemble des images de nos trajets, de nos v?hicules avec chauffeur et des destinations que nous desservons en France, en Suisse et en Italie.</p>
                    </div>
                    <p class="gl-gallery-count"><span id="gl-count"><?= count($galleryImages) ?></span> photos</p>
                </div>

                <div class="gl-filters" aria-label="Filtrer la galerie">
                    <?php foreach ($categories as $i => $cat): ?>
                        <button type="button" class="gl-filter<?= $i === 0 ? ' is-active' : '' ?>" data-filter="<?= e($cat['key']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
                            <?= e($cat['label']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="gl-grid" id="gl-grid">
                    <?php foreach ($galleryImages as $index => $img): 
                        $src = asset($img['src']);
                    ?>
                        <figure class="gl-item" data-category="<?= e($img['cat']) ?>">
                            <button type="button"
                                class="gl-card"
                                data-index="<?= $index ?>"
                                data-full="<?= e($src) ?>"
                                data-alt="<?= e($img['alt']) ?>"
                                data-caption="<?= e($img['caption']) ?>"
                                data-label="<?= e($img['label']) ?>"
                                aria-label="Ouvrir la photo : <?= e($img['caption']) ?>">
                                <span class="gl-media">
                                    <img src="<?= e($src) ?>" alt="<?= e($img['alt']) ?>" width="<?= (int)$img['w'] ?>" height="<?= (int)$img['h'] ?>" loading="lazy" decoding="async">
                                </span>
                                <span class="gl-overlay" aria-hidden="true">
                                    <span class="gl-overlay-inner">
                                        <span class="gl-overlay-cat"><?= e($img['label']) ?></span>
                                        <span class="gl-overlay-caption"><?= e($img['caption']) ?></span>
                                        <span class="gl-overlay-plus">Voir la photo</span>
                                    </span>
                                </span>
                            </button>
                            <figcaption class="gl-caption">
                                <span class="gl-caption-cat"><?= e($img['label']) ?></span>
                                <span class="gl-caption-text"><?= e($img['caption']) ?></span>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
                <p class="gl-empty" id="gl-empty" hidden>Aucune photo dans cette cat?gorie.</p>
            </div>
        </section>

        <!-- EDITORIAL / TRUST STRIP -->
        <section class="gl-trust" aria-labelledby="gl-trust-title">
            <div class="container gl-trust-inner">
                <div class="gl-trust-copy">
                    <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>ALPES TRANSPORT</p>
                    <h2 id="gl-trust-title">Chaque trajet, <span class="gold">une attention particuli?re</span></h2>
                    <p class="gl-trust-lead">Alpes Transport accompagne vos d?placements priv?s ? Chamonix-Mont-Blanc et dans les Alpes. Des transferts a?roport aux trajets sur mesure, nous organisons chaque course avec soin, discr?tion et ponctualit?.</p>
                </div>
                <div class="gl-trust-grid">
                    <article class="gl-trust-card">
                        <p class="gl-trust-num">01</p>
                        <h3>Chauffeur priv?</h3>
                        <p>Un service de <a class="gl-inline-link" href="/chauffeur-prive-chamonix/">chauffeur priv? ? Chamonix</a> pour vos trajets locaux, vos rendez-vous et vos d?placements sur r?servation.</p>
                    </article>
                    <article class="gl-trust-card">
                        <p class="gl-trust-num">02</p>
                        <h3>Transferts a?roport</h3>
                        <p>Des <a class="gl-inline-link" href="/transferts-aeroport/">transferts a?roport</a> vers Gen?ve, Lyon, Milan et d?autres destinations, avec une prise en charge adapt?e ? votre itin?raire.</p>
                    </article>
                    <article class="gl-trust-card">
                        <p class="gl-trust-num">03</p>
                        <h3>Destinations alpines</h3>
                        <p>Des trajets vers les <a class="gl-inline-link" href="/destinations/">destinations alpines</a> et des <a class="gl-inline-link" href="/service-touristique/">excursions touristiques</a> pour d?couvrir la r?gion en toute s?r?nit?.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="gl-cta" aria-labelledby="gl-cta-title">
            <div class="gl-cta-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="" width="1448" height="1086" loading="lazy" decoding="async">
            </div>
            <div class="gl-cta-overlay" aria-hidden="true"></div>
            <div class="container gl-cta-inner">
                <p class="eyebrow eyebrow--center"><span class="eyebrow-line" aria-hidden="true"></span>R?SERVER VOTRE TRAJET<span class="eyebrow-line" aria-hidden="true"></span></p>
                <h2 id="gl-cta-title">Pr?t ? prendre <span class="gold">la route ?</span></h2>
                <p class="gl-cta-lead">R?servez votre chauffeur priv? depuis Chamonix pour un transfert a?roport, un trajet longue distance ou un d?placement sur mesure.</p>
                <div class="gl-cta-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        R?SERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="/contacter-nous/">
                        NOUS CONTACTER
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <p class="gl-cta-links">D?couvrez aussi nos <a href="/nos-services/">services</a> et nos <a href="/destinations/">destinations</a>.</p>
            </div>
        </section>
    </main>

    <!-- LIGHTBOX -->
    <div class="gl-lightbox" id="gl-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Visionneuse de photos">
        <div class="gl-lightbox-dialog" role="document">
            <div class="gl-lightbox-bar">
                <p class="gl-lightbox-counter" id="gl-lb-counter"></p>
                <button type="button" class="gl-lb-close" id="gl-lb-close" aria-label="Fermer la galerie">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                </button>
            </div>
            <div class="gl-lightbox-figure">
                <button type="button" class="gl-lb-nav gl-lb-prev" id="gl-lb-prev" aria-label="Photo pr?c?dente">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 19l-7-7 7-7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                </button>
                <figure class="gl-lightbox-media">
                    <img id="gl-lb-img" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" alt="" width="1600" height="1200">
                    <figcaption class="gl-lightbox-caption">
                        <span class="gl-lb-cat" id="gl-lb-cat"></span>
                        <span class="gl-lb-cap" id="gl-lb-cap"></span>
                    </figcaption>
                </figure>
                <button type="button" class="gl-lb-nav gl-lb-next" id="gl-lb-next" aria-label="Photo suivante">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m9 5 7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                </button>
            </div>
        </div>
    </div>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
    <script src="<?= e(asset('js/gallery.js')) ?>" defer></script>
</body>
</html>
