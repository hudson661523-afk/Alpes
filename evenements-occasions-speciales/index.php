<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Transport événements Chamonix | Alpes Transport';
$pageDescription = 'Organisez vos déplacements pour un événement à Chamonix : transport privé des invités, transferts depuis les hôtels et retours sur réservation.';
$canonical = 'https://alpestransport.fr/evenements-occasions-speciales/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-evenements-occasions-speciales.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-evenements-occasions-speciales.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Événements et occasions spéciales', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/evenements-occasions.css')) ?>">
</head>
<body class="page-evenements-occasions">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="eos-hero" aria-labelledby="eos-hero-title">
            <div class="eos-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-evenements-occasions-speciales.webp')) ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
            </div>
            <div class="eos-hero-overlay" aria-hidden="true"></div>
            <div class="container eos-hero-content">
                <nav class="eos-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="eos-breadcrumb-sep" aria-hidden="true">→</span> Événements et occasions spéciales</li>
                    </ol>
                </nav>
                <p class="eos-eyebrow">ÉVÉNEMENTS &amp; OCCASIONS SPÉCIALES</p>
                <h1 class="eos-hero-title" id="eos-hero-title">Transport événements <em>Chamonix</em> : chauffeur privé sur réservation</h1>
                <p class="eos-hero-lead">Séminaires, réceptions privées, anniversaires ou arrivées d’invités : Alpes Transport étudie les déplacements qui entourent votre événement à Chamonix-Mont-Blanc. Les trajets sont préparés à partir de vos adresses, de vos horaires, du nombre de passagers et des bagages, puis confirmés dans le cadre de votre réservation.</p>
                <div class="eos-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER MON TRANSPORT
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#preparer-evenement">
                        PRÉPARER MON ÉVÉNEMENT
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <section id="presentation" class="eos-intro" aria-labelledby="eos-intro-title">
            <div class="container eos-intro-grid">
                <div class="eos-intro-head">
                    <span class="section-kicker">UN ÉVÉNEMENT DANS LA VALLÉE</span>
                    <h2 id="eos-intro-title">Un événement dans la vallée, <em>des trajets à organiser</em></h2>
                    <span class="eos-rule" aria-hidden="true"></span>
                    <figure class="eos-intro-media">
                        <img src="<?= e(asset('images/evenement-chamonix-transport-hero.webp')) ?>" alt="Illustration d’un véhicule privé en attente devant un lieu d’événement à Chamonix" width="740" height="452" loading="lazy" decoding="async">
                    </figure>
                    <p class="eos-visual-note">Visuel illustratif.</p>
                </div>
                <div class="eos-intro-copy">
                    <p>Un événement à Chamonix-Mont-Blanc ne se limite pas à une salle et à une heure. Les invités arrivent parfois par l’aéroport de Genève, dorment dans plusieurs hôtels ou chalets de la vallée, puis rejoignent un lieu de réception éloigné de leur hébergement. Un séminaire peut commencer tôt le matin, tandis qu’une fête de famille se prolonge tard dans la soirée. C’est dans ces enchaînements que le transport événements Chamonix prend son utilité : relier des adresses réelles, à des horaires réels, sans imposer un parcours unique à tous les participants.</p>
                    <p>La préparation commence par une description simple : qui doit être où, et à quel moment. Indiquez le type d’événement, les adresses de départ et d’arrivée, le nombre de personnes par trajet et les bagages à transporter. Ces informations permettent d’étudier les trajets un par un et de vérifier quels véhicules correspondent à votre programme. Une demande claire évite les approximations de dernière minute et facilite les ajustements si le déroulé évolue.</p>
                    <p>Alpes Transport propose un chauffeur privé sur réservation pour ce type de déplacement. Le service s’adresse aux entreprises qui organisent un séminaire ou une réunion, comme aux particuliers qui préparent une réception, un anniversaire ou un week-end d’invités. Le transport événementiel Chamonix décrit ici repose sur des trajets confirmés à l’avance, dans les limites des véhicules et des disponibilités : aucun programme n’est reproduit à l’identique d’un événement à l’autre.</p>
                </div>
            </div>
        </section>

        <section class="eos-cards" aria-labelledby="eos-cards-title">
            <div class="container">
                <div class="eos-section-head">
                    <span class="section-kicker">DEUX CONTEXTES</span>
                    <h2 id="eos-cards-title">Des déplacements adaptés <em>au type d’événement</em></h2>
                    <p>Un séminaire d’entreprise et une fête de famille n’appellent pas les mêmes trajets : le rythme, les adresses et les attentes diffèrent. Un transport événements Chamonix peut couvrir ces deux contextes, avec une organisation préparée séparément pour chacun. Décrivez le vôtre : la demande est étudiée en fonction de votre programme, et non d’un forfait préétabli.</p>
                </div>
                <div class="eos-cards-grid">
                    <article class="eos-card">
                        <figure class="eos-card-media">
                            <img src="<?= e(asset('images/transport-evenement-entreprise-chamonix.webp')) ?>" alt="Illustration d’un transport privé pour des participants à un événement professionnel à Chamonix" width="742" height="452" loading="lazy" decoding="async">
                        </figure>
                        <div class="eos-card-body">
                            <p class="eos-card-kicker">ENTREPRISE</p>
                            <h3>Événements professionnels</h3>
                            <p>Les séminaires, conférences et réunions rassemblent souvent des participants venus de plusieurs villes. Les trajets depuis l’aéroport, la gare ou les hôtels jusqu’au lieu de la réunion doivent s’accorder avec l’heure de début des interventions. Un transfert événement entreprise Chamonix peut ainsi se limiter à une arrivée groupée, ou couvrir plusieurs trajets dans la même journée selon le programme.</p>
                            <p>Précisez les horaires de début et de fin, les pauses où un déplacement est prévu et les adresses exactes de chaque étape. Si des intervenants ou des invités doivent être pris en charge séparément, décrivez chaque groupe. Le nombre de véhicules et l’organisation retenue dépendent ensuite des passagers, des bagages et des disponibilités confirmées.</p>
                        </div>
                    </article>
                    <article class="eos-card">
                        <figure class="eos-card-media">
                            <img src="<?= e(asset('images/transport-occasion-privee-chamonix.webp')) ?>" alt="Illustration d’une voiture privée préparée pour une occasion familiale à Chamonix" width="491" height="329" loading="lazy" decoding="async">
                        </figure>
                        <div class="eos-card-body">
                            <p class="eos-card-kicker">CÉLÉBRATIONS</p>
                            <h3>Occasions privées</h3>
                            <p>Anniversaires, fêtes de famille, réceptions entre amis ou retrouvailles : une occasion privée rassemble des personnes qui ne logent pas toujours au même endroit. La prise en charge depuis un hôtel ou un chalet, le transfert vers le lieu de la fête puis le retour en fin de soirée constituent les trajets les plus fréquents. Décrivez-les séparément pour que chacun soit étudié.</p>
                            <p>Ces occasions demandent souvent de la souplesse sur les horaires de retour. Indiquez l’heure approximative de fin, les adresses de destination et le nombre de personnes concernées. Un retour tardif peut être demandé à l’avance, dans le cadre de la réservation ; il n’est pas automatique et doit être clairement mentionné. Les mariages, eux, disposent d’une organisation décrite sur leur page dédiée.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="eos-invites" aria-labelledby="eos-invites-title">
            <div class="container eos-invites-grid">
                <div class="eos-invites-copy">
                    <span class="section-kicker">ARRIVÉES ET RETOURS</span>
                    <h2 id="eos-invites-title">Le transport des invités, <em>préparé avec vous</em></h2>
                    <p>Les invités arrivent rarement tous au même moment. Certains atterrissent à Genève, d’autres arrivent en train ou en voiture, et beaucoup séjournent dans plusieurs hébergements de la vallée. Le transport invités événement consiste à relier ces points de départ au lieu de la fête, puis à organiser les retours en fonction de la fin de soirée. Plus les adresses et les horaires sont précis, plus les trajets peuvent être étudiés sérieusement.</p>
                    <p>Un transport événements Chamonix ne peut pas garantir plusieurs départs simultanés depuis des villages différents : le nombre de véhicules disponibles et le programme déterminent ce qui est réalisable. En revanche, un groupe peut être regroupé dans un même véhicule lorsque les adresses et les horaires le permettent. Décrivez chaque groupe séparément, avec son adresse, son heure et le nombre de passagers.</p>
                    <ul class="eos-invites-list">
                        <li><span class="eos-invites-dot" aria-hidden="true"></span><span>Aéroport, gare ou hébergement : préciser le point de rendez-vous exact</span></li>
                        <li><span class="eos-invites-dot" aria-hidden="true"></span><span>Nombre de passagers et de bagages pour chaque trajet</span></li>
                        <li><span class="eos-invites-dot" aria-hidden="true"></span><span>Heure d’arrivée souhaitée au lieu de l’événement</span></li>
                        <li><span class="eos-invites-dot" aria-hidden="true"></span><span>Retours demandés, y compris après la fin de soirée</span></li>
                    </ul>
                    <p class="eos-invites-note">Pour les arrivées par avion, les pages <a href="/transferts-aeroport/">transferts aéroport</a> et <a href="/transfert-geneve-chamonix/">transfert Genève–Chamonix</a> détaillent les points d’arrivée et les informations utiles à transmettre.</p>
                </div>
                <figure class="eos-invites-media">
                    <img src="<?= e(asset('images/transfert-invites-evenement-chamonix.webp')) ?>" alt="Illustration d’un transfert d’invités entre un hébergement et un lieu d’événement à Chamonix" width="491" height="329" loading="lazy" decoding="async">
                </figure>
            </div>
        </section>

        <section class="eos-feature" aria-labelledby="eos-feature-title">
            <div class="container eos-feature-grid">
                <div class="eos-feature-copy">
                    <span class="section-kicker">UN ITINÉRAIRE À CONSTRUIRE</span>
                    <h2 id="eos-feature-title">Préparer un itinéraire <em>au rythme de l’événement</em></h2>
                    <p>Les adresses, les horaires et le nombre de passagers déterminent la forme que prend votre demande. Un dîner de gala, une conférence de deux jours ou un anniversaire en chalet n’impliquent pas les mêmes trajets. C’est à ce stade qu’un transport événements Chamonix se construit réellement : en confrontant votre programme aux temps de trajet, aux accès et aux contraintes de stationnement.</p>
                    <p>En montagne, la météo et l’état des routes peuvent modifier le déroulement d’une soirée. Les véhicules sont équipés pour les conditions hivernales et l’itinéraire peut être adapté en fonction de la situation du jour. Les transferts sont assurés 24 heures sur 24 et 7 jours sur 7, sur réservation.</p>
                </div>
                <div class="eos-feature-panel">
                    <p class="eos-feature-panel-title">Ce qui structure votre demande</p>
                    <ul class="eos-feature-list">
                        <li><span class="eos-feature-dot" aria-hidden="true"></span><span>Programme détaillé et horaires souhaités pour chaque trajet</span></li>
                        <li><span class="eos-feature-dot" aria-hidden="true"></span><span>Adresses exactes et accès aux hôtels, chalets ou lieux de réception</span></li>
                        <li><span class="eos-feature-dot" aria-hidden="true"></span><span>Passagers, bagages et besoins particuliers signalés à l’avance</span></li>
                        <li><span class="eos-feature-dot" aria-hidden="true"></span><span>Retours tardifs étudiés dans le cadre de la réservation</span></li>
                    </ul>
                    <p class="eos-feature-panel-note">Le tarif est fixé après confirmation de la réservation, en fonction des trajets décrits. La langue du chauffeur dépend de la personne assignée à votre demande, et les conditions de modification ou d’annulation dépendent de la réservation confirmée.</p>
                </div>
            </div>
        </section>

        <section id="preparer-evenement" class="eos-booking" aria-labelledby="eos-booking-title">
            <div class="container">
                <div class="eos-booking-grid">
                    <div class="eos-booking-head">
                        <span class="section-kicker">AVANT DE RÉSERVER</span>
                        <h2 id="eos-booking-title">Préparer votre demande <em>de transport</em></h2>
                        <p>Quatre informations suffisent pour décrire votre événement. Plus elles sont précises, plus l’organisation des trajets peut être étudiée clairement.</p>
                        <figure class="eos-booking-media">
                            <img src="<?= e(asset('images/organisation-transport-evenement.webp')) ?>" alt="Illustration de la préparation d’un itinéraire de transport pour un événement dans les Alpes" width="488" height="329" loading="lazy" decoding="async">
                        </figure>
                        <p class="eos-visual-note">Visuel illustratif.</p>
                    </div>
                    <div class="eos-prepare-grid">
                    <article class="eos-prepare-card">
                        <span class="eos-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <h3>Date et horaires</h3>
                        <p>Indiquez la date de l’événement, l’heure de début, les temps forts et l’heure de fin prévue. Précisez les trajets souhaités à l’arrivée, pendant la journée et pour le retour.</p>
                    </article>
                    <article class="eos-prepare-card">
                        <span class="eos-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Lieux de prise en charge</h3>
                        <p>Communiquez l’adresse exacte de chaque point de départ : hôtel, chalet, résidence, aéroport ou gare. Ajoutez un repère si l’accès est difficile à trouver ou soumis à des restrictions.</p>
                    </article>
                    <article class="eos-prepare-card">
                        <span class="eos-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="1.6"/><circle cx="8.5" cy="7" r="3" stroke="currentColor" stroke-width="1.6"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Passagers et bagages</h3>
                        <p>Précisez le nombre de personnes par trajet, les valises, le matériel professionnel ou les objets volumineux. Ces éléments permettent de comparer les capacités des véhicules.</p>
                    </article>
                    <article class="eos-prepare-card">
                        <span class="eos-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 3v18M3 12h18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Besoins particuliers</h3>
                        <p>Signalez un siège enfant, un besoin d’aide à la montée ou un équipement spécifique. La réponse dépend du véhicule retenu et des conditions de votre réservation.</p>
                    </article>
                </div>
                <div class="eos-booking-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        PRÉPARER MA DEMANDE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <p class="eos-booking-note">L’envoi d’une demande ne vaut pas confirmation automatique de disponibilité. Les trajets sont étudiés, puis le tarif est fixé après confirmation de la réservation.</p>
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

        <section class="eos-faq" aria-labelledby="eos-faq-title">
            <div class="container eos-faq-grid">
                <div class="eos-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="eos-faq-title">Questions fréquentes sur <em>le transport d’événements</em></h2>
                    <p>Des réponses pour préparer les déplacements des invités, les transferts depuis les hôtels et les retours après un événement à Chamonix.</p>
                </div>
                <div class="eos-faq-list">
                    <details class="eos-faq-item">
                        <summary>Comment réserver un transport pour un événement à Chamonix ?</summary>
                        <p>Envoyez votre demande via la réservation en ligne en décrivant l’événement : date, adresses, horaires, nombre de passagers et bagages. La disponibilité est étudiée à partir de ces informations, puis le tarif est fixé après confirmation de la réservation.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Quels types d’événements peuvent faire l’objet d’une demande ?</summary>
                        <p>Les demandes concernent aussi bien les événements professionnels (séminaires, conférences, réunions d’entreprise) que les occasions privées : anniversaires, fêtes de famille, réceptions ou séjours d’invités. Les mariages disposent d’une page dédiée. Chaque programme est étudié séparément.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Peut-on organiser le transport d’invités depuis plusieurs hôtels ?</summary>
                        <p>Oui, plusieurs hébergements peuvent être décrits dans la même demande. Indiquez chaque hôtel, chalet ou résidence avec le nombre de personnes concernées. Les trajets sont ensuite étudiés selon les horaires et les disponibilités, sans garantie de véhicules simultanés.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Peut-on demander un transfert depuis l’aéroport ?</summary>
                        <p>Oui, un transfert peut être demandé depuis l’aéroport de Genève ou de Lyon vers un hôtel, un chalet ou le lieu de l’événement. Précisez le terminal, l’heure d’arrivée, le numéro de vol si vous le connaissez et le nombre de bagages.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Comment transmettre les horaires de l’événement ?</summary>
                        <p>Indiquez l’heure de début, les temps forts (accueil, dîner, discours) et l’heure de fin prévue, puis les moments où un trajet est nécessaire. Si le programme évolue, signalez-le suffisamment tôt pour permettre un ajustement.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Peut-on réserver un trajet retour après un événement ?</summary>
                        <p>Un retour peut être demandé sur réservation, y compris tard dans la soirée. Mentionnez l’heure approximative, les adresses de destination et le nombre de personnes. Ce retour n’est pas automatique : il doit être clairement indiqué pour être étudié.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Peut-on demander plusieurs véhicules ?</summary>
                        <p>Selon le nombre de passagers, les bagages et les adresses, plusieurs véhicules peuvent être nécessaires. Décrivez chaque groupe séparément. La réponse dépend du programme et des disponibilités confirmées ; aucun nombre de véhicules n’est garanti à l’avance.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Comment choisir un véhicule selon les passagers ?</summary>
                        <p>Comparez le nombre de passagers et de bagages avec les capacités indiquées pour chaque véhicule : 3 passagers et 2 bagages pour la Classe S, 8 et 8 pour le Trafic Van, 7 et 6 pour la Classe V. Le véhicule retenu dépend ensuite de la demande et des disponibilités.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Quand le prix du trajet est-il confirmé ?</summary>
                        <p>Le tarif est fixé après confirmation de la réservation, en fonction des trajets décrits. Une demande envoyée ne vaut pas confirmation automatique : elle permet d’étudier l’organisation et de préciser les conditions avant validation.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Les réservations sont-elles possibles pour des événements en hiver ?</summary>
                        <p>Oui, les transferts sont assurés 24 heures sur 24 et 7 jours sur 7, sur réservation. En montagne, la météo et l’état des routes peuvent influencer le déroulement : l’itinéraire peut être adapté et les véhicules sont équipés pour les conditions hivernales.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Peut-on modifier ou annuler une réservation ?</summary>
                        <p>Les conditions de modification et d’annulation dépendent de la réservation confirmée. Contactez Alpes Transport le plus tôt possible si le programme change, afin que les trajets et le véhicule prévu puissent être ajustés selon les conditions applicables.</p>
                    </details>
                    <details class="eos-faq-item">
                        <summary>Quelles informations faut-il transmettre avant la réservation ?</summary>
                        <p>La date, les adresses exactes de départ et d’arrivée, les horaires souhaités, le nombre de passagers, les bagages et les éventuels besoins particuliers. Pour un événement, précisez aussi le contexte et les retours prévus.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="eos-related" aria-labelledby="eos-related-title">
            <div class="container eos-related-inner">
                <div class="eos-related-head">
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="eos-related-title">Compléter votre <em>organisation</em></h2>
                    <p>Ces pages apportent des informations complémentaires sur les services et les arrivées dans la vallée, selon le contexte de votre événement.</p>
                </div>
                <div class="eos-related-links">
                    <a class="service-link" href="/chauffeur-prive-chamonix/">Chauffeur privé à Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/voyages-daffaires/">Voyages d’affaires <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-geneve-chamonix/">Transfert Genève–Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/voyages-pour-mariages-et-evenements/">Voyages pour mariages et événements <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta eos-final-cta" aria-labelledby="eos-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content eos-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="eos-final-cta-title">Préparer votre événement <em>à Chamonix</em></h2>
                <p>Transmettez la date, les adresses, les horaires, les passagers et les bagages de votre événement. Votre demande sera étudiée pour organiser les trajets des invités et les retours dans les meilleures conditions.</p>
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
