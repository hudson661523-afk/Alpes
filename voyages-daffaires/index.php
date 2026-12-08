<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Voyages d’affaires Chamonix | Transport professionnel privé | Alpes Transport';
$pageDescription = 'Voyages d’affaires Chamonix avec Alpes Transport : trajets privés pour rendez-vous, réunions et transferts aéroport depuis la vallée de Chamonix.';
$canonical = 'https://alpestransport.fr/voyages-daffaires/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-voyages-daffaires.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-voyages-daffaires.webp');
$activeNav = 'services';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Voyages d’affaires', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/voyages-daffaires.css')) ?>">
</head>
<body class="page-voyages-daffaires">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="vda-hero" aria-labelledby="vda-hero-title">
            <div class="vda-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-voyages-daffaires.webp')) ?>" alt="" width="1672" height="941" fetchpriority="high" decoding="async">
            </div>
            <div class="vda-hero-overlay" aria-hidden="true"></div>
            <div class="container vda-hero-content">
                <nav class="vda-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="vda-breadcrumb-sep" aria-hidden="true">→</span> Voyages d’affaires</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>AFFAIRES &amp; TRAJETS PRIVÉS</p>
                <h1 class="vda-hero-title" id="vda-hero-title">Voyages d’affaires Chamonix</h1>
                <p class="vda-hero-lead">Alpes Transport organise vos voyages d’affaires Chamonix sur réservation, depuis la vallée de Chamonix et dans la région alpine. Un trajet privé, discret et organisé selon votre programme professionnel.</p>
                <div class="hero-actions vda-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                </div>
            </div>
        </section>

        <section class="vda-intro" aria-labelledby="vda-intro-title">
            <div class="container vda-intro-grid">
                <div class="vda-intro-copy">
                    <div class="vda-intro-head">
                        <span class="section-kicker">DEPUIS CHAMONIX-MONT-BLANC</span>
                        <h2 id="vda-intro-title">Un service de transport pensé pour vos <em>déplacements professionnels</em></h2>
                        <span class="vda-rule" aria-hidden="true"></span>
                    </div>
                    <p>Le service Voyages d’affaires Chamonix s’adresse aux professionnels, cadres, entreprises et délégations qui souhaitent organiser un trajet privé au départ de Chamonix-Mont-Blanc ou dans les Alpes.</p>
                    <p>Vous précisez le point de départ, l’horaire, la destination et les éventuelles étapes. Le transport est préparé sur réservation, dans le cadre d’un déplacement professionnel, sans programme imposé ni circuit prédéfini. Pour un <a href="/transferts-aeroport/">transfert vers l’aéroport</a>, la page dédiée aux transferts aéroport détaille cette entrée.</p>
                    <ul class="vda-points" aria-label="Points clés">
                        <li><span class="vda-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Trajets sur réservation</li>
                        <li><span class="vda-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Itinéraire à préciser</li>
                        <li><span class="vda-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Organisation discrète</li>
                    </ul>
                </div>
                <div class="vda-intro-media">
                    <img src="<?= e(asset('images/alpes-hero-mountains.webp')) ?>" alt="Massifs alpins autour de Chamonix-Mont-Blanc" width="1672" height="941" loading="lazy" decoding="async">
                </div>
            </div>
        </section>

        <section class="vda-journeys" id="vda-journeys" aria-labelledby="vda-journeys-title">
            <div class="container">
                <div class="vda-section-head">
                    <span class="section-kicker">TYPES DE DÉPLACEMENTS</span>
                    <h2 id="vda-journeys-title">Des trajets privés pour vos rendez-vous et vos <em>événements</em></h2>
                    <p>Les voyages d’affaires Chamonix peuvent concerner un déplacement professionnel, une réunion importante, un événement d’entreprise ou un transfert vers l’aéroport.</p>
                </div>
                <div class="vda-journeys-grid">
                    <article class="vda-card">
                        <div class="vda-card-media">
                            <img src="<?= e(asset('images/alpes-private-chauffeur.webp')) ?>" alt="Déplacement professionnel en chauffeur privé depuis Chamonix-Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="vda-card-body">
                            <p class="vda-card-label">Professionnel</p>
                            <h3>Rendez-vous et réunions</h3>
                            <p>Prévoyez un trajet privé pour rejoindre un rendez-vous ou une réunion à Chamonix-Mont-Blanc ou dans les Alpes. Communiquez l’adresse et l’horaire qui vous conviennent.</p>
                        </div>
                    </article>
                    <article class="vda-card">
                        <div class="vda-card-media">
                            <img src="<?= e(asset('images/alpes-chamonix-alpine-tour.webp')) ?>" alt="Route alpine dans la vallée de Chamonix-Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="vda-card-body">
                            <p class="vda-card-label">Entreprise</p>
                            <h3>Événements et délégations</h3>
                            <p>Pour un événement d’entreprise ou l’arrivée d’une délégation, indiquez les adresses, les horaires et les éventuels arrêts. Le déplacement est préparé sur réservation.</p>
                        </div>
                    </article>
                    <article class="vda-card">
                        <div class="vda-card-media">
                            <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Véhicule avec chauffeur pour un transfert aéroport au départ de Chamonix-Mont-Blanc" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="vda-card-body">
                            <p class="vda-card-label">Connexion</p>
                            <h3>Transferts aéroport</h3>
                            <p>Un transfert vers l’aéroport peut être organisé depuis Chamonix-Mont-Blanc. La page <a href="/transferts-aeroport/">transferts aéroport</a> présente les trajets dédiés à ce besoin.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="vda-prep" aria-labelledby="vda-prep-title">
            <div class="container">
                <div class="vda-section-head vda-center">
                    <span class="section-kicker">PRÉPARER VOTRE TRAJET</span>
                    <h2 id="vda-prep-title">Les informations utiles pour votre <em>déplacement professionnel</em></h2>
                    <p>Pour organiser votre trajet, indiquez-nous quelques informations essentielles : le départ, l’horaire, la destination, les passagers et les bagages.</p>
                </div>
                <div class="vda-info-grid" aria-label="Informations à préparer">
                    <article class="vda-info-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Point de départ</h3>
                        <p>Précisez l’adresse exacte : hôtel, chalet, bureau, résidence ou autre point de rendez-vous à Chamonix-Mont-Blanc ou dans les environs.</p>
                    </article>
                    <article class="vda-info-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Date et horaire</h3>
                        <p>Indiquez la date, l’heure de prise en charge et l’horaire souhaité pour la fin du trajet si plusieurs arrêts sont prévus.</p>
                    </article>
                    <article class="vda-info-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h16m-4-4 4 4-4 4M20 12H4m4-4-4 4 4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Destination et étapes</h3>
                        <p>Communiquez le lieu à rejoindre et les éventuelles étapes. Le trajet est préparé à partir des informations que vous transmettez.</p>
                    </article>
                    <article class="vda-info-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 0 0-5 0M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Passagers et bagages</h3>
                        <p>Précisez le nombre de personnes et les bagages à prévoir afin de préparer le déplacement en conséquence.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="vda-steps" aria-labelledby="vda-steps-title">
            <div class="container vda-steps-grid">
                <div class="vda-steps-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="vda-steps-title">Comment réserver votre <em>trajet professionnel</em></h2>
                    <p>La demande peut être envoyée en ligne ou communiquée par téléphone. Indiquez les éléments utiles pour préparer votre trajet ; la disponibilité est confirmée après étude de votre demande.</p>
                    <div class="vda-steps-actions">
                        <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                            DEMANDER UNE RÉSERVATION
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                </div>
                <ol class="vda-step-list">
                    <li><span class="vda-step-num">01</span><div><h3>Indiquez le besoin</h3><p>Précisez le type de déplacement : rendez-vous, réunion, événement d’entreprise ou transfert vers l’aéroport.</p></div></li>
                    <li><span class="vda-step-num">02</span><div><h3>Précisez le départ et l’horaire</h3><p>Communiquez l’adresse de prise en charge, la date et l’heure souhaitée pour commencer le trajet.</p></div></li>
                    <li><span class="vda-step-num">03</span><div><h3>Ajoutez passagers et bagages</h3><p>Indiquez le nombre de voyageurs, les bagages et toute information utile à la préparation du déplacement.</p></div></li>
                    <li><span class="vda-step-num">04</span><div><h3>Envoyez votre demande</h3><p>Utilisez la réservation en ligne ou contactez-nous par téléphone pour organiser votre trajet privé.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="vda-why" aria-labelledby="vda-why-title">
            <div class="container">
                <div class="vda-section-head vda-center">
                    <span class="section-kicker">ALPES TRANSPORT</span>
                    <h2 id="vda-why-title">Pourquoi choisir Alpes Transport pour vos <em>déplacements d’affaires ?</em></h2>
                </div>
                <div class="vda-why-grid">
                    <article class="vda-why-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Trajets privés sur réservation</h3>
                        <p>Chaque trajet est préparé à l’avance à partir des informations transmises.</p>
                    </article>
                    <article class="vda-why-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h16m-4-4 4 4-4 4M20 12H4m4-4-4 4 4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Itinéraire défini selon votre programme</h3>
                        <p>Vous indiquez le départ, la destination et les étapes éventuelles ; le déplacement est organisé en conséquence.</p>
                    </article>
                    <article class="vda-why-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 0 0-5 0M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Déplacements pour les entreprises</h3>
                        <p>Le service s’adresse aux professionnels, cadres, entreprises et délégations.</p>
                    </article>
                    <article class="vda-why-card">
                        <span class="vda-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Organisation discrète du trajet</h3>
                        <p>La demande est préparée dans le cadre d’un trajet privé, avec les informations utiles communiquées en amont.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="vda-related" aria-labelledby="vda-related-title">
            <div class="container vda-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="vda-related-title">Poursuivre votre <em>préparation</em></h2>
                </div>
                <div class="vda-related-links">
                    <a class="service-link" href="/nos-services/">Nos services <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-de-chauffeur-prive/">Service de chauffeur privé <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-touristique/">Service touristique <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/destinations/">Destinations <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="vda-faq" aria-labelledby="vda-faq-title">
            <div class="container vda-faq-grid">
                <div class="vda-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="vda-faq-title">Questions fréquentes sur les <em>voyages d’affaires</em></h2>
                </div>
                <div class="vda-faq-list">
                    <details class="vda-faq-item">
                        <summary>Qu’est-ce que le service Voyages d’affaires Chamonix ?</summary>
                        <p>C’est un transport privé organisé sur réservation depuis Chamonix-Mont-Blanc pour les déplacements professionnels, les réunions et les transferts liés à votre activité.</p>
                    </details>
                    <details class="vda-faq-item">
                        <summary>Quels déplacements professionnels peuvent être organisés ?</summary>
                        <p>Vous pouvez demander un trajet pour un déplacement professionnel, une réunion importante, un événement d’entreprise ou un transfert vers l’aéroport.</p>
                    </details>
                    <details class="vda-faq-item">
                        <summary>Le service convient-il aux entreprises et aux délégations ?</summary>
                        <p>Oui. Le service peut être demandé par un professionnel, un cadre, une entreprise ou une délégation. Indiquez le nombre de passagers et l’itinéraire lors de la demande.</p>
                    </details>
                    <details class="vda-faq-item">
                        <summary>Comment réserver un trajet professionnel ?</summary>
                        <p>Vous pouvez envoyer une demande via la réservation en ligne ou nous contacter par téléphone en précisant le départ, l’horaire, la destination et les passagers.</p>
                    </details>
                    <details class="vda-faq-item">
                        <summary>Quelles zones peuvent être concernées ?</summary>
                        <p>Les trajets peuvent concerner la vallée de Chamonix-Mont-Blanc et la région alpine. Pour un transfert vers l’aéroport, consultez la page dédiée aux transferts aéroport.</p>
                    </details>
                    <details class="vda-faq-item">
                        <summary>Faut-il indiquer les passagers et les bagages ?</summary>
                        <p>Oui. Précisez le nombre de personnes et les bagages à prévoir afin de préparer le déplacement en conséquence.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta vda-final-cta" aria-labelledby="vda-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content vda-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="vda-final-cta-title">Préparer votre prochain déplacement <em>professionnel</em></h2>
                <p>Communiquez votre point de départ, la date, la destination et le nombre de passagers. Alpes Transport préparera votre trajet privé sur la base de ces informations.</p>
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
