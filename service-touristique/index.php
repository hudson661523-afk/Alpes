<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Service touristique Chamonix | Transport privé dans les Alpes | Alpes Transport';
$pageDescription = 'Découvrez le service touristique Chamonix d’Alpes Transport : trajets privés sur réservation depuis la vallée de Chamonix, visites et sorties dans les Alpes.';
$canonical = 'https://alpestransport.fr/service-touristique/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-chamonix-alpine-tour.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-chamonix-alpine-tour.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Service touristique', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/service-touristique.css')) ?>">
</head>
<body class="page-service-touristique">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="st-hero" aria-labelledby="st-hero-title">
            <div class="st-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="st-hero-overlay" aria-hidden="true"></div>
            <div class="container st-hero-content">
                <nav class="st-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="st-breadcrumb-sep" aria-hidden="true">→</span> Service touristique</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>TOURISME &amp; TRAJETS PRIVÉS</p>
                <h1 class="st-hero-title" id="st-hero-title">Service touristique <em>Chamonix</em></h1>
                <p class="st-hero-lead">Depuis Chamonix-Mont-Blanc, Alpes Transport organise vos déplacements touristiques sur réservation : visites, sorties et trajets privés dans la vallée et dans les Alpes, selon le programme que vous souhaitez préparer.</p>
                <div class="hero-actions st-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                </div>
            </div>
        </section>

        <section class="st-intro" aria-labelledby="st-intro-title">
            <div class="container st-intro-grid">
                <div class="st-intro-copy">
                    <div class="st-intro-head">
                        <span class="section-kicker">DEPUIS CHAMONIX-MONT-BLANC</span>
                        <h2 id="st-intro-title">Un service touristique pensé pour vos trajets <em>dans les Alpes</em></h2>
                        <span class="st-rule" aria-hidden="true"></span>
                    </div>
                    <p>Le service touristique Chamonix proposé par Alpes Transport est destiné aux voyageurs qui souhaitent organiser leurs déplacements à leur rythme. Il s’adresse aussi bien aux personnes seules qu’aux couples, aux familles et aux groupes, pour des visites, des sorties ou des trajets entre différents lieux de la région.</p>
                    <p>Vous indiquez le point de départ, la destination souhaitée et les éventuelles étapes. Le transport privé est ensuite préparé sur réservation, sans programme imposé ni circuit prédéfini. Si votre projet dépasse une simple sortie locale, vous pouvez consulter nos pages de services et de destinations pour choisir la bonne entrée.</p>
                    <ul class="st-points" aria-label="Points clés">
                        <li><span class="st-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Trajets sur réservation</li>
                        <li><span class="st-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Visites et sorties</li>
                        <li><span class="st-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Itinéraire à préciser</li>
                    </ul>
                </div>
                <div class="st-intro-media">
                    <img src="<?= e(asset('images/alpes-hero-mountains.webp')) ?>" alt="Massifs alpins autour de Chamonix-Mont-Blanc" width="1672" height="941" loading="lazy" decoding="async">
                </div>
            </div>
        </section>

        <section class="st-journeys" id="st-journeys" aria-labelledby="st-journeys-title">
            <div class="container">
                <div class="st-section-head">
                    <span class="section-kicker">TYPES DE TRAJETS</span>
                    <h2 id="st-journeys-title">Des trajets privés selon vos envies de <em>découverte</em></h2>
                    <p>Le service touristique Chamonix peut accompagner différents besoins : une visite ponctuelle, une sortie dans la vallée ou une journée organisée autour de plusieurs lieux. Chaque demande est examinée selon l’itinéraire et les horaires indiqués.</p>
                </div>
                <div class="st-journeys-grid">
                    <article class="st-card">
                        <div class="st-card-media">
                            <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Paysage alpin de la vallée de Chamonix-Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="st-card-body">
                            <p class="st-card-label">Vallée</p>
                            <h3>Vallée et sites de Chamonix</h3>
                            <p>Prévoyez un trajet privé pour rejoindre un site que vous souhaitez visiter dans la vallée de Chamonix-Mont-Blanc, avec un point de départ et une destination définis selon votre demande.</p>
                        </div>
                    </article>
                    <article class="st-card">
                        <div class="st-card-media">
                            <img src="<?= e(asset('images/alpes-destination-megeve.webp')) ?>" alt="Village de montagne dans les Alpes" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="st-card-body">
                            <p class="st-card-label">Découverte</p>
                            <h3>Villages de montagne</h3>
                            <p>Si vous souhaitez vous rendre dans un village alpin ou en enchaîner plusieurs, indiquez les lieux envisagés. Le trajet est préparé comme un déplacement privé, sans visite guidée annoncée.</p>
                        </div>
                    </article>
                    <article class="st-card">
                        <div class="st-card-media">
                            <img src="<?= e(asset('images/alpes-hero-valley.webp')) ?>" alt="Route alpine et vallée pour une sortie privée sur réservation" width="1672" height="941" loading="lazy" decoding="async">
                        </div>
                        <div class="st-card-body">
                            <p class="st-card-label">Sorties</p>
                            <h3>Sorties et journées sur réservation</h3>
                            <p>Une sortie peut être organisée autour de votre programme : adresse de départ, étapes, horaires et lieu de fin de trajet. Aucun circuit fixe ni durée précise n’est imposé.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="st-areas" aria-labelledby="st-areas-title">
            <div class="container st-areas-grid">
                <div class="st-areas-copy">
                    <span class="section-kicker">ZONES &amp; ITINÉRAIRES</span>
                    <h2 id="st-areas-title">Découvrir Chamonix et les paysages alpins <em>à votre rythme</em></h2>
                    <p>Depuis Chamonix-Mont-Blanc, les déplacements touristiques peuvent concerner la vallée, ses environs immédiats et des trajets plus larges dans les Alpes. Vous restez libre de définir le lieu que vous souhaitez rejoindre et les arrêts à prévoir.</p>
                    <p>Lors de votre demande, précisez la destination et les étapes envisagées. Pour explorer les lieux desservis, consultez la page <a href="/destinations/">destinations desservies depuis Chamonix</a>. Si votre besoin relève avant tout d’un accompagnement privé, la page <a href="/service-de-chauffeur-prive/">service de chauffeur privé</a> présente les autres usages possibles.</p>
                    <a class="service-link" href="/nos-services/">Découvrir tous nos services <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
                <div class="st-areas-panel" aria-label="Éléments à préciser pour un trajet touristique">
                    <ul class="st-areas-list">
                        <li>
                            <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                            <div><h3>Vallée et environs</h3><p>Indiquez le secteur de Chamonix-Mont-Blanc ou des environs que vous souhaitez rejoindre.</p></div>
                        </li>
                        <li>
                            <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 19l5-9 4 6 2-3 7 6H3z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                            <div><h3>Sites et villages alpins</h3><p>Précisez les lieux à visiter ou les villages à traverser, sans programme imposé.</p></div>
                        </li>
                        <li>
                            <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h16m-4-4 4 4-4 4M20 12H4m4-4-4 4 4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                            <div><h3>Destinations à préciser</h3><p>Communiquez votre itinéraire pour préparer un trajet privé adapté à votre demande.</p></div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="st-prep" aria-labelledby="st-prep-title">
            <div class="container">
                <div class="st-section-head st-center">
                    <span class="section-kicker">PRÉPARER VOTRE TRAJET</span>
                    <h2 id="st-prep-title">Comment préparer votre <em>trajet touristique</em></h2>
                    <p>Pour organiser votre service touristique Chamonix, indiquez-nous quelques informations essentielles : le départ, l’horaire, les étapes prévues et le nombre de voyageurs.</p>
                </div>
                <div class="st-info-grid">
                    <article class="st-info-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Point de départ</h3>
                        <p>Précisez l’adresse exacte : hôtel, chalet, résidence, gare ou autre point de rendez-vous à Chamonix-Mont-Blanc ou dans les environs.</p>
                    </article>
                    <article class="st-info-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Date et horaire</h3>
                        <p>Indiquez la date, l’heure de prise en charge et l’horaire souhaité pour la fin du trajet si plusieurs arrêts sont prévus.</p>
                    </article>
                    <article class="st-info-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h16m-4-4 4 4-4 4M20 12H4m4-4-4 4 4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Étapes et destination</h3>
                        <p>Communiquez le lieu à rejoindre et les éventuelles étapes. Le trajet est préparé à partir des informations que vous transmettez.</p>
                    </article>
                    <article class="st-info-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 0 0-5 0M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Passagers et bagages</h3>
                        <p>Précisez le nombre de personnes et les bagages à prévoir afin de préparer le déplacement en conséquence.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="st-steps" aria-labelledby="st-steps-title">
            <div class="container st-steps-grid">
                <div class="st-steps-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="st-steps-title">Les informations à indiquer lors de votre <em>demande</em></h2>
                    <p>La demande peut être envoyée en ligne ou communiquée par téléphone. Indiquez les éléments utiles pour préparer votre trajet touristique ; la disponibilité est confirmée après étude de votre demande.</p>
                    <div class="st-steps-actions">
                        <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                            DEMANDER UNE RÉSERVATION
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                </div>
                <ol class="st-step-list">
                    <li><span class="st-step-num">01</span><div><h3>Décrivez votre projet</h3><p>Précisez le type de sortie envisagée : visite ponctuelle, déplacement entre deux lieux ou journée avec plusieurs étapes.</p></div></li>
                    <li><span class="st-step-num">02</span><div><h3>Indiquez le départ et l’horaire</h3><p>Communiquez l’adresse de prise en charge, la date et l’heure souhaitée pour commencer le trajet.</p></div></li>
                    <li><span class="st-step-num">03</span><div><h3>Précisez passagers et bagages</h3><p>Indiquez le nombre de voyageurs, les bagages et toute information utile à la préparation du déplacement.</p></div></li>
                    <li><span class="st-step-num">04</span><div><h3>Envoyez votre demande</h3><p>Utilisez la réservation en ligne ou contactez-nous par téléphone pour organiser votre trajet privé.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="st-why" aria-labelledby="st-why-title">
            <div class="container">
                <div class="st-section-head st-center">
                    <span class="section-kicker">ALPES TRANSPORT</span>
                    <h2 id="st-why-title">Pourquoi choisir Alpes Transport pour vos <em>déplacements touristiques ?</em></h2>
                </div>
                <div class="st-why-grid">
                    <article class="st-why-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Transport privé sur réservation</h3>
                        <p>Chaque trajet est préparé à l’avance à partir des informations transmises, sans programme imposé.</p>
                    </article>
                    <article class="st-why-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Parcours défini selon votre demande</h3>
                        <p>Vous indiquez la destination et les étapes souhaitées ; le déplacement est organisé en fonction de votre programme.</p>
                    </article>
                    <article class="st-why-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 19l5-9 4 6 2-3 7 6H3z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        <h3>Déplacements dans la région de Chamonix</h3>
                        <p>Les trajets peuvent concerner la vallée de Chamonix-Mont-Blanc et des déplacements touristiques dans les Alpes.</p>
                    </article>
                    <article class="st-why-card">
                        <span class="st-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Préparation du point de départ et des horaires</h3>
                        <p>L’adresse de prise en charge, l’heure et la fin du trajet sont clarifiées avant la confirmation de la réservation.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="st-related" aria-labelledby="st-related-title">
            <div class="container st-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="st-related-title">Poursuivre votre <em>préparation</em></h2>
                </div>
                <div class="st-related-links">
                    <a class="service-link" href="/nos-services/">Nos services <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-de-chauffeur-prive/">Service de chauffeur privé <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/destinations/">Destinations <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="st-faq" aria-labelledby="st-faq-title">
            <div class="container st-faq-grid">
                <div class="st-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="st-faq-title">Questions fréquentes sur le <em>service touristique</em></h2>
                </div>
                <div class="st-faq-list">
                    <details class="st-faq-item">
                        <summary>Qu’est-ce que le service touristique Chamonix ?</summary>
                        <p>C’est un transport privé organisé sur réservation depuis Chamonix-Mont-Blanc pour vos visites, sorties et déplacements touristiques dans la vallée et les Alpes.</p>
                    </details>
                    <details class="st-faq-item">
                        <summary>Quels types de trajets peuvent être organisés ?</summary>
                        <p>Vous pouvez demander un trajet pour visiter un site, rejoindre un village de montagne ou prévoir une sortie avec plusieurs étapes. Aucun circuit fixe ni accompagnement guidé n’est annoncé.</p>
                    </details>
                    <details class="st-faq-item">
                        <summary>Le service convient-il aux familles et aux groupes ?</summary>
                        <p>Oui. Le service peut être demandé par une personne seule, un couple, une famille ou un groupe. Indiquez le nombre de voyageurs et les bagages lors de la demande.</p>
                    </details>
                    <details class="st-faq-item">
                        <summary>Comment réserver un trajet touristique ?</summary>
                        <p>Vous pouvez envoyer une demande via la réservation en ligne ou nous contacter par téléphone en précisant le départ, l’horaire, la destination et les passagers.</p>
                    </details>
                    <details class="st-faq-item">
                        <summary>Quelles zones sont desservies ?</summary>
                        <p>Les trajets peuvent concerner la vallée de Chamonix-Mont-Blanc et des déplacements dans les Alpes. Pour identifier une destination, consultez la page dédiée aux destinations desservies.</p>
                    </details>
                    <details class="st-faq-item">
                        <summary>Le service comprend-il un accompagnement guidé ?</summary>
                        <p>Non. Cette page présente un service de transport privé. Si vous souhaitez prévoir des arrêts ou un programme, indiquez-le dans votre demande ; aucun service de guide n’est annoncé.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta st-final-cta" aria-labelledby="st-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content st-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="st-final-cta-title">Préparer votre prochain trajet <em>dans les Alpes</em></h2>
                <p>Communiquez votre point de départ, la date, les lieux à rejoindre et le nombre de passagers. Alpes Transport préparera votre déplacement privé sur la base de ces informations.</p>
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
