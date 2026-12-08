<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Taxi Genève Chamonix | Trajet privé sur réservation | Alpes Transport';
$pageDescription = 'Réservez votre taxi Genève Chamonix avec Alpes Transport : tarif fixé à la réservation, prise en charge à l’aéroport de Genève ou en centre-ville, trajet privé vers la vallée.';
$canonical = 'https://alpestransport.fr/taxi-geneve-chamonix/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-destination-geneve-aeroport.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-destination-geneve-aeroport.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Taxi Genève Chamonix', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/taxi-geneve-chamonix.css')) ?>">
</head>
<body class="page-taxi-geneve-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- Hero — approved Zurich architecture -->
        <section class="txg-hero" aria-labelledby="txg-hero-title">
            <div class="txg-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-destination-geneve-aeroport.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="txg-hero-overlay" aria-hidden="true"></div>
            <div class="container txg-hero-content">
                <nav class="txg-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="txg-breadcrumb-sep" aria-hidden="true">→</span> Taxi Genève Chamonix</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>GENÈVE – CHAMONIX-MONT-BLANC</p>
                <h1 class="txg-hero-title" id="txg-hero-title">Taxi Genève Chamonix <em>: trajet privé sur réservation</em></h1>
                <p class="txg-hero-lead">Besoin de rejoindre la vallée depuis l’aéroport de Genève ou le centre-ville&nbsp;? Réservez votre course à l’avance : votre chauffeur vous attend sur place, le tarif est confirmé lors de la réservation et le trajet se fait en véhicule privé, dans les deux sens.</p>
                <div class="hero-actions txg-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#service-taxi">
                        DÉCOUVRIR LE SERVICE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- 1 · Service de taxi -->
        <section class="txg-intro" id="service-taxi" aria-labelledby="txg-intro-title">
            <div class="container txg-intro-grid">
                <div class="txg-intro-head">
                    <span class="section-kicker">TAXI PRIVÉ SUR RÉSERVATION</span>
                    <h2 id="txg-intro-title">Votre trajet en taxi entre Genève et <em>Chamonix-Mont-Blanc</em></h2>
                    <span class="txg-rule" aria-hidden="true"></span>
                </div>
                <div class="txg-intro-copy">
                    <p>Un taxi Genève Chamonix se réserve avant le départ plutôt qu’à la sortie d’un terminal. Vous décrivez votre point de prise en charge — aéroport de Genève, adresse au centre-ville ou village dans la vallée — puis votre destination, la date, l’heure, le nombre de voyageurs et les bagages. La demande est étudiée, la disponibilité est confirmée, puis le tarif de la course vous est communiqué.</p>
                    <p>Ce service convient aux arrivées en avion, aux séjours professionnels, aux retours vers l’aéroport et aux trajets privés entre la Suisse et la Haute-Savoie. Contrairement à une course prise sur place, l’organisation, le véhicule et le tarif sont définis avant votre départ.</p>
                    <p>Vous préférez une formule de transfert dédiée&nbsp;? Consultez la page <a href="/transfert-geneve-chamonix/">transfert Genève – Chamonix</a>, ou explorez le <a href="/service-de-chauffeur-prive/">service de chauffeur privé</a> pour vos rendez-vous dans la vallée.</p>
                    <ul class="txg-points" aria-label="Points clés du service">
                        <li><span class="txg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Tarif fixé lors de la réservation</li>
                        <li><span class="txg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Prise en charge précisée à l’avance</li>
                        <li><span class="txg-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Aller simple ou retour</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 2 · Prise en charge Genève / aéroport -->
        <section class="txg-pickup" aria-labelledby="txg-pickup-title">
            <div class="container">
                <div class="txg-section-head">
                    <span class="section-kicker">PRISE EN CHARGE</span>
                    <h2 id="txg-pickup-title">Votre prise en charge à <em>Genève et à l’aéroport</em></h2>
                    <p>Deux points de départ se rencontrent sur ce trajet : les arrivées de l’aéroport de Genève et les adresses du centre-ville. Indiquez clairement lequel correspond à votre voyage, avec l’horaire et les informations utiles.</p>
                </div>

                <div class="txg-pickup-grid">
                    <article class="txg-card">
                        <figure class="txg-card-media">
                            <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Chauffeur et véhicule prêt à accueillir des voyageurs à l’arrivée d’un aéroport des Alpes" width="1448" height="1086" loading="lazy" decoding="async">
                            <span class="txg-card-badge">AÉROPORT · GVA</span>
                        </figure>
                        <div class="txg-card-body">
                            <p class="txg-card-label">Aéroport international de Genève</p>
                            <h3>Départ depuis les arrivées de l’aéroport</h3>
                            <p>C’est le point de départ le plus fréquent pour un taxi Genève Chamonix&nbsp;: les arrivées de l’aéroport de Genève (GVA) accueillent des vols toute la journée. Communiquez votre numéro de vol, le terminal et l’heure d’arrivée prévue&nbsp;: les horaires sont suivis et l’heure de prise en charge est ajustée en cas de retard raisonnable. Les informations officielles des terminaux sont disponibles sur le <a href="https://www.gva.ch/fr/" target="_blank" rel="noopener noreferrer">site de l’aéroport de Genève</a>.</p>
                            <ul>
                                <li>Numéro de vol communiqué lors de la réservation</li>
                                <li>Suivi de l’heure d’arrivée réelle</li>
                                <li>Bagages et équipements déclarés à l’avance</li>
                            </ul>
                        </div>
                    </article>

                    <article class="txg-card">
                        <figure class="txg-card-media">
                            <img src="<?= e(asset('images/alpes-destination-geneve-centre.webp')) ?>" alt="Véhicule noir en bord de lac à Genève, avec le Jet d’eau en arrière-plan" width="1448" height="1086" loading="lazy" decoding="async">
                            <span class="txg-card-badge">GENÈVE CENTRE</span>
                        </figure>
                        <div class="txg-card-body">
                            <p class="txg-card-label">Adresse en ville</p>
                            <h3>Départ depuis une adresse à Genève</h3>
                            <p>Depuis un hôtel, un bureau ou une résidence genevoise, transmettez l’adresse complète et l’heure de rendez-vous convenue. Si votre programme comporte plusieurs adresses en ville, précisez celle qui correspond à la prise en charge. La sortie de l’agglomération dépend de l’heure et de la circulation&nbsp;: indiquez votre horaire plutôt qu’une estimation vague.</p>
                            <ul>
                                <li>Adresse de prise en charge exacte</li>
                                <li>Heure de rendez-vous convenue</li>
                                <li>Destination exacte dans la vallée</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- 3 · Départs depuis Chamonix -->
        <section class="txg-departures" aria-labelledby="txg-departures-title">
            <div class="container txg-departures-grid">
                <div class="txg-departures-copy">
                    <span class="section-kicker">DEPUIS LA VALLÉE</span>
                    <h2 id="txg-departures-title">Partir de <em>Chamonix vers Genève</em></h2>
                    <p>Le sens inverse se demande de la même manière&nbsp;: indiquez votre adresse de prise en charge dans la vallée — Chamonix centre, Les Houches, Servoz ou Argentière — puis votre destination à Genève, l’aéroport ou une adresse précise, avec l’heure à laquelle vous souhaitez partir.</p>
                    <p>Un aller simple, un aller-retour ou plusieurs trajets pendant le séjour sont possibles selon vos besoins. Un arrêt en cours de route peut être ajouté sur demande lors de la réservation. Pour un vol de retour, transmettez l’horaire du départ et les informations de votre vol afin d’organiser la prise en charge dans les meilleures conditions.</p>
                    <p>Vous organisez un départ vers un autre aéroport des Alpes&nbsp;? La page <a href="/transferts-aeroport/">transferts aéroport</a> réunit nos liaisons avec les principaux terminaux de la région.</p>
                    <div class="txg-villages" aria-label="Villages desservis dans la vallée">
                        <span>Chamonix centre</span>
                        <span>Les Houches</span>
                        <span>Servoz</span>
                        <span>Argentière</span>
                    </div>
                </div>
                <figure class="txg-departures-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc sous le massif enneigé, vue depuis un village" width="1448" height="1086" loading="lazy" decoding="async">
                    <figcaption>La vallée de Chamonix, point de départ des trajets vers Genève.</figcaption>
                </figure>
            </div>
        </section>

        <!-- 4 · Véhicules et bagages (shared global fleet section) -->
        <section class="fleet-section" id="flotte" aria-labelledby="txg-fleet-title">
            <div class="container">
                <div class="fleet-heading">
                    <div>
                        <span class="section-kicker">NOTRE FLOTTE</span>
                        <h2 id="txg-fleet-title">Des véhicules adaptés à chacun de vos trajets</h2>
                    </div>
                    <p>Indiquez le nombre de passagers, les valises et les équipements de montagne lors de la réservation&nbsp;: les capacités ci-dessous permettent de comparer les options avant l’envoi de votre demande.</p>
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

        <!-- 5 · Comment organiser votre trajet -->
        <section class="txg-steps" id="reservation" aria-labelledby="txg-steps-title">
            <div class="container txg-steps-grid">
                <div class="txg-steps-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="txg-steps-title">Comment organiser <em>votre trajet&nbsp;?</em></h2>
                    <p>Quatre étapes suffisent pour préparer votre course. Plus les informations sont précises, plus l’étude de la demande peut être menée clairement.</p>
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        ENVOYER MA DEMANDE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <ol class="txg-step-list">
                    <li>
                        <h3><span class="txg-step-num">01</span> — Préciser le départ et la destination</h3>
                        <p>Indiquez l’aéroport de Genève ou l’adresse exacte à Genève, puis votre destination dans la vallée&nbsp;: village, rue et type d’hébergement.</p>
                    </li>
                    <li>
                        <h3><span class="txg-step-num">02</span> — Définir la date et l’heure</h3>
                        <p>Transmettez la date, l’heure souhaitée et, pour un avion, le numéro de vol&nbsp;: ces informations servent à préparer la prise en charge.</p>
                    </li>
                    <li>
                        <h3><span class="txg-step-num">03</span> — Décrire passagers et bagages</h3>
                        <p>Nombre de voyageurs, valises, équipements de montagne et besoins particuliers — siège enfant, aide à la montée à bord — sont indiqués dans la demande.</p>
                    </li>
                    <li>
                        <h3><span class="txg-step-num">04</span> — Envoyer et confirmer</h3>
                        <p>Votre demande est étudiée, la disponibilité confirmée, puis le tarif communiqué. Envoyez-la en ligne, par téléphone ou par WhatsApp.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- 6 · Transport transfrontalier France–Suisse -->
        <section class="txg-crossborder" aria-labelledby="txg-crossborder-title">
            <div class="container">
                <div class="txg-alpine-journey">
                    <div class="txg-alpine-copy">
                        <span class="section-kicker">FRANCE – SUISSE</span>
                        <h2 id="txg-crossborder-title">Traverser la frontière <em>entre la Suisse et la France</em></h2>
                        <p>Le trajet quitte le canton de Genève pour entrer en Haute-Savoie. La Suisse et la France font partie de l’espace Schengen, mais des contrôles temporaires peuvent être réintroduits à la frontière, comme l’indique la <a href="https://home-affairs.ec.europa.eu/policies/schengen/schengen-area/temporary-reintroduction-border-control_en" target="_blank" rel="noopener noreferrer">Commission européenne</a>. Gardez vos documents de voyage accessibles pendant le trajet plutôt que dans les bagages en soute.</p>
                        <p>La durée et l’itinéraire dépendent de la circulation, de la météo et des conditions routières du jour. Aucun temps de parcours n’est garanti&nbsp;: laissez une marge dans votre programme, surtout en période de forte affluence ou de neige.</p>
                    </div>
                    <figure class="txg-alpine-media">
                        <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>" alt="Route alpine sinueuse entre massifs, typique du trajet frontalier vers Chamonix" width="1448" height="1086" loading="lazy" decoding="async">
                    </figure>
                </div>

                <div class="txg-info-grid">
                    <article class="txg-info-card">
                        <span class="txg-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3 4 6v5c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10V6l-8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Documents de voyage</h3>
                        <p>Vérifiez les règles applicables aux voyageurs, en particulier pour les mineurs et les documents d’identité, avant le départ. Les conditions peuvent évoluer&nbsp;: consultez les sources officielles.</p>
                    </article>
                    <article class="txg-info-card">
                        <span class="txg-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="12" r="3.2" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Conditions hivernales</h3>
                        <p>Les véhicules utilisés pour les trajets sont équipés pour les conditions hivernales, conformément aux exigences applicables. L’itinéraire peut être adapté selon la météo, la circulation et l’état des routes.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- 7 · FAQ -->
        <section class="txg-faq" aria-labelledby="txg-faq-title">
            <div class="container txg-faq-grid">
                <div class="txg-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="txg-faq-title">Questions fréquentes sur <em>notre service de taxi</em></h2>
                    <p>Les réponses aux questions les plus courantes pour préparer un trajet entre Genève et la vallée de Chamonix.</p>
                </div>
                <div class="txg-faq-list">
                    <details class="txg-faq-item">
                        <summary>Faut-il réserver un taxi Genève Chamonix à l’avance&nbsp;?</summary>
                        <p>La réservation à l’avance est recommandée pour connaître le tarif de la course et garantir la mise à disposition d’un véhicule. Les demandes de dernière minute sont étudiées selon les disponibilités du moment.</p>
                    </details>
                    <details class="txg-faq-item">
                        <summary>Comment le tarif de la course est-il fixé&nbsp;?</summary>
                        <p>Le tarif dépend du véhicule choisi et du nombre de passagers. Il vous est communiqué puis confirmé lors de la réservation, et ne varie pas ultérieurement en cours de route.</p>
                    </details>
                    <details class="txg-faq-item">
                        <summary>Que se passe-t-il si mon vol a du retard&nbsp;?</summary>
                        <p>Les horaires de vol sont suivis en temps réel et l’heure de prise en charge est ajustée en conséquence, sans supplément lié à un retard raisonnable. Communiquez votre numéro de vol lors de la demande.</p>
                    </details>
                    <details class="txg-faq-item">
                        <summary>Combien de passagers et de bagages pouvez-vous transporter&nbsp;?</summary>
                        <p>Selon le véhicule&nbsp;: 3 passagers et 2 bagages pour la Classe S, 7 et 6 pour la Classe V, 8 et 8 pour le Renault Trafic Van. Indiquez valises et équipements de montagne dans votre demande pour retenir le véhicule adapté.</p>
                    </details>
                    <details class="txg-faq-item">
                        <summary>Peut-on demander un aller simple ou un arrêt en cours de route&nbsp;?</summary>
                        <p>Oui&nbsp;: aller simple, aller-retour ou plusieurs trajets pendant le séjour sont possibles. Un arrêt peut être ajouté sur demande lors de la réservation.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- 8 · Pages liées -->
        <section class="txg-related" aria-labelledby="txg-related-title">
            <div class="container txg-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="txg-related-title">Poursuivre <em>votre séjour</em></h2>
                </div>
                <div class="txg-related-links">
                    <a class="service-link" href="/transfert-geneve-chamonix/">Transfert Genève Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-de-chauffeur-prive/">Chauffeur privé <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/destinations/">Toutes les destinations <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <!-- 9 · Final CTA -->
        <section class="nos-final-cta final-cta txg-final-cta" aria-labelledby="txg-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content txg-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="txg-final-cta-title">Prêt à réserver votre <em>taxi Genève Chamonix&nbsp;?</em></h2>
                <p>Transmettez votre départ, votre destination, votre horaire, vos passagers et vos bagages&nbsp;: l’équipe étudie votre demande et vous confirme la disponibilité ainsi que le tarif.</p>
                <div class="final-cta-actions">
                    <a class="btn btn-gold final-cta-btn" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline final-cta-btn-secondary" href="/contacter-nous/">Nous contacter</a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>
