<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Taxi privé Chamonix | Chauffeur local sur réservation | Alpes Transport';
$pageDescription = 'Taxi privé Chamonix : organisez vos trajets locaux, vos transferts aéroport et vos déplacements dans les Alpes avec Alpes Transport, sur réservation.';
$canonical = 'https://alpestransport.fr/taxi-prive-chamonix/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-hero-valley.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-valley.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Taxi privé Chamonix', 'item' => $canonical],
        ],
    ],
    [
        '@type' => 'Service',
        '@id' => $canonical . '#service',
        'name' => 'Taxi privé Chamonix',
        'serviceType' => 'Taxi privé et transport local sur réservation',
        'description' => 'Service de taxi privé à Chamonix-Mont-Blanc pour les trajets locaux, les transferts aéroport et les déplacements vers les destinations alpines desservies.',
        'provider' => ['@id' => 'https://alpestransport.fr/#business'],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Chamonix-Mont-Blanc'],
            ['@type' => 'City', 'name' => 'Argentière'],
            ['@type' => 'City', 'name' => 'Les Houches'],
            ['@type' => 'City', 'name' => 'Megève'],
            ['@type' => 'City', 'name' => 'Annecy'],
            ['@type' => 'City', 'name' => 'Courmayeur'],
        ],
        'url' => $canonical,
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/taxi-prive-chamonix.css')) ?>">
</head>
<body class="page-taxi-prive-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- 1 · Hero -->
        <section class="tpc-hero" aria-labelledby="tpc-hero-title">
            <div class="tpc-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-hero-valley.webp')) ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
            </div>
            <div class="tpc-hero-shade" aria-hidden="true"></div>
            <div class="container tpc-hero-inner">
                <div class="tpc-hero-copy">
                    <nav class="tpc-breadcrumb" aria-label="Fil d’Ariane">
                        <ol>
                            <li><a href="/">Accueil</a></li>
                            <li aria-current="page"><span class="tpc-breadcrumb-sep" aria-hidden="true">→</span> Taxi privé Chamonix</li>
                        </ol>
                    </nav>
                    <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>TAXI PRIVÉ · CHAMONIX-MONT-BLANC</p>
                    <h1 class="tpc-hero-title" id="tpc-hero-title">Taxi privé Chamonix, <em>votre chauffeur dans la vallée</em></h1>
                    <p class="tpc-hero-lead">Le taxi privé Chamonix d’Alpes Transport se réserve à l’avance pour vos trajets locaux, vos transferts aéroport et vos déplacements vers les Alpes. Indiquez votre point de prise en charge, votre destination, l’horaire, les passagers et les bagages&nbsp;: votre demande est étudiée avant confirmation.</p>
                    <div class="hero-actions tpc-hero-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER EN LIGNE
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                    <ul class="tpc-hero-facts" aria-label="Repères du service">
                        <li>Sur réservation</li>
                        <li>France · Suisse · Italie</li>
                        <li>3 à 8 passagers</li>
                    </ul>
                </div>

                <aside class="tpc-hero-card" aria-label="En bref">
                    <p class="tpc-hero-card-kicker">EN BREF</p>
                    <p class="tpc-hero-card-title">Votre demande en quelques repères</p>
                    <ul class="tpc-hero-card-list">
                        <li>
                            <span class="tpc-hero-card-label">Prise en charge</span>
                            <span class="tpc-hero-card-value">Hôtel, chalet, gare ou aéroport</span>
                        </li>
                        <li>
                            <span class="tpc-hero-card-label">Trajet</span>
                            <span class="tpc-hero-card-value">Vallée de Chamonix et destinations alpines</span>
                        </li>
                        <li>
                            <span class="tpc-hero-card-label">Réservation</span>
                            <span class="tpc-hero-card-value">En ligne, par téléphone ou WhatsApp</span>
                        </li>
                    </ul>
                    <a class="tpc-hero-card-link" href="#tpc-booking">
                        Préparer ma demande
                        <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                </aside>
            </div>
            <div class="container">
                <ul class="tpc-hero-strip" aria-label="Types de trajets">
                    <li>Trajets locaux</li>
                    <li>Transferts aéroport</li>
                    <li>Aller simple ou retour</li>
                    <li>Bagages et équipements de ski</li>
                </ul>
            </div>
        </section>

        <!-- 2 · Introduction -->
        <section class="tpc-section tpc-intro" aria-labelledby="tpc-intro-title">
            <div class="container tpc-intro-grid">
                <div class="tpc-intro-copy">
                    <span class="section-kicker">SERVICE LOCAL</span>
                    <h2 id="tpc-intro-title">Un taxi privé Chamonix pour vos déplacements <em>sur réservation</em></h2>
                    <span class="tpc-rule" aria-hidden="true"></span>
                    <p>Un taxi privé Chamonix se prépare à partir d’une adresse de prise en charge, d’une destination et d’un horaire communiqués à l’avance. Le service concerne les trajets dans la vallée de Chamonix-Mont-Blanc, les liaisons vers les aéroports et les déplacements vers les destinations alpines desservies.</p>
                    <p>Vous précisez le nombre de passagers, les bagages et les équipements de montagne à prévoir. Ces informations permettent de préparer le véhicule et le trajet. La disponibilité et le tarif sont confirmés après étude de votre demande.</p>
                    <p>Vous cherchez plutôt un accompagnement sur plusieurs arrêts ou une mise à disposition&nbsp;? La page <a href="/chauffeur-prive-chamonix/">chauffeur privé à Chamonix</a> présente ce service local, tandis que le <a href="/service-de-chauffeur-prive/">service de chauffeur privé</a> en détaille le fonctionnement.</p>
                    <ul class="tpc-points" aria-label="Points clés du service">
                        <li><span class="tpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Trajet privé, sans horaire collectif</li>
                        <li><span class="tpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Départ, arrivée et étapes indiqués</li>
                        <li><span class="tpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4 10-10" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Passagers et bagages précisés à la demande</li>
                    </ul>
                </div>
                <figure class="tpc-intro-media">
                    <img src="<?= e(asset('images/alpes-private-chauffeur.webp')) ?>" alt="Chauffeur Alpes Transport devant un véhicule privé à Chamonix-Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                    <figcaption>Un service de taxi privé organisé depuis Chamonix-Mont-Blanc.</figcaption>
                </figure>
            </div>
        </section>

        <!-- 3 · Private taxi services -->
        <section class="tpc-section tpc-services" aria-labelledby="tpc-services-title">
            <div class="container">
                <div class="tpc-section-head tpc-section-head-wide">
                    <div>
                        <span class="section-kicker">PRESTATIONS</span>
                        <h2 id="tpc-services-title">Les trajets que nous organisons depuis <em>Chamonix</em></h2>
                    </div>
                    <p>Un taxi privé Chamonix peut répondre à des besoins différents&nbsp;: un trajet dans la vallée, une arrivée à l’aéroport, un rendez-vous ou une sortie. Choisissez l’usage qui correspond à votre programme.</p>
                </div>

                <div class="tpc-service-grid">
                    <article class="tpc-service">
                        <span class="tpc-service-num" aria-hidden="true">01</span>
                        <span class="tpc-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Trajets locaux dans la vallée</h3>
                        <p>Entre Chamonix-Mont-Blanc, Argentière et Les Houches, indiquez votre adresse de départ, votre destination et l’heure souhaitée.</p>
                        <a class="service-link" href="#tpc-local">Voir les secteurs desservis <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="tpc-service">
                        <span class="tpc-service-num" aria-hidden="true">02</span>
                        <span class="tpc-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2.5 19h19M4 19l1.6-5.6A2 2 0 0 1 7.5 12h9a2 2 0 0 1 1.9 1.4L20 19M7 12l1.5-4.5A2 2 0 0 1 10.4 6h3.2a2 2 0 0 1 1.9 1.5L17 12" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="7.5" cy="16" r="1" fill="currentColor"/><circle cx="16.5" cy="16" r="1" fill="currentColor"/></svg></span>
                        <h3>Transferts aéroport</h3>
                        <p>Genève, Lyon, Chambéry, Milan ou Zurich&nbsp;: précisez l’aéroport, l’horaire et le numéro de vol pour préparer la prise en charge.</p>
                        <a class="service-link" href="/transferts-aeroport/">Découvrir les transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="tpc-service">
                        <span class="tpc-service-num" aria-hidden="true">03</span>
                        <span class="tpc-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Rendez-vous et soirées</h3>
                        <p>Pour un rendez-vous, un dîner ou une sortie, communiquez les adresses et l’heure de retour. Le trajet reste privé et préparé sur demande.</p>
                        <a class="service-link" href="/service-de-chauffeur-prive/">Voir le service de chauffeur <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>

                    <article class="tpc-service">
                        <span class="tpc-service-num" aria-hidden="true">04</span>
                        <span class="tpc-service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 19l5-9 4 6 2-3 7 6H3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 4v3M10.5 5.5h3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Voyages et séjours</h3>
                        <p>Excursions, déplacements professionnels ou occasions particulières&nbsp;: le trajet est organisé selon votre programme et vos étapes.</p>
                        <a class="service-link" href="/service-touristique/">Découvrir le service touristique <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    </article>
                </div>
            </div>
        </section>

        <!-- 4 · Local journeys -->
        <section class="tpc-section tpc-local" id="tpc-local" aria-labelledby="tpc-local-title">
            <div class="container tpc-local-grid">
                <figure class="tpc-local-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc et massif alpin" width="1448" height="1086" loading="lazy" decoding="async">
                    <figcaption>La vallée de Chamonix-Mont-Blanc, point de départ de vos trajets.</figcaption>
                </figure>
                <div class="tpc-local-copy">
                    <span class="section-kicker">VALLÉE DE CHAMONIX</span>
                    <h2 id="tpc-local-title">Un taxi local Chamonix pour <em>chaque étape de votre séjour</em></h2>
                    <p>Le taxi local Chamonix dessert les adresses de la vallée&nbsp;: hôtels, chalets, gares, remontées mécaniques et points de rendez-vous. Indiquez le lieu exact et l’horaire, surtout en cas de correspondance avec un train, un vol ou une activité.</p>
                    <p>Au départ de Chamonix-Mont-Blanc, les demandes peuvent aussi concerner Argentière, Les Houches, Megève, Annecy ou Courmayeur. Pour les trajets plus lointains, précisez la destination et les arrêts éventuels.</p>
                    <ul class="tpc-area-list" aria-label="Secteurs desservis">
                        <li><span class="tpc-area-name">Chamonix-Mont-Blanc</span><span class="tpc-area-tag">Vallée</span></li>
                        <li><span class="tpc-area-name">Argentière</span><span class="tpc-area-tag">Vallée</span></li>
                        <li><span class="tpc-area-name">Les Houches</span><span class="tpc-area-tag">Vallée</span></li>
                        <li><span class="tpc-area-name">Megève</span><span class="tpc-area-tag">Alpes</span></li>
                        <li><span class="tpc-area-name">Annecy</span><span class="tpc-area-tag">Alpes</span></li>
                        <li><span class="tpc-area-name">Courmayeur</span><span class="tpc-area-tag">Italie</span></li>
                    </ul>
                    <a class="tpc-inline-link" href="/destinations/">Voir toutes les destinations desservies <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <!-- 5 · Airport transfers -->
        <section class="tpc-section tpc-airports" aria-labelledby="tpc-airports-title">
            <div class="container">
                <div class="tpc-section-head tpc-section-head-wide">
                    <div>
                        <span class="section-kicker">AÉROPORTS &amp; CONNEXIONS</span>
                        <h2 id="tpc-airports-title">Vos transferts aéroport depuis <em>Chamonix</em></h2>
                    </div>
                    <p>Pour un départ ou une arrivée en avion, indiquez l’aéroport, l’adresse de prise en charge dans la vallée, la date, l’heure et le numéro de vol. Les pages dédiées décrivent chaque liaison.</p>
                </div>

                <div class="tpc-airport-grid">
                    <a class="tpc-airport" href="/transfert-geneve-chamonix/">
                        <span class="tpc-airport-code">GVA</span>
                        <span class="tpc-airport-city">Genève</span>
                        <span class="tpc-airport-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                    <a class="tpc-airport" href="/transfert-lyon-chamonix/">
                        <span class="tpc-airport-code">LYS</span>
                        <span class="tpc-airport-city">Lyon</span>
                        <span class="tpc-airport-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                    <a class="tpc-airport" href="/transfert-chambery-chamonix/">
                        <span class="tpc-airport-code">CMF</span>
                        <span class="tpc-airport-city">Chambéry</span>
                        <span class="tpc-airport-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                    <a class="tpc-airport" href="/transfert-milan-chamonix/">
                        <span class="tpc-airport-code">MXP</span>
                        <span class="tpc-airport-city">Milan</span>
                        <span class="tpc-airport-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                    <a class="tpc-airport" href="/transfert-zurich-chamonix/">
                        <span class="tpc-airport-code">ZRH</span>
                        <span class="tpc-airport-city">Zurich</span>
                        <span class="tpc-airport-arrow" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                    </a>
                </div>

                <div class="tpc-airports-note">
                    <p>Vous cherchez un taxi spécifiquement entre Genève et Chamonix&nbsp;? Consultez la page <a href="/taxi-geneve-chamonix/">taxi Genève Chamonix</a>, distincte du <a href="/transfert-geneve-chamonix/">transfert privé Genève – Chamonix</a>. Pour les autres terminaux, la page <a href="/transfert-aeroport-chamonix/">transfert aéroport Chamonix</a> présente la prise en charge à l’arrivée.</p>
                </div>
            </div>
        </section>

        <!-- 6 · Vehicles -->
        <section class="tpc-section tpc-fleet" aria-labelledby="tpc-fleet-title">
            <div class="container">
                <div class="tpc-section-head tpc-section-head-wide">
                    <div>
                        <span class="section-kicker">VÉHICULES</span>
                        <h2 id="tpc-fleet-title">Quel véhicule pour votre <em>taxi privé</em>&nbsp;?</h2>
                    </div>
                    <p>Trois véhicules composent notre flotte. Les capacités indiquées ci-dessous permettent de comparer les options&nbsp;; précisez ensuite vos bagages et équipements dans la demande.</p>
                </div>

                <div class="tpc-fleet-grid">
                    <article class="tpc-vehicle">
                        <div class="tpc-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-mercedes-s-class.webp')) ?>" alt="Mercedes Classe S noire pour un taxi privé à Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="tpc-vehicle-body">
                            <h3>Mercedes Classe S</h3>
                            <p>Berline premium pour un trajet confortable à deux ou trois passagers, avec deux bagages. Adaptée aux déplacements où le confort et la discrétion comptent.</p>
                            <dl class="tpc-vehicle-specs">
                                <div><dt>Passagers</dt><dd>3</dd></div>
                                <div><dt>Bagages</dt><dd>2</dd></div>
                            </dl>
                            <a class="tpc-vehicle-link" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="tpc-vehicle">
                        <div class="tpc-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-mercedes-v-class.webp')) ?>" alt="Mercedes Classe V noire pour les trajets privés dans les Alpes" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="tpc-vehicle-body">
                            <h3>Mercedes Classe V</h3>
                            <p>Van spacieux pour les familles et les groupes, jusqu’à sept passagers et six bagages. Indiquez les sièges enfants ou les équipements particuliers dans votre demande.</p>
                            <dl class="tpc-vehicle-specs">
                                <div><dt>Passagers</dt><dd>7</dd></div>
                                <div><dt>Bagages</dt><dd>6</dd></div>
                            </dl>
                            <a class="tpc-vehicle-link" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="tpc-vehicle">
                        <div class="tpc-vehicle-media">
                            <img src="<?= e(asset('images/alpes-fleet-renault-trafic.webp')) ?>" alt="Renault Trafic Van noir pour les transferts de groupe à Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                        </div>
                        <div class="tpc-vehicle-body">
                            <h3>Renault Trafic Van</h3>
                            <p>Volume généreux pour les groupes et les séjours au ski, jusqu’à huit passagers et huit bagages. Mentionnez skis, poussettes ou bagages volumineux.</p>
                            <dl class="tpc-vehicle-specs">
                                <div><dt>Passagers</dt><dd>8</dd></div>
                                <div><dt>Bagages</dt><dd>8</dd></div>
                            </dl>
                            <a class="tpc-vehicle-link" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver ce véhicule <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>
                </div>
                <p class="tpc-fleet-note">Visuels illustratifs des modèles de véhicules.</p>
            </div>
        </section>

        <!-- 7 · Booking -->
        <section class="tpc-section tpc-booking" id="tpc-booking" aria-labelledby="tpc-booking-title">
            <div class="container tpc-booking-grid">
                <div class="tpc-booking-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="tpc-booking-title">Comment préparer votre <em>demande de trajet</em></h2>
                    <p>La réservation taxi Chamonix se fait en ligne, par téléphone ou par WhatsApp. Plus les informations sont précises, plus la demande peut être étudiée clairement.</p>
                    <p>Un trajet privé ne suit pas d’horaire collectif&nbsp;: le départ, l’arrivée, les étapes et l’heure sont définis avec vous avant la confirmation.</p>
                    <div class="tpc-booking-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER EN LIGNE
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                </div>
                <ol class="tpc-step-list">
                    <li>
                        <span class="tpc-step-num" aria-hidden="true">01</span>
                        <div>
                            <h3>Décrire le trajet</h3>
                            <p>Indiquez s’il s’agit d’un trajet local, d’un transfert aéroport ou d’un déplacement vers une destination alpine.</p>
                        </div>
                    </li>
                    <li>
                        <span class="tpc-step-num" aria-hidden="true">02</span>
                        <div>
                            <h3>Préciser le départ, l’arrivée et l’horaire</h3>
                            <p>Communiquez l’adresse de prise en charge, la destination, la date et l’heure souhaitée. Pour un vol, ajoutez le numéro et l’horaire.</p>
                        </div>
                    </li>
                    <li>
                        <span class="tpc-step-num" aria-hidden="true">03</span>
                        <div>
                            <h3>Indiquer les passagers et les bagages</h3>
                            <p>Précisez le nombre de voyageurs, les valises, les skis ou les équipements volumineux afin de préparer le véhicule adapté.</p>
                        </div>
                    </li>
                    <li>
                        <span class="tpc-step-num" aria-hidden="true">04</span>
                        <div>
                            <h3>Envoyer la demande</h3>
                            <p>Utilisez la réservation en ligne, le téléphone ou WhatsApp. La disponibilité et le tarif sont confirmés après étude de votre demande.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <!-- 8 · Why Alpes Transport -->
        <section class="tpc-section tpc-why" aria-labelledby="tpc-why-title">
            <div class="container">
                <div class="tpc-why-head">
                    <span class="section-kicker">ALPES TRANSPORT</span>
                    <h2 id="tpc-why-title">Pourquoi choisir notre service pour vos <em>trajets à Chamonix</em>&nbsp;?</h2>
                    <p>Notre service s’inscrit dans une organisation simple&nbsp;: une demande claire, un véhicule adapté et un trajet préparé depuis la vallée.</p>
                </div>
                <div class="tpc-why-grid">
                    <article class="tpc-reason">
                        <span class="tpc-reason-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="5" width="16" height="15" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 3v4M16 3v4M4 9h16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="m9 14 2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Une réservation organisée à l’avance</h3>
                        <p>Chaque demande est étudiée à partir du départ, de la destination, de l’horaire, des passagers et des bagages.</p>
                    </article>
                    <article class="tpc-reason">
                        <span class="tpc-reason-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 7h11v8H3zM14 10h4l3 3v2h-7z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="7" cy="17" r="1.8" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17" cy="17" r="1.8" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Une flotte adaptée à votre groupe</h3>
                        <p>Berline, van ou véhicule spacieux&nbsp;: les capacités sont comparées avant l’envoi de la demande, selon le nombre de passagers et les bagages.</p>
                    </article>
                    <article class="tpc-reason">
                        <span class="tpc-reason-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 9h17M3.5 15h17M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" fill="none" stroke="currentColor" stroke-width="1.5"/></svg></span>
                        <h3>Des trajets en France, en Suisse et en Italie</h3>
                        <p>Les destinations desservies comprennent Genève, Lyon, Chambéry, Milan, Zurich, Megève, Annecy et Courmayeur, selon l’itinéraire indiqué.</p>
                    </article>
                    <article class="tpc-reason">
                        <span class="tpc-reason-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Un interlocuteur local à Chamonix-Mont-Blanc</h3>
                        <p>L’équipe Alpes Transport organise les trajets depuis la vallée et vous répond par téléphone, e-mail ou WhatsApp.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- 9 · FAQ -->
        <section class="tpc-section tpc-faq" aria-labelledby="tpc-faq-title">
            <div class="container tpc-faq-grid">
                <div class="tpc-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="tpc-faq-title">Questions fréquentes sur le <em>taxi privé Chamonix</em></h2>
                    <p>Cinq réponses utiles pour préparer votre demande et comprendre le fonctionnement du service.</p>
                </div>
                <div class="tpc-faq-list">
                    <details class="tpc-faq-item">
                        <summary>Comment réserver un taxi privé Chamonix&nbsp;?</summary>
                        <p>Envoyez votre demande en ligne, appelez-nous ou écrivez sur WhatsApp. Indiquez l’adresse de prise en charge, la destination, la date, l’heure, le nombre de passagers et les bagages. La disponibilité et le tarif sont confirmés après étude.</p>
                    </details>
                    <details class="tpc-faq-item">
                        <summary>Quels trajets locaux peut-on demander dans la vallée&nbsp;?</summary>
                        <p>Vous pouvez demander un trajet entre un hôtel, un chalet, une gare, une remontée mécanique ou un point de rendez-vous et une adresse de la vallée. Précisez le départ, l’arrivée et les arrêts éventuels.</p>
                    </details>
                    <details class="tpc-faq-item">
                        <summary>Peut-on organiser un transfert vers un aéroport&nbsp;?</summary>
                        <p>Oui. Indiquez l’aéroport, l’adresse de prise en charge, la date et l’heure, ainsi que le numéro de vol lorsque vous en avez un. Les pages dédiées à Genève, Lyon, Chambéry, Milan et Zurich détaillent ces liaisons.</p>
                    </details>
                    <details class="tpc-faq-item">
                        <summary>Combien de passagers et de bagages peuvent être transportés&nbsp;?</summary>
                        <p>Selon le véhicule&nbsp;: 3 passagers et 2 bagages pour la Mercedes Classe S, 7 passagers et 6 bagages pour la Mercedes Classe V, 8 passagers et 8 bagages pour le Renault Trafic Van. Signalez les équipements de ski ou les bagages volumineux.</p>
                    </details>
                    <details class="tpc-faq-item">
                        <summary>Peut-on prévoir un aller-retour ou plusieurs étapes&nbsp;?</summary>
                        <p>Oui. Un aller simple, un aller-retour ou un trajet avec plusieurs arrêts peuvent être décrits dans la demande. Indiquez chaque adresse et l’ordre souhaité des étapes.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- 10 · Related services and destinations -->
        <section class="tpc-section tpc-related" aria-labelledby="tpc-related-title">
            <div class="container">
                <div class="tpc-related-head">
                    <span class="section-kicker">POUR ALLER PLUS LOIN</span>
                    <h2 id="tpc-related-title">Services et destinations <em>associés</em></h2>
                </div>
                <div class="tpc-related-grid">
                    <div class="tpc-related-col">
                        <h3>Services</h3>
                        <ul>
                            <li><a href="/chauffeur-prive-chamonix/">Chauffeur privé à Chamonix</a></li>
                            <li><a href="/service-de-chauffeur-prive/">Service de chauffeur privé</a></li>
                            <li><a href="/transferts-aeroport/">Transferts aéroport</a></li>
                            <li><a href="/service-touristique/">Service touristique</a></li>
                            <li><a href="/voyages-daffaires/">Voyages d’affaires</a></li>
                            <li><a href="/nos-services/">Tous nos services</a></li>
                        </ul>
                    </div>
                    <div class="tpc-related-col">
                        <h3>Trajets</h3>
                        <ul>
                            <li><a href="/taxi-geneve-chamonix/">Taxi Genève Chamonix</a></li>
                            <li><a href="/transfert-geneve-chamonix/">Transfert Genève Chamonix</a></li>
                            <li><a href="/transfert-lyon-chamonix/">Transfert Lyon Chamonix</a></li>
                            <li><a href="/transfert-chambery-chamonix/">Transfert Chambéry Chamonix</a></li>
                            <li><a href="/transfert-milan-chamonix/">Transfert Milan Chamonix</a></li>
                            <li><a href="/transfert-zurich-chamonix/">Transfert Zurich Chamonix</a></li>
                        </ul>
                    </div>
                    <div class="tpc-related-col">
                        <h3>Destinations</h3>
                        <ul>
                            <li><a href="/destinations/">Toutes les destinations</a></li>
                            <li><a href="/turin-aoste-italie/">Turin et Vallée d’Aoste</a></li>
                            <li><a href="/options-itineraires-turin-aoste-annecy-geneve/">Options d’itinéraires</a></li>
                            <li><a href="/a-propos-de-nous/">À propos d’Alpes Transport</a></li>
                            <li><a href="/contacter-nous/">Nous contacter</a></li>
                            <li><a href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Réserver en ligne</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- 11 · Final booking CTA -->
        <section class="tpc-final" aria-labelledby="tpc-final-title">
            <div class="tpc-final-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="tpc-final-overlay" aria-hidden="true"></div>
            <div class="container tpc-final-content">
                <span class="section-kicker">PRÉPARER VOTRE TRAJET</span>
                <h2 id="tpc-final-title">Réservez votre <em>taxi privé Chamonix</em></h2>
                <p>Communiquez votre départ, votre destination, votre horaire, le nombre de passagers et les bagages. L’équipe étudie votre demande et vous confirme la disponibilité ainsi que le tarif.</p>
                <div class="final-cta-actions tpc-final-actions">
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
