<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'À propos Alpes Transport : chauffeur privé à Chamonix-Mont-Blanc';
$pageDescription = 'À propos Alpes Transport : taxi et chauffeur privé à Chamonix-Mont-Blanc. Découvrez notre approche, nos services et nos zones desservies sur réservation.';
$canonical = 'https://alpestransport.fr/a-propos-de-nous/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-hero-mountains.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-mountains.webp');
$activeNav = 'about';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'À propos', 'item' => $canonical],
        ],
    ],
];
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/a-propos.css')) ?>">
</head>
<body class="page-a-propos-de-nous">

    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">

        <!-- ==================================================================
             HERO — approved Zurich hero architecture (dark media + overlay,
             breadcrumb inside hero, gold kicker, serif H1, CTAs)
             ================================================================== -->
        <section class="ap-hero" aria-labelledby="ap-hero-title">
            <div class="ap-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-hero-mountains.webp')) ?>"
                     alt=""
                     width="1672" height="941"
                     fetchpriority="high" decoding="async">
            </div>
            <div class="ap-hero-overlay" aria-hidden="true"></div>
            <div class="container ap-hero-content">
                <nav class="ap-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="ap-breadcrumb-sep" aria-hidden="true">→</span> À propos</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>À PROPOS</p>
                <h1 class="ap-hero-title" id="ap-hero-title">À propos d’Alpes Transport : chauffeur privé à <em>Chamonix-Mont-Blanc</em></h1>
                <p class="ap-hero-lead">Alpes Transport est un service de taxi et de chauffeur privé basé à Chamonix-Mont-Blanc. Sur réservation, nous organisons vos transferts aéroport, vos trajets avec chauffeur et vos déplacements privés en France, en Suisse et en Italie.</p>
                <div class="hero-actions ap-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#services">
                        DÉCOUVRIR NOS SERVICES
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             PRÉSENTATION — cream two-column intro (Zurich .tzr-intro pattern)
             ================================================================== -->
        <section class="ap-intro" id="presentation" aria-labelledby="ap-intro-title">
            <div class="container ap-intro-grid">
                <div class="ap-intro-head">
                    <span class="section-kicker">PRÉSENTATION</span>
                    <h2 id="ap-intro-title">Un service de transport privé <em>à Chamonix-Mont-Blanc</em></h2>
                    <span class="ap-rule" aria-hidden="true"></span>
                </div>
                <div class="ap-intro-copy">
                    <p>Cette page à propos d’Alpes Transport présente notre entreprise de transport : un service de taxi et de chauffeur privé basé dans la vallée de Chamonix-Mont-Blanc, au 15 Route des Combes. Nos chauffeurs multilingues accompagnent particuliers, professionnels, groupes et personnes à mobilité réduite.</p>
                    <p>Nos transferts aéroport relient la vallée aux aéroports de Genève, Lyon, Milan et Zurich. Nous proposons également des trajets avec chauffeur privé, des excursions touristiques dans les Alpes et des véhicules pour vos mariages et événements — le tout sur réservation.</p>
                    <p>Chaque demande est étudiée à partir des informations transmises : point de départ, destination, date, horaire, passagers et bagages. La disponibilité est confirmée après cette étude, puis le tarif du trajet vous est communiqué.</p>
                    <ul class="ap-points" aria-label="Points clés du service">
                        <li><span class="ap-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Trajets privés sur réservation</li>
                        <li><span class="ap-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Départ et arrivée précisés</li>
                        <li><span class="ap-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>France · Suisse · Italie</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             NOTRE APPROCHE — alternating editorial image/text on the dark canvas
             ================================================================== -->
        <section class="ap-approach" id="approche" aria-labelledby="ap-approach-title">
            <div class="container ap-approach-grid">
                <figure class="ap-approach-media">
                    <img src="<?= e(asset('images/alpes-private-chauffeur.webp')) ?>"
                         alt="Chauffeur privé à côté d’une Mercedes Classe S devant un hôtel des Alpes"
                         width="1448" height="1086"
                         loading="lazy" decoding="async">
                </figure>
                <div class="ap-approach-copy">
                    <span class="section-kicker">NOTRE APPROCHE</span>
                    <h2 id="ap-approach-title">Un trajet privé <em>préparé sur réservation</em></h2>
                    <p>Nous ne proposons pas de parcours collectif : votre trajet est défini par les informations que vous transmettez — départ exact, adresse d’arrivée, horaire, voyageurs et bagages.</p>
                    <p>Pour un départ à l’aéroport, indiquez votre numéro de vol : le suivi des vols permet d’organiser la prise en charge et d’adapter l’horaire en cas de retard.</p>
                    <ul class="ap-approach-list">
                        <li>
                            <strong>Une demande étudiée avant confirmation.</strong>
                            La disponibilité est examinée à partir des éléments transmis, puis le tarif vous est communiqué.
                        </li>
                        <li>
                            <strong>Des véhicules selon votre groupe.</strong>
                            Les capacités passagers et bagages sont indiquées pour chaque modèle de la flotte.
                        </li>
                        <li>
                            <strong>La discrétion et le professionnalisme.</strong>
                            Nos chauffeurs multilingues accompagnent chaque demande avec attention, du point de prise en charge à la destination.
                        </li>
                        <li>
                            <strong>Un point de contact direct.</strong>
                            Téléphone, WhatsApp et e-mail permettent de préciser votre demande avant le départ.
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             NOS SERVICES — responsive image cards (white section, bordered cards)
             ================================================================== -->
        <section class="ap-services" id="services" aria-labelledby="ap-services-title">
            <div class="container">
                <div class="ap-section-head">
                    <span class="section-kicker">NOS SERVICES</span>
                    <h2 id="ap-services-title">Nos services depuis <em>Chamonix</em></h2>
                    <p>Quatre grandes familles de prestations couvrent les trajets courants depuis la vallée de Chamonix. Chacune se demande en ligne, avec les détails de votre trajet.</p>
                </div>

                <div class="ap-service-grid">
                    <article class="ap-service-card">
                        <figure class="ap-service-media">
                            <img src="<?= e(asset('images/zurich-airport-private-transfer.webp')) ?>"
                                 alt="Transfert privé depuis un terminal d’aéroport vers les Alpes"
                                 width="1586" height="992"
                                 loading="lazy" decoding="async">
                        </figure>
                        <div class="ap-service-body">
                            <h3>Transferts aéroport</h3>
                            <p>Départs et arrivées vers Genève, Lyon, Milan ou Zurich. Communiquez votre numéro de vol pour faciliter l’organisation de la prise en charge.</p>
                            <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="ap-service-card">
                        <figure class="ap-service-media">
                            <img src="<?= e(asset('images/alpes-hero-mercedes-s-class.webp')) ?>"
                                 alt="Mercedes Classe S sur une route des Alpes au coucher du soleil"
                                 width="1672" height="941"
                                 loading="lazy" decoding="async">
                        </figure>
                        <div class="ap-service-body">
                            <h3>Service de chauffeur privé</h3>
                            <p>Un véhicule avec chauffeur pour vos rendez-vous, vos transferts d’hôtel et vos trajets privés dans la vallée de Chamonix et au-delà.</p>
                            <a class="service-link" href="/service-de-chauffeur-prive/">Chauffeur privé <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="ap-service-card">
                        <figure class="ap-service-media">
                            <img src="<?= e(asset('images/alpes-voyages-pour-mariages-et-evenements.webp')) ?>"
                                 alt="Mercedes décorée pour un mariage devant une réception dans les Alpes"
                                 width="1448" height="1086"
                                 loading="lazy" decoding="async">
                        </figure>
                        <div class="ap-service-body">
                            <h3>Événements et mariages</h3>
                            <p>Des véhicules pour vos mariages, cérémonies et occasions spéciales, de la prise en charge des invités au trajet des mariés.</p>
                            <a class="service-link" href="/voyages-pour-mariages-et-evenements/">Mariages et événements <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>

                    <article class="ap-service-card">
                        <figure class="ap-service-media">
                            <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>"
                                 alt="Mercedes V-Class dominant la vallée de Chamonix et le massif du Mont-Blanc"
                                 width="1448" height="1086"
                                 loading="lazy" decoding="async">
                        </figure>
                        <div class="ap-service-body">
                            <h3>Service touristique</h3>
                            <p>Excursions et découvertes dans les Alpes, organisées selon votre programme et les étapes que vous souhaitez ajouter.</p>
                            <a class="service-link" href="/service-touristique/">Service touristique <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>
                </div>

                <p class="ap-services-note">Vous recherchez un trajet professionnel ou une prestation complète ? Consultez <a href="/voyages-daffaires/">les voyages d’affaires</a>, <a href="/evenements-occasions-speciales/">les événements spéciaux</a> ou <a href="/nos-services/">toutes nos prestations</a>.</p>
            </div>
        </section>

        <!-- ==================================================================
             VÉHICULES — shared global .fleet-section markup (as on Zurich page)
             ================================================================== -->
        <section class="fleet-section" id="flotte" aria-labelledby="fleet-title">
            <div class="container">
                <div class="fleet-heading">
                    <div>
                        <span class="section-kicker">NOTRE FLOTTE</span>
                        <h2 id="fleet-title">Des véhicules adaptés à chacun de vos trajets</h2>
                    </div>
                    <p>Selon le nombre de passagers et de bagages, chaque modèle présente des capacités indiquées pour comparer les options avant l’envoi de votre demande.</p>
                </div>

                <div class="fleet-carousel" data-fleet-carousel>
                    <div class="fleet-carousel-controls" aria-label="Contrôles de la flotte">
                        <button type="button" class="fleet-carousel-btn" data-fleet-prev aria-label="Véhicule précédent">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <button type="button" class="fleet-carousel-btn" data-fleet-next aria-label="Véhicule suivant">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                    </div>
                    <div class="fleet-grid" data-fleet-track role="region" aria-roledescription="carrousel" aria-label="Flotte Alpes Transport" tabindex="0">
                        <article class="fleet-card" data-fleet-slide>
                            <div class="fleet-card-media">
                                <img src="<?= e(asset('images/alpes-fleet-mercedes-s-class.png')) ?>" alt="Mercedes Classe S noire pour vos déplacements privés à Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                            </div>
                            <div class="fleet-card-body">
                                <h3>Mercedes Classe S</h3>
                                <p>Berline d’exception, la Mercedes Classe S offre un confort raffiné pour les clients VIP et les déplacements professionnels au départ de Chamonix.</p>
                                <ul class="fleet-specs" aria-label="Capacités Mercedes Classe S">
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="3"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75"/></svg></span>
                                        <span class="fleet-spec-label">Passagers</span>
                                        <strong class="fleet-spec-value">3</strong>
                                    </li>
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg></span>
                                        <span class="fleet-spec-label">Bagages</span>
                                        <strong class="fleet-spec-value">2</strong>
                                    </li>
                                </ul>
                                <a class="btn btn-gold fleet-card-cta" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">Demander un devis</a>
                            </div>
                        </article>

                        <article class="fleet-card" data-fleet-slide>
                            <div class="fleet-card-media">
                                <img src="<?= e(asset('images/alpes-fleet-renault-trafic.png')) ?>" alt="Renault Trafic noir pour les transferts de groupe à Chamonix" width="1402" height="1122" loading="lazy" decoding="async">
                            </div>
                            <div class="fleet-card-body">
                                <h3>Renault Trafic Van</h3>
                                <p>Spacieux et pratique, le Renault Trafic Van convient aux transferts aéroport, aux voyages en groupe et aux déplacements avec bagages depuis Chamonix.</p>
                                <ul class="fleet-specs" aria-label="Capacités Renault Trafic Van">
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="3"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75"/></svg></span>
                                        <span class="fleet-spec-label">Passagers</span>
                                        <strong class="fleet-spec-value">8</strong>
                                    </li>
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg></span>
                                        <span class="fleet-spec-label">Bagages</span>
                                        <strong class="fleet-spec-value">8</strong>
                                    </li>
                                </ul>
                                <a class="btn btn-gold fleet-card-cta" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">Demander un devis</a>
                            </div>
                        </article>

                        <article class="fleet-card" data-fleet-slide>
                            <div class="fleet-card-media">
                                <img src="<?= e(asset('images/alpes-fleet-mercedes-v-class.png')) ?>" alt="Mercedes Classe V noire pour les transferts privés dans les Alpes" width="1402" height="1122" loading="lazy" decoding="async">
                            </div>
                            <div class="fleet-card-body">
                                <h3>Mercedes Classe V</h3>
                                <p>Avec son espace généreux et son confort premium, la Mercedes Classe V est idéale pour les familles, les groupes et les séjours au ski dans les Alpes.</p>
                                <ul class="fleet-specs" aria-label="Capacités Mercedes Classe V">
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="3"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75"/></svg></span>
                                        <span class="fleet-spec-label">Passagers</span>
                                        <strong class="fleet-spec-value">7</strong>
                                    </li>
                                    <li>
                                        <span class="fleet-spec-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg></span>
                                        <span class="fleet-spec-label">Bagages</span>
                                        <strong class="fleet-spec-value">6</strong>
                                    </li>
                                </ul>
                                <a class="btn btn-gold fleet-card-cta" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">Demander un devis</a>
                            </div>
                        </article>
                    </div>
                    <div class="fleet-carousel-pagination" data-fleet-pagination aria-label="Pagination de la flotte"></div>
                </div>
                <p class="fleet-visual-note">Visuels illustratifs des modèles de véhicules.</p>
            </div>
        </section>

        <!-- ==================================================================
             RÉSERVATIONS ET ORGANISATION — dark-soft booking pattern
             ================================================================== -->
        <section class="ap-booking" id="reservation" aria-labelledby="ap-booking-title">
            <div class="container ap-booking-grid">
                <div class="ap-booking-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="ap-booking-title">Comment organiser <em>votre trajet ?</em></h2>
                    <p>Votre demande est envoyée en ligne avec les informations du trajet. Après étude de ces éléments, la disponibilité est confirmée et le tarif vous est communiqué.</p>
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        DEMANDER UNE RÉSERVATION
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>

                    <div class="ap-booking-contact">
                        <p class="ap-booking-kicker">NOUS CONTACTER</p>
                        <ul class="ap-contact-list">
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                                <a href="<?= e($config['maps_url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($config['address']) ?></a>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.6 2.8 9 7.1 7.4 9c1 2 2.6 3.6 4.6 4.6l1.9-1.6 4.3 2.4-.4 3.1c-.2 1.1-1.1 1.9-2.2 1.9C8.2 19.4 4.6 15.8 4 7.5c0-1.1.8-2 1.8-2.2l.8-.5Z"/></svg>
                                <a href="<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a>
                            </li>
                            <li>
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 5.5h18v13H3v-13Zm1.6 1.5L12 13l7.4-6H4.6Z"/></svg>
                                <a href="<?= e($config['email_href']) ?>"><?= e($config['email']) ?></a>
                            </li>
                        </ul>
                    </div>
                </div>

                <ol class="ap-step-list">
                    <li>
                        <h3><span class="ap-step-num">01</span> — Décrire votre trajet</h3>
                        <p>Point de départ exact, adresse d’arrivée, date et heure souhaitée. Pour un aéroport, ajoutez le terminal et les informations de vol utiles.</p>
                    </li>
                    <li>
                        <h3><span class="ap-step-num">02</span> — Préciser passagers et bagages</h3>
                        <p>Nombre de voyageurs, valises et équipements volumineux : ces éléments permettent d’étudier le véhicule adapté à votre demande.</p>
                    </li>
                    <li>
                        <h3><span class="ap-step-num">03</span> — Envoyer la demande</h3>
                        <p>La réservation en ligne transmet ces informations. Une précision complémentaire peut vous être demandée par téléphone ou WhatsApp.</p>
                    </li>
                    <li>
                        <h3><span class="ap-step-num">04</span> — Recevoir la confirmation</h3>
                        <p>Après étude, la disponibilité est confirmée et le tarif du trajet vous est communiqué avant votre départ.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ==================================================================
             ZONES DESSERVIES — editorial image/text on white
             ================================================================== -->
        <section class="ap-zones" id="zones" aria-labelledby="ap-zones-title">
            <div class="container ap-zones-grid">
                <div class="ap-zones-copy">
                    <span class="section-kicker">ZONES DESSERVIES</span>
                    <h2 id="ap-zones-title">Nos zones desservies <em>depuis Chamonix</em></h2>
                    <p>Basés dans la vallée de Chamonix-Mont-Blanc, nous assurons vos trajets depuis Chamonix centre, Les Houches, Argentière et Servoz, ainsi que depuis les adresses d’hébergement environnantes.</p>
                    <p>Les transferts aéroport relient la vallée aux aéroports de Genève, Lyon, Milan et Zurich. Les trajets avec chauffeur couvrent la France, la Suisse et l’Italie, dont Turin et la Vallée d’Aoste.</p>
                    <div class="ap-zone-links" aria-label="Destinations principales">
                        <a class="ap-zone-chip" href="/transfert-geneve-chamonix/">Genève</a>
                        <a class="ap-zone-chip" href="/transfert-lyon-chamonix/">Lyon</a>
                        <a class="ap-zone-chip" href="/transfert-milan-chamonix/">Milan</a>
                        <a class="ap-zone-chip" href="/transfert-zurich-chamonix/">Zurich</a>
                        <a class="ap-zone-chip" href="/transfert-chambery-chamonix/">Chambéry</a>
                        <a class="ap-zone-chip" href="/turin-aoste-italie/">Turin &amp; Aoste</a>
                    </div>
                    <p class="ap-zones-note">Retrouvez toutes les destinations sur la page <a href="/destinations/">Destinations</a> ou parcourez <a href="/options-itineraires-turin-aoste-annecy-geneve/">les itinéraires depuis Chamonix</a>.</p>
                </div>
                <figure class="ap-zones-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>"
                         alt="Chamonix-Mont-Blanc et le massif du Mont-Blanc vus depuis la vallée"
                         width="1448" height="1086"
                         loading="lazy" decoding="async">
                </figure>
            </div>
        </section>

        <!-- ==================================================================
             POURQUOI NOUS CHOISIR — cream section, white cards
             ================================================================== -->
        <section class="ap-why" id="pourquoi" aria-labelledby="ap-why-title">
            <div class="container">
                <div class="ap-section-head ap-center">
                    <span class="section-kicker">POURQUOI NOUS CHOISIR</span>
                    <h2 id="ap-why-title">Pourquoi choisir <em>Alpes Transport ?</em></h2>
                    <p>Avant d’envoyer votre demande, voici les points qui structurent notre façon de travailler.</p>
                </div>
                <div class="ap-why-grid">
                    <article class="ap-why-card">
                        <span class="ap-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3 4 6v5c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10V6l-8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Un trajet défini par vous</h3>
                        <p>Le départ, l’arrivée et l’horaire proviennent de votre demande. Aucun itinéraire collectif n’est imposé.</p>
                    </article>
                    <article class="ap-why-card">
                        <span class="ap-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 18h16M6 18 9 6h6l3 12M9 11h6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Des véhicules selon le besoin</h3>
                        <p>Les capacités passagers et bagages de chaque modèle sont publiées pour comparer les options.</p>
                    </article>
                    <article class="ap-why-card">
                        <span class="ap-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Une information claire</h3>
                        <p>Vous savez quels éléments transmettre. Aucune durée de trajet n’est communiquée à l’avance : elle dépend du parcours et des conditions du jour.</p>
                    </article>
                    <article class="ap-why-card">
                        <span class="ap-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M6 3h9l3 3v15H6V3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 9h6M9 13h6M9 17h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Un point de contact local</h3>
                        <p>Une adresse à Chamonix-Mont-Blanc, un téléphone, WhatsApp et un e-mail pour suivre votre demande.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             CONTACT ET RÉSERVATION — approved final CTA pattern
             ================================================================== -->
        <section class="nos-final-cta final-cta ap-final-cta" aria-labelledby="ap-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content ap-final-cta-content">
                <span class="section-kicker">CONTACT &amp; RÉSERVATION</span>
                <h2 id="ap-final-cta-title">Préparez votre <em>prochain trajet</em></h2>
                <p>Décrivez votre départ, votre destination, votre horaire et vos bagages pour demander un trajet privé. Notre équipe étudie la demande et vous confirme la disponibilité.</p>
                <div class="final-cta-actions">
                    <a class="btn btn-gold final-cta-btn" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline final-cta-btn-secondary" href="<?= e($config['phone_href']) ?>">Nous appeler</a>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
