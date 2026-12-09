<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Chauffeur privé Genève Chamonix | Trajet sur réservation';
$pageDescription = 'Réservez votre chauffeur privé Genève Chamonix pour un trajet entre l’aéroport ou le centre de Genève et la vallée de Chamonix. Demande en ligne.';
$canonical = 'https://alpestransport.fr/chauffeur-prive-geneve-chamonix/';
$ogImage = 'https://alpestransport.fr' . asset('images/geneva-lakeside-luxury-chauffeur.webp');
$ogType = 'website';
$preloadImage = asset('images/geneva-lakeside-luxury-chauffeur.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Chauffeur privé Genève – Chamonix', 'item' => $canonical],
        ],
    ],
    [
        '@type' => 'Service',
        '@id' => $canonical . '#service',
        'name' => 'Chauffeur privé Genève Chamonix',
        'serviceType' => 'Chauffeur privé',
        'description' => 'Service de chauffeur privé entre Genève, son aéroport et la vallée de Chamonix-Mont-Blanc, sur réservation.',
        'url' => $canonical,
        'provider' => ['@id' => 'https://alpestransport.fr/#business'],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Genève'],
            ['@type' => 'City', 'name' => 'Chamonix-Mont-Blanc'],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/chauffeur-prive-geneve-chamonix.css')) ?>">
</head>
<body class="page-chauffeur-prive-geneve-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- 1 · Hero -->
        <section class="cpg-hero" aria-labelledby="cpg-hero-title">
            <div class="container cpg-hero-grid">
                <div class="cpg-hero-copy">
                    <nav class="cpg-breadcrumb" aria-label="Fil d’Ariane">
                        <ol>
                            <li><a href="/">Accueil</a></li>
                            <li aria-current="page"><span class="cpg-breadcrumb-sep" aria-hidden="true">/</span> Chauffeur privé Genève – Chamonix</li>
                        </ol>
                    </nav>
                    <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>GENÈVE — CHAMONIX-MONT-BLANC</p>
                    <h1 class="cpg-hero-title" id="cpg-hero-title">Chauffeur privé Genève Chamonix&nbsp;: <em>votre trajet vers la vallée</em></h1>
                    <p class="cpg-hero-lead">Un chauffeur privé Genève Chamonix vous accompagne de l’aéroport ou du centre-ville de Genève jusqu’à votre adresse dans la vallée, et dans le sens inverse. Le trajet est préparé sur réservation selon votre horaire, vos passagers et vos bagages.</p>
                    <div class="hero-actions cpg-hero-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER MON TRAJET
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                    <ul class="cpg-hero-facts" aria-label="Repères du trajet">
                        <li>Aéroport ou centre-ville</li>
                        <li>Dans les deux sens</li>
                        <li>Sur réservation</li>
                    </ul>
                </div>

                <div class="cpg-hero-visual">
                    <figure class="cpg-hero-media">
                        <img
                            src="<?= e(asset('images/geneva-lakeside-luxury-chauffeur.webp')) ?>"
                            alt="Chauffeur privé devant une berline noire au bord du lac Léman, avec les Alpes en arrière-plan"
                            width="1672"
                            height="941"
                            fetchpriority="high"
                            decoding="async"
                        >
                    </figure>
                    <aside class="cpg-ticket" aria-label="Itinéraire du trajet">
                        <p class="cpg-ticket-kicker">Carnet de route</p>
                        <div class="cpg-ticket-route">
                            <div class="cpg-ticket-place">
                                <span class="cpg-ticket-code">Genève</span>
                                <span class="cpg-ticket-sub">Aéroport ou centre</span>
                            </div>
                            <span class="cpg-ticket-arrow" aria-hidden="true">
                                <svg viewBox="0 0 64 12" focusable="false"><path d="M1 6h56" fill="none" stroke="currentColor" stroke-width="1.2" stroke-dasharray="3 4"/><path d="m52 1 6 5-6 5" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                            <div class="cpg-ticket-place cpg-ticket-place-end">
                                <span class="cpg-ticket-code">Chamonix-Mont-Blanc</span>
                                <span class="cpg-ticket-sub">Vallée de Chamonix</span>
                            </div>
                        </div>
                        <p class="cpg-ticket-foot">Trajet transfrontalier · sur réservation</p>
                    </aside>
                </div>
            </div>
        </section>

        <!-- 2 · Route timeline -->
        <section class="cpg-route" id="itineraire" aria-labelledby="cpg-route-title">
            <div class="container">
                <div class="cpg-route-head">
                    <span class="section-kicker">LE TRAJET</span>
                    <h2 id="cpg-route-title">Genève – Chamonix <em>en un regard</em></h2>
                    <p>Un itinéraire transfrontalier entre la Suisse et la France, organisé dans les deux sens. Le départ, la destination et les arrêts sont confirmés avec vous avant le trajet.</p>
                </div>
                <ol class="cpg-route-track">
                    <li class="cpg-route-stop">
                        <span class="cpg-route-num" aria-hidden="true">01</span>
                        <span class="cpg-route-country">Suisse</span>
                        <h3>Genève</h3>
                        <p>Aéroport de Genève ou adresse au centre-ville, selon votre point de départ.</p>
                    </li>
                    <li class="cpg-route-stop">
                        <span class="cpg-route-num" aria-hidden="true">02</span>
                        <span class="cpg-route-country">Suisse – France</span>
                        <h3>Frontière franco-suisse</h3>
                        <p>Des contrôles temporaires peuvent être rétablis, comme le précise la <a href="https://home-affairs.ec.europa.eu/policies/schengen/schengen-area/temporary-reintroduction-border-control_en" target="_blank" rel="noopener noreferrer">Commission européenne</a>. Gardez vos documents accessibles.</p>
                    </li>
                    <li class="cpg-route-stop">
                        <span class="cpg-route-num" aria-hidden="true">03</span>
                        <span class="cpg-route-country">France</span>
                        <h3>Haute-Savoie</h3>
                        <p>La route rejoint la Haute-Savoie avant de monter vers la vallée de Chamonix.</p>
                    </li>
                    <li class="cpg-route-stop">
                        <span class="cpg-route-num" aria-hidden="true">04</span>
                        <span class="cpg-route-country">France</span>
                        <h3>Chamonix-Mont-Blanc</h3>
                        <p>Dépose à l’adresse indiquée&nbsp;: hôtel, chalet, résidence ou point de rendez-vous.</p>
                    </li>
                </ol>
                <p class="cpg-route-note">La durée et l’itinéraire dépendent de la circulation, de la météo et de l’état des routes. Aucun temps de parcours fixe n’est garanti.</p>
            </div>
        </section>

        <!-- 3 · Introduction -->
        <section class="cpg-section cpg-intro" aria-labelledby="cpg-intro-title">
            <div class="container cpg-intro-grid">
                <div class="cpg-intro-copy">
                    <span class="section-kicker">SERVICE TRANSFRONTALIER</span>
                    <h2 id="cpg-intro-title">Un chauffeur privé dédié <em>entre Genève et Chamonix</em></h2>
                    <p>Un chauffeur privé Genève Chamonix se réserve à l’avance, à partir d’une adresse de prise en charge, d’une destination et d’un horaire. Le service concerne les liaisons entre Genève, son aéroport et la vallée de Chamonix-Mont-Blanc, dans les deux sens.</p>
                    <p>À la différence d’une navette partagée, le véhicule et le chauffeur sont dédiés à votre trajet&nbsp;: pas d’arrêt imposé ni d’horaire collectif. Vous précisez les passagers, les bagages et les équipements de montagne&nbsp;; la disponibilité et le tarif sont confirmés après étude de votre demande.</p>
                    <p>Pour l’organisation pratique du trajet, consultez la page <a href="/transfert-geneve-chamonix/">transfert Genève Chamonix</a>. Le <a href="/service-de-chauffeur-prive/">service de chauffeur privé</a> présente le fonctionnement général de nos prestations.</p>
                    <ul class="cpg-points" aria-label="Points clés du service">
                        <li><span class="cpg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Véhicule et chauffeur dédiés</li>
                        <li><span class="cpg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Prise en charge à l’adresse indiquée</li>
                        <li><span class="cpg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Passagers et bagages précisés à la demande</li>
                    </ul>
                </div>
                <figure class="cpg-intro-media">
                    <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>" alt="Route alpine entre la Haute-Savoie et la vallée de Chamonix" width="1448" height="1086" loading="lazy" decoding="async">
                    <figcaption>La route transfrontalière, entre le lac Léman et la vallée de Chamonix.</figcaption>
                </figure>
            </div>
        </section>

        <!-- 4 · Pickup locations -->
        <section class="cpg-section cpg-pickup" aria-labelledby="cpg-pickup-title">
            <div class="container">
                <div class="cpg-section-head">
                    <span class="section-kicker">PRISES EN CHARGE</span>
                    <h2 id="cpg-pickup-title">Votre prise en charge <em>à Genève</em></h2>
                    <p>Le point de départ est confirmé à la réservation. Voici les trois situations les plus fréquentes pour un trajet entre Genève et la vallée de Chamonix.</p>
                </div>

                <div class="cpg-pickup-grid">
                    <article class="cpg-pickup-card cpg-pickup-card--feature">
                        <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Chauffeur accueillant un voyageur à l’aéroport de Genève" width="1448" height="1086" loading="lazy" decoding="async">
                        <div class="cpg-pickup-body">
                            <p class="cpg-pickup-label">01 · Aéroport</p>
                            <h3>À l’aéroport de Genève</h3>
                            <p>Communiquez votre numéro de vol, l’heure d’arrivée et le terminal. Le chauffeur vous accueille à l’arrivée et vous conduit directement à votre adresse dans la vallée.</p>
                            <a class="cpg-pickup-link" href="/transferts-aeroport/">Préparer un transfert aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="cpg-pickup-card">
                        <img src="<?= e(asset('images/alpes-destination-geneve-centre.webp')) ?>" alt="Véhicule privé au bord du lac Léman, à Genève" width="1448" height="1086" loading="lazy" decoding="async">
                        <div class="cpg-pickup-body">
                            <p class="cpg-pickup-label">02 · Centre-ville</p>
                            <h3>Depuis le centre-ville de Genève</h3>
                            <p>Depuis un hôtel, un bureau ou une résidence, indiquez l’adresse exacte et l’heure de rendez-vous. Le départ est organisé selon votre programme à Genève.</p>
                            <a class="cpg-pickup-link" href="/taxi-geneve-chamonix/">Voir le taxi Genève Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="cpg-pickup-card cpg-pickup-card--return">
                        <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc, point de départ vers Genève" width="1448" height="1086" loading="lazy" decoding="async">
                        <div class="cpg-pickup-body">
                            <p class="cpg-pickup-label">03 · Retour</p>
                            <h3>Départ depuis Chamonix vers Genève</h3>
                            <p>Un chauffeur privé Chamonix Genève se prépare de la même manière&nbsp;: indiquez votre adresse dans la vallée, votre destination à Genève et l’heure de départ souhaitée. Pour un vol, précisez les informations utiles.</p>
                            <a class="cpg-pickup-link" href="/chauffeur-prive-chamonix/">Organiser un chauffeur privé à Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 5 · Arrival in the valley -->
        <section class="cpg-arrival" aria-labelledby="cpg-arrival-title">
            <div class="container cpg-arrival-grid">
                <figure class="cpg-arrival-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc et massif alpin" width="1448" height="1086" loading="lazy" decoding="async">
                </figure>
                <div class="cpg-arrival-copy">
                    <span class="section-kicker">DESTINATION</span>
                    <h2 id="cpg-arrival-title">À l’arrivée dans la vallée <em>de Chamonix</em></h2>
                    <p>Le trajet se termine à l’adresse que vous avez indiquée, sans changement de véhicule. Précisez le village, la rue et le type d’hébergement pour préparer la dépose.</p>
                    <h3>Chamonix-Mont-Blanc et les villages</h3>
                    <p>Selon votre destination, le chauffeur rejoint Chamonix centre ou les communes de la vallée. Un hôtel, un chalet ou une résidence peuvent servir de point de dépose.</p>
                    <ul class="cpg-villages" aria-label="Villages desservis dans la vallée">
                        <li><span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Chamonix-Mont-Blanc</li>
                        <li><span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Les Houches</li>
                        <li><span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Servoz</li>
                        <li><span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Argentière</li>
                    </ul>
                    <h3>Bagages et équipements de montagne</h3>
                    <p>Signalez les valises, les skis, les poussettes ou les équipements volumineux dès la demande. Le véhicule est choisi en fonction du nombre de passagers et de l’espace nécessaire.</p>
                    <a class="cpg-inline-link" href="/destinations/">Voir les destinations desservies <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <!-- 6 · Preparing the booking -->
        <section class="cpg-section cpg-prep" id="reservation" aria-labelledby="cpg-prep-title">
            <div class="container cpg-prep-grid">
                <div class="cpg-prep-intro">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="cpg-prep-title">Préparer votre demande <em>de chauffeur privé</em></h2>
                    <p>Pour préparer votre trajet, quatre informations suffisent. Plus la demande est précise, plus l’organisation du trajet est claire.</p>
                    <div class="cpg-prep-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER MON TRAJET
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline cpg-btn-dark-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                </div>

                <ol class="cpg-steps">
                    <li class="cpg-step">
                        <span class="cpg-step-num" aria-hidden="true">01</span>
                        <div>
                            <h3>Adresse de prise en charge</h3>
                            <p>Aéroport de Genève, hôtel, bureau ou adresse privée&nbsp;: indiquez le lieu exact et, à l’aéroport, le terminal.</p>
                        </div>
                    </li>
                    <li class="cpg-step">
                        <span class="cpg-step-num" aria-hidden="true">02</span>
                        <div>
                            <h3>Date, horaire et informations de vol</h3>
                            <p>Précisez la date, l’heure souhaitée et, pour un avion, le numéro et l’horaire du vol.</p>
                        </div>
                    </li>
                    <li class="cpg-step">
                        <span class="cpg-step-num" aria-hidden="true">03</span>
                        <div>
                            <h3>Passagers et bagages</h3>
                            <p>Nombre de voyageurs, valises, skis, poussettes et besoins particuliers sont indiqués dans la demande.</p>
                        </div>
                    </li>
                    <li class="cpg-step">
                        <span class="cpg-step-num" aria-hidden="true">04</span>
                        <div>
                            <h3>Envoi et confirmation</h3>
                            <p>Envoyez la demande en ligne, par téléphone ou WhatsApp. La disponibilité et le tarif sont confirmés après étude.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- 7 · Fleet comparison -->
        <section class="cpg-section cpg-fleet" aria-labelledby="cpg-fleet-title">
            <div class="container">
                <div class="cpg-section-head">
                    <span class="section-kicker">VÉHICULES</span>
                    <h2 id="cpg-fleet-title">Les véhicules disponibles <em>pour votre trajet</em></h2>
                    <p>Trois véhicules composent notre flotte. Les capacités ci-dessous permettent de comparer les options&nbsp;; précisez ensuite vos bagages et équipements dans la demande.</p>
                </div>

                <div class="cpg-fleet-list">
                    <article class="cpg-vehicle">
                        <div class="cpg-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-mercedes-s-class.webp')) ?>" alt="Mercedes Classe S noire pour un chauffeur privé entre Genève et Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="cpg-vehicle-body">
                            <h3>Mercedes Classe S</h3>
                            <p>Berline premium pour un trajet confortable à deux ou trois passagers, avec deux bagages. Adaptée aux déplacements où le confort et la discrétion comptent.</p>
                        </div>
                        <ul class="cpg-vehicle-specs" aria-label="Capacités Mercedes Classe S">
                            <li><span>Passagers</span><strong>3</strong></li>
                            <li><span>Bagages</span><strong>2</strong></li>
                        </ul>
                        <a class="btn btn-gold cpg-vehicle-cta" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule</a>
                    </article>

                    <article class="cpg-vehicle">
                        <div class="cpg-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-renault-trafic.webp')) ?>" alt="Renault Trafic Van noir pour les trajets de groupe entre Genève et Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="cpg-vehicle-body">
                            <h3>Renault Trafic Van</h3>
                            <p>Volume généreux pour les groupes et les séjours au ski, jusqu’à huit passagers et huit bagages. Mentionnez skis, poussettes ou bagages volumineux.</p>
                        </div>
                        <ul class="cpg-vehicle-specs" aria-label="Capacités Renault Trafic Van">
                            <li><span>Passagers</span><strong>8</strong></li>
                            <li><span>Bagages</span><strong>8</strong></li>
                        </ul>
                        <a class="btn btn-gold cpg-vehicle-cta" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule</a>
                    </article>

                    <article class="cpg-vehicle">
                        <div class="cpg-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-mercedes-v-class.webp')) ?>" alt="Mercedes Classe V noire pour les familles et les groupes vers Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="cpg-vehicle-body">
                            <h3>Mercedes Classe V</h3>
                            <p>Van spacieux pour les familles et les groupes, jusqu’à sept passagers et six bagages. Indiquez les sièges enfants ou les équipements particuliers.</p>
                        </div>
                        <ul class="cpg-vehicle-specs" aria-label="Capacités Mercedes Classe V">
                            <li><span>Passagers</span><strong>7</strong></li>
                            <li><span>Bagages</span><strong>6</strong></li>
                        </ul>
                        <a class="btn btn-gold cpg-vehicle-cta" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule</a>
                    </article>
                </div>
                <p class="cpg-fleet-note">Visuels illustratifs des modèles de véhicules.</p>
            </div>
        </section>

        <!-- 8 · Use cases -->
        <section class="cpg-section cpg-uses" aria-labelledby="cpg-uses-title">
            <div class="container">
                <div class="cpg-section-head">
                    <span class="section-kicker">USAGES</span>
                    <h2 id="cpg-uses-title">Un chauffeur privé pour <em>chaque type de séjour</em></h2>
                    <p>La même liaison peut répondre à des besoins différents. Choisissez l’organisation qui correspond à votre programme.</p>
                </div>

                <div class="cpg-uses-grid">
                    <article class="cpg-use">
                        <div class="cpg-use-top">
                            <span class="cpg-use-num" aria-hidden="true">01</span>
                            <span class="cpg-use-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 12h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        </div>
                        <h3>Voyages d’affaires</h3>
                        <p>Déplacements professionnels, rendez-vous ou correspondances&nbsp;: le trajet est préparé selon votre emploi du temps.</p>
                        <a class="cpg-use-link" href="/voyages-daffaires/">Découvrir <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="cpg-use">
                        <div class="cpg-use-top">
                            <span class="cpg-use-num" aria-hidden="true">02</span>
                            <span class="cpg-use-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        </div>
                        <h3>Service touristique</h3>
                        <p>Excursions et découvertes dans la vallée ou vers les destinations alpines, sans vous soucier du stationnement.</p>
                        <a class="cpg-use-link" href="/service-touristique/">Découvrir <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="cpg-use">
                        <div class="cpg-use-top">
                            <span class="cpg-use-num" aria-hidden="true">03</span>
                            <span class="cpg-use-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="17" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 17h6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        </div>
                        <h3>Événements et occasions spéciales</h3>
                        <p>Séminaires, événements sportifs ou soirées privées&nbsp;: le transport est coordonné selon l’horaire prévu.</p>
                        <a class="cpg-use-link" href="/evenements-occasions-speciales/">Découvrir <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="cpg-use">
                        <div class="cpg-use-top">
                            <span class="cpg-use-num" aria-hidden="true">04</span>
                            <span class="cpg-use-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s7-3.5 7-9V5l-7-2-7 2v7c0 5.5 7 9 7 9Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 11 2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </div>
                        <h3>Mariages et cérémonies</h3>
                        <p>Un véhicule élégant et un chauffeur attentif pour accompagner les invités et les mariés tout au long de la journée.</p>
                        <a class="cpg-use-link" href="/voyages-pour-mariages-et-evenements/">Découvrir <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>
                </div>
            </div>
        </section>

        <!-- 9 · FAQ -->
        <section class="cpg-section cpg-faq" aria-labelledby="cpg-faq-title">
            <div class="container cpg-faq-grid">
                <div class="cpg-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="cpg-faq-title">Questions fréquentes sur le <em>chauffeur privé Genève Chamonix</em></h2>
                    <p>Huit réponses utiles pour préparer votre trajet entre Genève et la vallée de Chamonix.</p>
                    <div class="cpg-faq-contact">
                        <p>Une autre question&nbsp;?</p>
                        <a href="<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a>
                        <a href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">Écrire sur WhatsApp</a>
                    </div>
                </div>

                <div class="cpg-faq-list">
                    <details class="cpg-faq-item">
                        <summary>Comment réserver un chauffeur privé Genève Chamonix&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Envoyez votre demande en ligne, appelez-nous ou écrivez sur WhatsApp. Indiquez l’adresse de prise en charge, la destination, la date, l’heure, le nombre de passagers et les bagages. La disponibilité et le tarif sont confirmés après étude.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Où le chauffeur vous retrouve-t-il à l’aéroport de Genève&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Le point de rendez-vous est précisé à la réservation. Communiquez votre numéro de vol et le terminal afin de préparer l’accueil à l’arrivée.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Le trajet est-il possible depuis Chamonix vers Genève&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Oui, le service fonctionne dans les deux sens. Indiquez votre adresse dans la vallée, votre destination à Genève et l’heure de départ souhaitée.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Le tarif est-il communiqué à l’avance&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Le tarif est communiqué et confirmé lors de la réservation, selon le véhicule, le nombre de passagers et les bagages. Aucun montant n’est affiché sur cette page.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Que se passe-t-il si votre vol est retardé&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Communiquez votre numéro de vol&nbsp;: l’heure de prise en charge est ajustée selon les informations disponibles et les conditions confirmées à la réservation.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Quels véhicules sont disponibles et combien de passagers peuvent voyager&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Mercedes Classe S&nbsp;: 3 passagers et 2 bagages. Renault Trafic Van&nbsp;: 8 passagers et 8 bagages. Mercedes Classe V&nbsp;: 7 passagers et 6 bagages.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>Peut-on prévoir un siège enfant ou des équipements de ski&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Oui, précisez ces besoins dans votre demande. Les skis, poussettes et bagages volumineux sont signalés pour choisir le véhicule adapté.</p>
                    </details>
                    <details class="cpg-faq-item">
                        <summary>La durée du trajet est-elle fixe&nbsp;?<span class="cpg-faq-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span></summary>
                        <p>Non. La durée dépend de la circulation, de la météo et de l’état des routes. Elle est communiquée à titre indicatif et aucun temps de parcours fixe n’est garanti.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- 10 · Related routes and destinations -->
        <section class="cpg-section cpg-related" aria-labelledby="cpg-related-title">
            <div class="container">
                <div class="cpg-related-head">
                    <span class="section-kicker">POUR ALLER PLUS LOIN</span>
                    <h2 id="cpg-related-title">Routes et destinations <em>associées</em></h2>
                </div>
                <div class="cpg-related-grid">
                    <div class="cpg-related-col">
                        <h3>Autres trajets</h3>
                        <ul>
                            <li><a href="/transfert-lyon-chamonix/">Transfert Lyon Chamonix</a></li>
                            <li><a href="/transfert-chambery-chamonix/">Transfert Chambéry Chamonix</a></li>
                            <li><a href="/transfert-milan-chamonix/">Transfert Milan Chamonix</a></li>
                            <li><a href="/transfert-zurich-chamonix/">Transfert Zurich Chamonix</a></li>
                            <li><a href="/transfert-turin-chamonix/">Transfert Turin Chamonix</a></li>
                        </ul>
                    </div>
                    <div class="cpg-related-col">
                        <h3>Destinations</h3>
                        <ul>
                            <li><a href="/destinations/">Toutes les destinations</a></li>
                            <li><a href="/turin-aoste-italie/">Turin et Vallée d’Aoste</a></li>
                            <li><a href="/options-itineraires-turin-aoste-annecy-geneve/">Options d’itinéraires</a></li>
                        </ul>
                    </div>
                    <div class="cpg-related-col">
                        <h3>Alpes Transport</h3>
                        <ul>
                            <li><a href="/nos-services/">Tous nos services</a></li>
                            <li><a href="/a-propos-de-nous/">À propos d’Alpes Transport</a></li>
                            <li><a href="/contacter-nous/">Nous contacter</a></li>
                            <li><a href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver en ligne</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 11 · Final booking CTA -->
        <section class="cpg-final" aria-labelledby="cpg-final-title">
            <div class="cpg-final-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="cpg-final-overlay" aria-hidden="true"></div>
            <div class="container cpg-final-content">
                <span class="section-kicker">PRÉPARER VOTRE TRAJET</span>
                <h2 id="cpg-final-title">Réservez votre <em>chauffeur privé Genève Chamonix</em></h2>
                <p>Communiquez votre point de prise en charge, votre destination, votre horaire, le nombre de passagers et les bagages. L’équipe étudie votre demande et vous confirme la disponibilité ainsi que le tarif.</p>
                <div class="cpg-final-actions">
                    <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
