<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Transport mariage Chamonix | Alpes Transport';
$pageDescription = 'Organisez votre transport mariage à Chamonix : trajets des mariés et des invités sur réservation. Précisez adresses, horaires, passagers et bagages.';
$canonical = 'https://alpestransport.fr/voyages-pour-mariages-et-evenements/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-voyages-pour-mariages-et-evenements.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-mercedes-s-class.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Mariages et événements', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-mariages-evenements">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="pme-hero" aria-labelledby="pme-hero-title">
            <div class="pme-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-hero-mercedes-s-class.webp')) ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
            </div>
            <div class="pme-hero-overlay" aria-hidden="true"></div>
            <div class="container pme-hero-content">
                <nav class="pme-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="pme-breadcrumb-sep" aria-hidden="true">→</span> Mariages et événements</li>
                    </ol>
                </nav>
                <p class="pme-eyebrow">MARIAGES &amp; ÉVÉNEMENTS PRIVÉS</p>
                <h1 class="pme-hero-title" id="pme-hero-title">Transport mariage <em>Chamonix</em> : vos déplacements sur réservation</h1>
                <p class="pme-hero-lead">Confiez à Alpes Transport l’organisation des trajets qui entourent votre union. Les prises en charge des mariés et des invités sont préparées à partir de vos adresses, de vos horaires, du nombre de passagers et des bagages. Chaque demande est étudiée avant confirmation, pour des déplacements privés au rythme de votre journée.</p>
                <div class="pme-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER MON TRANSPORT
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#organisation-mariage">
                        DÉCOUVRIR L’ORGANISATION
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <section id="organisation-mariage" class="pme-intro" aria-labelledby="pme-intro-title">
            <div class="container pme-intro-grid">
                <div class="pme-intro-head">
                    <span class="section-kicker">UN MARIAGE DANS LA VALLÉE</span>
                    <h2 id="pme-intro-title">Un mariage dans la vallée, <em>des trajets à préparer</em></h2>
                    <span class="pme-rule" aria-hidden="true"></span>
                    <figure class="pme-intro-media">
                        <img src="<?= e(asset('images/mariage-chamonix-transport-hero.webp')) ?>" alt="Illustration d’un transport privé pour un mariage dans la vallée de Chamonix" width="738" height="441" loading="lazy" decoding="async">
                    </figure>
                    <p class="pme-visual-note">Visuel illustratif.</p>
                </div>
                <div class="pme-intro-copy">
                    <p>Un mariage à Chamonix-Mont-Blanc ne se résume pas à un seul trajet. Entre l’hébergement des mariés, le lieu de la cérémonie, la salle de réception et les différents logements des invités, les déplacements s’enchaînent souvent sur une même journée. Les distances dans la vallée, la circulation saisonnière et les contraintes d’accès propres aux chalets ou aux sites de réception méritent d’être anticipées. C’est dans cette préparation que le transport mariage Chamonix prend tout son sens : il ne s’agit pas seulement de conduire d’un point A à un point B, mais de coordonner des trajets autour d’un programme qui vous est propre.</p>
                    <p>Les mariés et leurs proches peuvent ainsi être pris en charge depuis leur hôtel, leur chalet ou leur résidence, puis conduits vers la cérémonie et la réception. Les invités, quant à eux, arrivent parfois par l’aéroport de Genève, par la gare ou séjournent à plusieurs adresses dans la vallée. Chaque groupe peut être décrit séparément dans la demande, avec ses horaires et ses besoins. Cette organisation permet d’étudier les trajets de manière réaliste, sans imposer un itinéraire collectif unique à l’ensemble de vos convives.</p>
                    <p>La préparation commence par une question simple : qui doit être où, et à quelle heure ? Une fois ce déroulé clarifié, les adresses exactes, les horaires et le nombre de passagers permettent de construire une demande cohérente. Le service de transport privé sur réservation s’adapte à votre programme, dans les limites des véhicules et des disponibilités confirmées.</p>
                </div>
            </div>
        </section>

        <section class="pme-cards" aria-labelledby="pme-cards-title">
            <div class="container">
                <div class="pme-section-head">
                    <span class="section-kicker">DEUX MOMENTS CLÉS</span>
                    <h2 id="pme-cards-title">Les déplacements des mariés <em>et des invités</em></h2>
                    <p>La journée d’un mariage se compose de plusieurs séquences. Les mariés et leurs proches suivent un parcours, tandis que les invités peuvent arriver et repartir à des moments différents. Décrivez chaque besoin pour que les trajets soient étudiés avec précision.</p>
                </div>
                <div class="pme-cards-grid">
                    <article class="pme-card">
                        <figure class="pme-card-media">
                            <img src="<?= e(asset('images/transport-maries-proches-chamonix.webp')) ?>" alt="Illustration d’une voiture privée préparée pour les mariés et leurs proches à Chamonix" width="735" height="422" loading="lazy" decoding="async">
                        </figure>
                        <div class="pme-card-body">
                            <p class="pme-card-kicker">LE JOUR J</p>
                            <h3>Mariés et proches</h3>
                            <p>Le départ de l’hébergement, l’arrivée à la cérémonie puis le transfert vers la réception constituent les principaux trajets des mariés. Précisez l’adresse de prise en charge, l’heure souhaitée et le nombre de personnes qui voyagent avec eux. Les témoins, les enfants ou les proches qui partagent le même véhicule doivent être indiqués dès la demande.</p>
                            <p>Certains détails facilitent l’organisation : le point de dépose exact devant le lieu de cérémonie, la présence d’escaliers ou d’un accès piéton, la possibilité de stationner à proximité de la réception. Signalez également les tenues ou objets volumineux à transporter, afin que le véhicule soit adapté. Plus ces informations sont transmises tôt, mieux le transport mariage Chamonix peut être préparé.</p>
                        </div>
                    </article>
                    <article class="pme-card">
                        <figure class="pme-card-media">
                            <img src="<?= e(asset('images/transport-invites-mariage-chamonix.webp')) ?>" alt="Illustration d’un véhicule privé destiné au transport des invités d’un mariage à Chamonix" width="733" height="441" loading="lazy" decoding="async">
                        </figure>
                        <div class="pme-card-body">
                            <p class="pme-card-kicker">ARRIVÉES ET RETOURS</p>
                            <h3>Invités et retours</h3>
                            <p>Les invités peuvent arriver par leurs propres moyens, par l’aéroport de Genève ou par la gare, puis rejoindre leur hébergement et les lieux du mariage. Indiquez les adresses des hôtels, chalets ou résidences concernés, les heures d’arrivée et les destinations à rejoindre. Ces informations permettent d’étudier la meilleure façon de regrouper les trajets selon votre programme.</p>
                            <p>Le retour après la réception est un moment souvent négligé dans la préparation. Précisez l’heure approximative de fin de soirée, les adresses de destination et le nombre de personnes concernées. Un retour tardif peut être demandé à l’avance, dans le cadre de la réservation. Il n’est pas automatique et doit être clairement mentionné pour être étudié avec le reste de votre programme.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="pme-venues" aria-labelledby="pme-venues-title">
            <div class="container">
                <div class="pme-section-head pme-section-head--center">
                    <span class="section-kicker">HÉBERGEMENTS, CÉRÉMONIE, RÉCEPTION</span>
                    <h2 id="pme-venues-title">Relier les lieux de votre <em>journée de mariage</em></h2>
                    <p>Hôtels, chalets, lieux de cérémonie et salles de réception ne se trouvent pas toujours dans le même village. Une liste d’adresses claire et un déroulé précis facilitent l’organisation d’un transport mariage Chamonix entre chaque étape.</p>
                </div>
                <figure class="pme-venues-media">
                    <img src="<?= e(asset('images/hotel-ceremonie-reception-chamonix.webp')) ?>" alt="Illustration d’un hébergement de montagne servant de point de départ pour un mariage dans la région de Chamonix" width="746" height="271" loading="lazy" decoding="async">
                </figure>
                <div class="pme-venues-grid">
                    <article class="pme-venue-card">
                        <h3>Des adresses exactes</h3>
                        <p>Indiquez le nom de chaque établissement ou lieu, la rue et le village. Un hôtel, un chalet et une salle de réception portent parfois des noms proches : précisez lequel correspond au départ, à la cérémonie ou à la réception. Si plusieurs invités séjournent au même endroit, regroupez-les dans la même description pour clarifier la demande.</p>
                    </article>
                    <article class="pme-venue-card">
                        <h3>Un accès à vérifier</h3>
                        <p>Certains chalets disposent d’un accès étroit, d’une cour privée ou d’un chemin non praticable pour un véhicule de grande taille. D’autres lieux se trouvent dans une zone piétonne ou soumise à des restrictions de stationnement. Mentionnez les instructions d’accès, le point de rendez-vous et les éventuelles contraintes de dépose afin de préparer les trajets sans mauvaise surprise.</p>
                    </article>
                    <article class="pme-venue-card">
                        <h3>Des horaires cohérents</h3>
                        <p>Communiquez l’heure d’arrivée attendue à chaque étape : installation des mariés, début de la cérémonie, transfert vers la réception, retour des invités. Ces horaires doivent refléter votre déroulé réel plutôt qu’une estimation approximative. Une journée de mariage évolue parfois : signalez les changements suffisamment tôt pour que l’organisation puisse être ajustée.</p>
                    </article>
                    <article class="pme-venue-card">
                        <h3>Des retours prévus</h3>
                        <p>Le retour depuis la réception se prépare comme un trajet à part entière. Indiquez les adresses de destination, le nombre de personnes et l’heure souhaitée. Si des invités repartent avant la fin de la soirée, précisez-le également. Ces retours sont étudiés dans le cadre de la réservation ; ils ne sont pas inclus automatiquement dans un trajet aller.</p>
                    </article>
                </div>
                <p class="pme-venues-note">Pour les invités qui arrivent de loin, les pages <a href="/transferts-aeroport/">transferts aéroport</a> et <a href="/transfert-geneve-chamonix/">transfert Genève–Chamonix</a> détaillent les points d’arrivée et les informations utiles à transmettre.</p>
            </div>
        </section>

        <section class="pme-feature" aria-labelledby="pme-feature-title">
            <div class="container pme-feature-grid">
                <figure class="pme-feature-media">
                    <img src="<?= e(asset('images/transport-evenement-alpes-chamonix.webp')) ?>" alt="Illustration d’un transport privé dans les Alpes pour un mariage ou un événement" width="737" height="424" loading="lazy" decoding="async">
                </figure>
                <div class="pme-feature-copy">
                    <span class="section-kicker">UNE JOURNÉE À ORGANISER</span>
                    <h2 id="pme-feature-title">Une préparation attentive, <em>au rythme de votre mariage</em></h2>
                    <p>Chaque mariage possède son propre déroulé. Le nombre de passagers, les bagages, les adresses et les horaires déterminent la manière dont un transport mariage Chamonix peut être organisé. Une demande complète permet de vérifier la disponibilité des véhicules et de construire une organisation cohérente, trajet par trajet.</p>
                    <p>Les transferts sont assurés 24 heures sur 24 et 7 jours sur 7, sur réservation. Le tarif est fixé après confirmation de la réservation, en fonction des trajets décrits. Les véhicules sont équipés pour les conditions hivernales, et la langue du chauffeur dépend de la personne assignée à votre demande. Les conditions de modification et d’annulation dépendent de la réservation confirmée.</p>
                    <ul class="pme-feature-list">
                        <li><span class="pme-feature-dot" aria-hidden="true"></span><span>Demande préparée à partir de vos adresses et de vos horaires</span></li>
                        <li><span class="pme-feature-dot" aria-hidden="true"></span><span>Véhicules adaptés au nombre de passagers et aux bagages</span></li>
                        <li><span class="pme-feature-dot" aria-hidden="true"></span><span>Retours tardifs étudiés dans le cadre de la réservation</span></li>
                        <li><span class="pme-feature-dot" aria-hidden="true"></span><span>Conditions de modification précisées lors de la confirmation</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="pme-booking" aria-labelledby="pme-booking-title">
            <div class="container">
                <div class="pme-section-head pme-section-head--center">
                    <span class="section-kicker">AVANT DE RÉSERVER</span>
                    <h2 id="pme-booking-title">Préparer votre demande <em>de transport</em></h2>
                    <p>Quatre informations suffisent pour décrire votre projet. Plus elles sont précises, plus l’organisation des trajets peut être étudiée clairement.</p>
                </div>
                <div class="pme-prepare-grid">
                    <article class="pme-prepare-card">
                        <span class="pme-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <h3>Date et horaires</h3>
                        <p>Indiquez la date du mariage, l’heure de la cérémonie, celle de la réception et les horaires souhaités pour chaque trajet. Précisez si un retour est prévu en fin de soirée.</p>
                    </article>
                    <article class="pme-prepare-card">
                        <span class="pme-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Adresses de prise en charge</h3>
                        <p>Communiquez l’adresse exacte des mariés, des proches et des invités : hôtel, chalet, résidence ou lieu de réception. Ajoutez un repère si l’accès est difficile à trouver.</p>
                    </article>
                    <article class="pme-prepare-card">
                        <span class="pme-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.6"/><circle cx="8.5" cy="7" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Passagers et bagages</h3>
                        <p>Précisez le nombre de personnes par trajet, les valises, les tenues volumineuses et les équipements particuliers. Ces éléments permettent de comparer les capacités des véhicules.</p>
                    </article>
                    <article class="pme-prepare-card">
                        <span class="pme-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Besoins particuliers</h3>
                        <p>Signalez un siège enfant, un besoin d’aide à la montée ou un équipement spécifique. La réponse dépend du véhicule retenu et des conditions de votre réservation.</p>
                    </article>
                </div>
                <div class="pme-booking-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        PRÉPARER MA DEMANDE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <p class="pme-booking-note">L’envoi d’une demande ne vaut pas confirmation automatique de disponibilité. Les trajets sont étudiés, puis le tarif est fixé après confirmation de la réservation.</p>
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

        <section class="pme-faq" aria-labelledby="pme-faq-title">
            <div class="container pme-faq-grid">
                <div class="pme-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="pme-faq-title">Questions fréquentes sur le <em>transport de mariage</em></h2>
                    <p>Des réponses pour préparer les déplacements des mariés et des invités, depuis la première demande jusqu’au retour après la réception.</p>
                </div>
                <div class="pme-faq-list">
                    <details class="pme-faq-item">
                        <summary>Comment réserver un transport pour un mariage à Chamonix ?</summary>
                        <p>Envoyez votre demande via la réservation en ligne en décrivant votre mariage : date, adresses, horaires, nombre de passagers et bagages. La disponibilité est étudiée à partir de ces informations, puis le tarif est fixé après confirmation de la réservation.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Peut-on prendre en charge les mariés à leur hôtel ou à leur chalet ?</summary>
                        <p>Oui, une prise en charge peut être demandée depuis un hôtel, un chalet ou une résidence, à condition d’indiquer l’adresse exacte et l’heure souhaitée. Précisez également le point de dépose devant le lieu de cérémonie et les éventuelles contraintes d’accès.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Comment préparer le transport des invités ?</summary>
                        <p>Listez les hébergements concernés, les heures d’arrivée, les destinations à rejoindre et le nombre de personnes par adresse. Ces éléments permettent d’étudier les trajets et de regrouper les passagers lorsque l’organisation le permet.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Peut-on demander plusieurs adresses de prise en charge ?</summary>
                        <p>Oui, plusieurs adresses peuvent être décrites dans la demande. Elles sont étudiées en fonction du programme, du nombre de passagers et des véhicules disponibles. Indiquez chaque adresse séparément pour que l’organisation reste claire et réalisable.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Comment communiquer les horaires de cérémonie et de réception ?</summary>
                        <p>Indiquez l’heure de début de la cérémonie, celle de la réception et les moments où les trajets doivent être assurés. Précisez aussi les heures de retour souhaitées. Si le programme évolue, signalez-le suffisamment tôt pour permettre un ajustement.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Peut-on demander un retour tard dans la nuit ?</summary>
                        <p>Un retour après la réception peut être demandé sur réservation, y compris tard dans la soirée. Mentionnez l’heure approximative et les adresses de destination dès la demande. Ce retour n’est pas automatique : il doit être clairement indiqué pour être étudié.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Comment choisir un véhicule selon les passagers et les bagages ?</summary>
                        <p>Comparez le nombre de passagers et de bagages avec les capacités indiquées pour chaque véhicule. Signalez les objets volumineux, les poussettes ou les équipements particuliers. Le véhicule retenu dépend ensuite de la demande et des disponibilités confirmées.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Quand le prix du trajet est-il confirmé ?</summary>
                        <p>Le tarif est fixé après confirmation de la réservation, en fonction des trajets décrits. Une demande envoyée ne vaut pas confirmation automatique : elle permet d’étudier l’organisation et de préciser les conditions avant validation.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Peut-on prévoir plusieurs véhicules pour un mariage ?</summary>
                        <p>Votre mariage à Chamonix peut concerner plusieurs groupes, par exemple les mariés, leurs proches et les invités. Le nombre de véhicules dépend du nombre de passagers, des bagages, des adresses et des horaires. Indiquez chaque groupe séparément : la demande est étudiée en fonction du programme et des disponibilités.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Peut-on modifier ou annuler une réservation ?</summary>
                        <p>Les conditions de modification et d’annulation dépendent de la réservation confirmée. Contactez Alpes Transport le plus tôt possible si votre programme change, afin que les trajets et le véhicule prévu puissent être ajustés selon les conditions applicables.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Les véhicules disposent-ils d’équipements adaptés à l’hiver ?</summary>
                        <p>Oui, les véhicules sont équipés pour les conditions hivernales. En montagne, la météo et l’état des routes peuvent influencer le déroulement des trajets : l’itinéraire peut être adapté en fonction des conditions du jour.</p>
                    </details>
                    <details class="pme-faq-item">
                        <summary>Comment organiser un retour après la réception ?</summary>
                        <p>Indiquez l’heure approximative de fin de soirée, les adresses de destination et le nombre de personnes concernées. Le retour est étudié dans le cadre de la réservation. Si plusieurs groupes repartent à des moments différents, décrivez chaque départ séparément.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="pme-related" aria-labelledby="pme-related-title">
            <div class="container pme-related-inner">
                <div class="pme-related-head">
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="pme-related-title">Compléter votre <em>organisation</em></h2>
                    <p>Pour les trajets qui entourent le mariage, ces pages apportent des informations complémentaires sur les services et les arrivées dans la vallée.</p>
                </div>
                <div class="pme-related-links">
                    <a class="service-link" href="/chauffeur-prive-chamonix/">Chauffeur privé à Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-geneve-chamonix/">Transfert Genève–Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="https://alpestransport.fr/evenements-occasions-speciales/">Événements et occasions spéciales <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta pme-final-cta" aria-labelledby="pme-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content pme-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="pme-final-cta-title">Préparer votre mariage <em>à Chamonix</em></h2>
                <p>Transmettez les adresses, les horaires, les passagers et les bagages de votre journée. Votre demande de transport sera étudiée pour organiser les trajets des mariés et des invités dans les meilleures conditions.</p>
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
