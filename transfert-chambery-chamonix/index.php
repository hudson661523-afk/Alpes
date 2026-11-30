<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Transfert Chambéry Chamonix | Alpes Transport';
$pageDescription = 'Demandez votre transfert Chambéry Chamonix avec Alpes Transport : trajet privé depuis Chambéry, son aéroport ou sa gare TGV vers Chamonix-Mont-Blanc.';
$canonical = 'https://alpestransport.fr/transfert-chambery-chamonix/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-airport-transfer.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-airport-transfer.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Transfert Chambéry Chamonix', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-transfert-chambery-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="tcc-hero" aria-labelledby="tcc-hero-title">
            <div class="tcc-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="tcc-hero-overlay" aria-hidden="true"></div>
            <div class="container tcc-hero-content">
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>CHAMBÉRY – CHAMONIX-MONT-BLANC</p>
                <h1 class="tcc-hero-title" id="tcc-hero-title">Transfert Chambéry Chamonix : trajet privé sur réservation</h1>
                <p class="tcc-hero-lead">Demandez votre transfert Chambéry Chamonix avec Alpes Transport : un trajet privé depuis Chambéry, son aéroport ou sa gare TGV vers Chamonix-Mont-Blanc. Communiquez votre itinéraire, votre horaire et vos bagages pour préparer votre demande.</p>
                <div class="hero-actions tcc-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#trajet-chambery-chamonix">
                        DÉCOUVRIR LE TRAJET
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="tcc-intro" id="trajet-chambery-chamonix" aria-labelledby="tcc-intro-title">
            <div class="container tcc-intro-grid">
                <div class="tcc-intro-head">
                    <span class="section-kicker">ENTRE LA SAVOIE ET LA HAUTE-SAVOIE</span>
                    <h2 id="tcc-intro-title">Un trajet alpin organisé <em>selon votre itinéraire</em></h2>
                    <span class="tcc-rule" aria-hidden="true"></span>
                </div>
                <div class="tcc-intro-copy">
                    <p>Un transfert Chambéry Chamonix est organisé sur réservation entre la Savoie et la vallée de Chamonix-Mont-Blanc. Vous indiquez le point de prise en charge, la destination, la date, l’horaire, le nombre de passagers et les bagages à prévoir.</p>
                    <p>Le trajet peut partir de Chambéry centre, de la gare TGV ou de l’aéroport Chambéry-Savoie, puis rejoindre Chamonix centre ou un autre lieu de la vallée. Le transfert Chamonix Chambéry suit la même logique, avec une prise en charge et un dépôt définis dans votre demande.</p>
                    <ul class="tcc-points" aria-label="Points clés">
                        <li><span class="tcc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Trajet privé sur réservation</li>
                        <li><span class="tcc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Départ et arrivée précisés</li>
                        <li><span class="tcc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Passagers et bagages indiqués</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="tcc-departures" aria-labelledby="tcc-departures-title">
            <div class="container">
                <div class="tcc-section-head">
                    <span class="section-kicker">POINTS DE DÉPART</span>
                    <h2 id="tcc-departures-title">Trois façons de partir <em>depuis Chambéry</em></h2>
                    <p>Précisez le lieu exact de prise en charge. Chaque adresse permet de préparer le trajet vers Chamonix-Mont-Blanc en fonction de votre programme.</p>
                </div>
                <div class="tcc-departure-grid">
                    <article class="tcc-departure-card">
                        <span class="tcc-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        <p class="tcc-card-label">Ville</p>
                        <h3>Depuis Chambéry centre</h3>
                        <p>Depuis un hôtel, une résidence ou une adresse privée à Chambéry, indiquez la rue et l’heure de rendez-vous. Le trajet est préparé à partir de ces informations et de votre destination dans la vallée.</p>
                    </article>
                    <article class="tcc-departure-card">
                        <span class="tcc-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 19V8l8-4 8 4v11M4 19h16M8 19v-6h8v6M8 9h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        <p class="tcc-card-label">Gare TGV</p>
                        <h3>Depuis la gare de Chambéry</h3>
                        <p>Si vous arrivez par train, communiquez l’horaire, la voie ou un repère de rendez-vous si vous le connaissez. La prise en charge est organisée avec le point de départ que vous avez indiqué.</p>
                    </article>
                    <article class="tcc-departure-card">
                        <span class="tcc-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                        <p class="tcc-card-label">Aéroport</p>
                        <h3>Depuis Chambéry-Savoie</h3>
                        <p>Pour un transfert depuis l’aéroport Chambéry-Savoie, précisez l’horaire d’arrivée et les informations de vol utiles. Consultez nos <a href="/transferts-aeroport/">transferts aéroport</a> pour les autres entrées aéroportuaires.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="tcc-arrival" aria-labelledby="tcc-arrival-title">
            <div class="container tcc-arrival-grid">
                <div class="tcc-arrival-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc et paysage alpin" width="1448" height="1086" loading="lazy" decoding="async">
                </div>
                <div class="tcc-arrival-copy">
                    <span class="section-kicker">ARRIVÉE DANS LA VALLÉE</span>
                    <h2 id="tcc-arrival-title">De Chamonix centre <em>aux villages alpins</em></h2>
                    <p>Votre destination peut être Chamonix centre, Les Houches, Servoz ou Argentière. Indiquez le village, l’adresse et le mode d’accès souhaité pour situer précisément le dépôt.</p>
                    <p>Si votre programme comporte une étape, mentionnez-la dès la demande. Annecy, Megève ou Albertville peuvent être envisagés comme points intermédiaires sur un itinéraire demandé, sans étape ni arrêt imposé.</p>
                    <ul class="tcc-arrival-list">
                        <li>Chamonix-Mont-Blanc et ses quartiers</li>
                        <li>Les Houches, Servoz et Argentière</li>
                        <li>Adresse de dépôt à préciser</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="tcc-practical" aria-labelledby="tcc-practical-title">
            <div class="container">
                <div class="tcc-section-head tcc-center">
                    <span class="section-kicker">INFORMATIONS PRATIQUES</span>
                    <h2 id="tcc-practical-title">Les éléments à préparer <em>avant votre demande</em></h2>
                    <p>Quelques informations suffisent pour décrire votre trajet et préparer son organisation. La disponibilité est confirmée après étude de votre demande.</p>
                </div>
                <div class="tcc-practical-grid">
                    <article class="tcc-info-card">
                        <span class="tcc-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Adresse exacte</h3>
                        <p>Indiquez une adresse complète à Chambéry et à Chamonix, avec un repère utile si le point de rendez-vous est difficile à situer.</p>
                    </article>
                    <article class="tcc-info-card">
                        <span class="tcc-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Date et horaire</h3>
                        <p>Précisez la date de voyage et l’heure souhaitée. Pour un vol ou un train, ajoutez les informations de transport dont vous disposez.</p>
                    </article>
                    <article class="tcc-info-card">
                        <span class="tcc-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 1 0 0-5M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Passagers et bagages</h3>
                        <p>Communiquez le nombre de voyageurs, les valises et les équipements particuliers afin de préparer le déplacement en conséquence.</p>
                    </article>
                    <article class="tcc-info-card tcc-info-card-media">
                        <img src="<?= e(asset('images/alpes-private-chauffeur.webp')) ?>" alt="Chauffeur privé et véhicule pour un trajet alpin sur réservation" width="1448" height="1086" loading="lazy" decoding="async">
                    </article>
                </div>
            </div>
        </section>

        <section class="tcc-booking" aria-labelledby="tcc-booking-title">
            <div class="container tcc-booking-grid">
                <div class="tcc-booking-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="tcc-booking-title">Comment demander <em>votre trajet ?</em></h2>
                    <p>Envoyez votre demande en ligne ou contactez-nous par téléphone. Indiquez les informations utiles ; la disponibilité est confirmée après étude de votre demande.</p>
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        DEMANDER UNE RÉSERVATION
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <ol class="tcc-step-list">
                    <li><span class="tcc-step-num">01</span><div><h3>Indiquer le départ</h3><p>Précisez Chambéry centre, la gare TGV, l’aéroport Chambéry-Savoie ou une autre adresse.</p></div></li>
                    <li><span class="tcc-step-num">02</span><div><h3>Préciser l’arrivée</h3><p>Indiquez Chamonix centre, Les Houches, Servoz, Argentière ou le lieu exact souhaité.</p></div></li>
                    <li><span class="tcc-step-num">03</span><div><h3>Ajouter les détails</h3><p>Communiquez la date, l’horaire, les passagers, les bagages et les éventuelles étapes.</p></div></li>
                    <li><span class="tcc-step-num">04</span><div><h3>Envoyer la demande</h3><p>Utilisez la réservation en ligne ou appelez le numéro indiqué pour finaliser les informations.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="tcc-why" aria-labelledby="tcc-why-title">
            <div class="container">
                <div class="tcc-section-head tcc-center">
                    <span class="section-kicker">ALPES TRANSPORT</span>
                    <h2 id="tcc-why-title">Pourquoi choisir ce <em>transfert privé ?</em></h2>
                </div>
                <div class="tcc-why-grid">
                    <article class="tcc-why-card">
                        <h3>Un trajet sur mesure</h3>
                        <p>Le départ, l’arrivée et l’horaire sont définis par vous, sans itinéraire collectif imposé.</p>
                    </article>
                    <article class="tcc-why-card">
                        <h3>Une demande claire</h3>
                        <p>Un chauffeur privé Chambéry Chamonix est demandé avec les passagers et les bagages indiqués.</p>
                    </article>
                    <article class="tcc-why-card">
                        <h3>La vallée de Chamonix</h3>
                        <p>Le dépôt peut concerner Chamonix centre ou un village de la vallée selon votre adresse.</p>
                    </article>
                    <article class="tcc-why-card">
                        <h3>D’autres liaisons</h3>
                        <p>Les pages <a href="/transfert-geneve-chamonix/">Genève</a>, <a href="/transfert-lyon-chamonix/">Lyon</a> et <a href="/transfert-milan-chamonix/">Milan</a> présentent d’autres axes.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="fleet-section" id="flotte" aria-labelledby="fleet-title">
            <div class="container">
                <div class="fleet-heading">
                    <div>
                        <span class="section-kicker">NOTRE FLOTTE</span>
                        <h2 id="fleet-title">Des véhicules adaptés à chacun de vos trajets</h2>
                    </div>
                    <p>Pour vos transferts, déplacements professionnels ou séjours dans les Alpes, Alpes Transport met à disposition des véhicules confortables, adaptés au nombre de passagers et à vos bagages.</p>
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

        <section class="tcc-faq" aria-labelledby="tcc-faq-title">
            <div class="container tcc-faq-grid">
                <div class="tcc-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="tcc-faq-title">Questions fréquentes sur le <em>trajet Chambéry–Chamonix</em></h2>
                </div>
                <div class="tcc-faq-list">
                    <details class="tcc-faq-item">
                        <summary>Combien de temps dure un transfert Chambéry Chamonix ?</summary>
                        <p>La durée dépend de l’itinéraire, de la circulation et des conditions de route. Précisez votre horaire lors de la demande pour obtenir les informations adaptées à votre trajet.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Comment demander un transfert entre Chambéry et Chamonix ?</summary>
                        <p>Utilisez la réservation en ligne ou appelez-nous. Indiquez le départ, l’arrivée, la date, l’horaire, les passagers et les bagages.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Le trajet Chamonix Chambéry est-il également possible ?</summary>
                        <p>Oui. Le transfert Chamonix Chambéry peut être demandé dans le sens inverse, avec un point de prise en charge et une destination précisés.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Quels points de départ à Chambéry puis-je indiquer ?</summary>
                        <p>Vous pouvez indiquer Chambéry centre, la gare TGV, l’aéroport Chambéry-Savoie ou une adresse précise dans la ville.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Quelles destinations puis-je indiquer dans la vallée de Chamonix ?</summary>
                        <p>Vous pouvez indiquer Chamonix centre, Les Houches, Servoz ou Argentière. Ajoutez l’adresse exacte pour situer le dépôt.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Puis-je demander une étape à Annecy, Megève ou Albertville ?</summary>
                        <p>Oui, si cette étape correspond à votre itinéraire. Mentionnez le lieu souhaité et son ordre dans votre demande ; aucun arrêt n’est imposé.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Que faire si mon vol ou mon train a du retard ?</summary>
                        <p>Prévenez-nous dès que possible en communiquant la nouvelle information dont vous disposez. La demande est étudiée avec les éléments transmis.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Quel véhicule choisir selon les passagers et les bagages ?</summary>
                        <p>Comparez les capacités indiquées pour chaque véhicule de la flotte, puis précisez votre besoin lors de la demande.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Puis-je demander un aller simple ou un retour ?</summary>
                        <p>Vous pouvez décrire un aller simple ou un retour. Indiquez chaque date, chaque horaire et les adresses concernées dans votre demande.</p>
                    </details>
                    <details class="tcc-faq-item">
                        <summary>Comment signaler des bagages volumineux ou un besoin particulier ?</summary>
                        <p>Ajoutez cette information dans votre demande, avant la réservation. Décrivez les effets concernés pour préparer le trajet en conséquence.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="tcc-related" aria-labelledby="tcc-related-title">
            <div class="container tcc-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="tcc-related-title">Poursuivre votre <em>préparation</em></h2>
                </div>
                <div class="tcc-related-links">
                    <a class="service-link" href="/chauffeur-prive-chamonix/">Chauffeur privé Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-touristique/">Service touristique <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta tcc-final-cta" aria-labelledby="tcc-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content tcc-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="tcc-final-cta-title">Préparez votre trajet <em>vers Chamonix</em></h2>
                <p>Communiquez votre départ, votre arrivée, votre horaire et vos bagages pour organiser votre transfert Chambéry Chamonix avec Alpes Transport.</p>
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
