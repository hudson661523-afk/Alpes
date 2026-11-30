<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Chauffeur privé à Chamonix | Trajets locaux sur réservation | Alpes Transport';
$pageDescription = 'Un chauffeur privé à Chamonix pour vos trajets locaux, vos rendez-vous et vos déplacements dans les Alpes. Indiquez votre itinéraire et envoyez votre demande en ligne ou par téléphone.';
$canonical = 'https://alpestransport.fr/chauffeur-prive-chamonix/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-private-chauffeur.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-private-chauffeur.webp');
$activeNav = 'services';

$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $pageDescription,
            'inLanguage' => 'fr-FR',
        ],
        [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical . '#breadcrumb',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Chauffeur privé à Chamonix', 'item' => $canonical],
            ],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <!-- This page uses a page-specific head to avoid emitting unsupported LocalBusiness/Offer schema from the shared head. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#15191C">
    <meta name="format-detection" content="telephone=no">

    <!-- Staging must remain hidden from search engines. Production SEO is untouched. -->
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="googlebot" content="noindex, nofollow, noarchive">

    <title><?= e($pageTitle) ?></title>
    <link rel="canonical" href="<?= e($canonical) ?>">

    <meta property="og:locale" content="fr_FR">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e($config['site_name']) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:alt" content="<?= e($pageTitle) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('images/favicon-32.png')) ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e(asset('images/favicon-180.png')) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="<?= e($preloadImage) ?>" fetchpriority="high">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="<?= e(asset('js/location-providers.js')) ?>" defer></script>
    <script src="<?= e(asset('js/location-autocomplete.js')) ?>" defer></script>
    <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body class="page-chauffeur-prive-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="cpc-hero" aria-labelledby="cpc-hero-title">
            <div class="cpc-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-private-chauffeur.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="cpc-hero-overlay" aria-hidden="true"></div>
            <div class="container cpc-hero-content">
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>CHAMONIX-MONT-BLANC</p>
                <h1 class="cpc-hero-title" id="cpc-hero-title">Chauffeur privé à Chamonix pour vos trajets sur réservation</h1>
                <p class="cpc-hero-lead">Alpes Transport organise vos déplacements locaux au départ de Chamonix-Mont-Blanc : trajets entre hôtels, chalets et points de rendez-vous, rendez-vous et sorties dans la vallée. Indiquez votre itinéraire, votre horaire et vos bagages ; la demande est étudiée selon ces informations. Indiquez aussi le point de rendez-vous et les arrêts prévus.</p>
                <div class="hero-actions cpc-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                </div>
            </div>
        </section>

        <section class="cpc-intro" aria-labelledby="cpc-intro-title">
            <div class="container cpc-intro-grid">
                <div class="cpc-intro-copy">
                    <div class="cpc-intro-head">
                        <span class="section-kicker">SERVICE LOCAL</span>
                        <h2 id="cpc-intro-title">Un service local pensé pour vos déplacements</h2>
                        <span class="cpc-rule" aria-hidden="true"></span>
                    </div>
                    <p>Un chauffeur privé à Chamonix est organisé sur réservation, à partir d’une adresse de prise en charge, d’une destination et d’un horaire communiqués par le passager. Ce service concerne les trajets locaux dans la vallée de Chamonix-Mont-Blanc, entre hôtels, chalets, gares et points de rendez-vous.</p>
                    <p>Vous précisez aussi le nombre de passagers et les bagages à prévoir. Ces éléments permettent de préparer le déplacement sans itinéraire imposé ; la disponibilité est confirmée après étude de votre demande.</p>
                    <p>Vous choisissez le point de départ, l’arrivée et les étapes, sans horaire collectif.</p>
                    <ul class="cpc-points" aria-label="Points clés">
                        <li><span class="cpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Trajets sur réservation</li>
                        <li><span class="cpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Départ et arrivée définis</li>
                        <li><span class="cpc-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Passagers et bagages à indiquer</li>
                    </ul>
                </div>
                <div class="cpc-intro-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc et paysage alpin" width="1448" height="1086" loading="lazy" decoding="async">
                </div>
            </div>
        </section>

        <section class="cpc-journeys" id="cpc-journeys" aria-labelledby="cpc-journeys-title">
            <div class="container">
                <div class="cpc-section-head">
                    <span class="section-kicker">USAGES LOCAUX</span>
                    <h2 id="cpc-journeys-title">Quand réserver un chauffeur privé à Chamonix ?</h2>
                    <p>Selon votre programme, la demande peut concerner un trajet dans la vallée, un rendez-vous professionnel ou une sortie avec des arrêts précis. Précisez le départ, l’arrivée, les lieux intermédiaires et l’horaire souhaité.</p>
                </div>
                <div class="cpc-journeys-grid">
                    <article class="cpc-card">
                        <div class="cpc-card-media">
                            <img src="<?= e(asset('images/alpes-hero-valley.webp')) ?>" alt="Route alpine dans la vallée de Chamonix-Mont-Blanc" width="1672" height="941" loading="lazy" decoding="async">
                        </div>
                        <div class="cpc-card-body">
                            <p class="cpc-card-label">Vallée</p>
                            <h3>Trajets dans la vallée de Chamonix</h3>
                            <p>Rejoignez Chamonix, Argentière ou Les Houches depuis un hôtel, un chalet ou un point de rendez-vous. Indiquez le départ, l’arrivée, les éventuelles étapes et l’horaire souhaité.</p>
                        </div>
                    </article>
                    <article class="cpc-card">
                        <div class="cpc-card-media">
                            <img src="<?= e(asset('images/alpes-voyages-daffaires.webp')) ?>" alt="Déplacement professionnel organisé en transport privé" width="1672" height="941" loading="lazy" decoding="async">
                        </div>
                        <div class="cpc-card-body">
                            <p class="cpc-card-label">Professionnel</p>
                            <h3>Rendez-vous et déplacements professionnels</h3>
                            <p>Pour un rendez-vous, une réunion ou une visite de site, communiquez l’adresse, l’horaire et le nom du contact sur place. La page <a href="/voyages-daffaires/">voyages d’affaires</a> détaille ce contexte.</p>
                        </div>
                    </article>
                    <article class="cpc-card">
                        <div class="cpc-card-media">
                            <img src="<?= e(asset('images/alpes-evenements-occasions-speciales.webp')) ?>" alt="Transport privé pour une occasion particulière dans les Alpes" width="1672" height="941" loading="lazy" decoding="async">
                        </div>
                        <div class="cpc-card-body">
                            <p class="cpc-card-label">Sorties</p>
                            <h3>Sorties et occasions particulières</h3>
                            <p>Pour une sortie entre amis, un événement ou un dîner, précisez les lieux, les horaires et le nombre de personnes concernées. Le trajet reste privé et organisé sur demande ; le <a href="/service-touristique/">service touristique</a> présente d’autres usages.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="cpc-prep" aria-labelledby="cpc-prep-title">
            <div class="container">
                <div class="cpc-section-head cpc-center">
                    <span class="section-kicker">PRÉPARER VOTRE DEMANDE</span>
                    <h2 id="cpc-prep-title">Les informations à indiquer dans votre demande</h2>
                    <p>Quelques éléments suffisent pour préparer un trajet privé clair et adapté à votre programme, y compris un repère de rendez-vous ou une contrainte d’horaire.</p>
                </div>
                <div class="cpc-info-grid" aria-label="Informations à préparer">
                    <article class="cpc-info-card">
                        <span class="cpc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Adresse de départ</h3>
                        <p>Indiquez l’adresse exacte : hôtel, chalet, gare, résidence ou autre point de rendez-vous à Chamonix-Mont-Blanc ou dans les environs.</p>
                    </article>
                    <article class="cpc-info-card">
                        <span class="cpc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Date et horaire</h3>
                        <p>Précisez la date et l’heure de prise en charge souhaitée ; ajoutez les horaires des étapes si le trajet en comporte.</p>
                    </article>
                    <article class="cpc-info-card">
                        <span class="cpc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h16m-4-4 4 4-4 4M20 12H4m4-4-4 4 4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Destination et arrêts</h3>
                        <p>Communiquez le lieu à rejoindre et les arrêts prévus. Le trajet est préparé à partir de ces informations, sans circuit imposé.</p>
                    </article>
                    <article class="cpc-info-card">
                        <span class="cpc-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 0 0-5 0M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Passagers et bagages</h3>
                        <p>Indiquez le nombre de personnes et les bagages à prévoir afin de préparer le déplacement en conséquence. Signalez les effets volumineux.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="cpc-connections" aria-labelledby="cpc-connections-title">
            <div class="container cpc-connections-grid">
                <div class="cpc-connections-copy">
                    <span class="section-kicker">ZONES &amp; CONNEXIONS</span>
                    <h2 id="cpc-connections-title">Des trajets depuis Chamonix vers les Alpes</h2>
                    <p>La demande peut concerner des trajets courts dans la vallée, vers Argentière ou Les Houches, ou des déplacements plus larges vers Megève, Courmayeur, Annecy, Turin, Milan ou Zurich, selon l’itinéraire indiqué.</p>
                    <p>Un trajet local reste dans la vallée ; un transfert aéroport suit une correspondance de vol. Les pages <a href="/transfert-geneve-chamonix/">Genève</a>, <a href="/transfert-lyon-chamonix/">Lyon</a> et <a href="/transfert-milan-chamonix/">Milan</a> décrivent ces liaisons.</p>
                    <p>Pour un trajet lié à un aéroport, la page <a href="/transferts-aeroport/">transferts aéroport</a> présente cette entrée spécifique. Vous pouvez aussi consulter les <a href="/destinations/">destinations desservies depuis Chamonix</a> pour situer votre trajet.</p>
                    <a class="service-link" href="/nos-services/">Découvrir tous nos services <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
                <div class="cpc-connections-cards">
                    <article class="cpc-connection-card">
                        <div class="cpc-connection-media">
                            <img src="<?= e(asset('images/alpes-destination-megeve.webp')) ?>" alt="Village alpin de Megève dans les Alpes" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="cpc-connection-body">
                            <p class="cpc-connection-label">Destinations alpines</p>
                            <h3>Megève et les villages de montagne</h3>
                            <p>Indiquez la localité souhaitée et les arrêts éventuels ; le déplacement est préparé sur cette base.</p>
                        </div>
                    </article>
                    <article class="cpc-connection-card">
                        <div class="cpc-connection-media">
                            <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Véhicule de transport privé pour un transfert aéroport" width="1448" height="1086" loading="lazy" decoding="async">
                        </div>
                        <div class="cpc-connection-body">
                            <p class="cpc-connection-label">Connexion aéroport</p>
                            <h3>Transferts aéroport depuis Chamonix</h3>
                            <p>Pour un lien avec un aéroport, consultez la page <a href="/transfert-aeroport-chamonix/">transfert aéroport Chamonix</a>.</p>
                            <a class="service-link" href="/transfert-aeroport-chamonix/">Voir les liaisons <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="cpc-steps" aria-labelledby="cpc-steps-title">
            <div class="container cpc-steps-grid">
                <div class="cpc-steps-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="cpc-steps-title">Comment demander votre trajet</h2>
                    <p>La demande peut être envoyée en ligne ou communiquée par téléphone. Précisez les informations utiles ; la disponibilité est confirmée après étude de votre demande.</p>
                    <div class="cpc-steps-actions">
                        <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                            DEMANDER UNE RÉSERVATION
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">NOUS APPELER</a>
                    </div>
                </div>
                <ol class="cpc-step-list">
                    <li><span class="cpc-step-num">01</span><div><h3>Décrire le déplacement</h3><p>Indiquez s’il s’agit d’un trajet local, d’un rendez-vous ou d’une sortie, avec le départ, la destination et le motif.</p></div></li>
                    <li><span class="cpc-step-num">02</span><div><h3>Indiquer le lieu et l'horaire</h3><p>Communiquez l’adresse de prise en charge, la date et l’heure souhaitée. Ajoutez un repère si le point de rendez-vous est peu connu.</p></div></li>
                    <li><span class="cpc-step-num">03</span><div><h3>Préciser les passagers et les bagages</h3><p>Indiquez le nombre de voyageurs et les bagages à prévoir pour la préparation du déplacement.</p></div></li>
                    <li><span class="cpc-step-num">04</span><div><h3>Envoyer la demande</h3><p>Utilisez la réservation en ligne ou appelez-nous au numéro indiqué. La disponibilité est confirmée après étude de la demande.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="cpc-related" aria-labelledby="cpc-related-title">
            <div class="container cpc-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="cpc-related-title">Des services complémentaires pour vos déplacements</h2>
                </div>
                <div class="cpc-related-links">
                    <a class="service-link" href="/nos-services/">Nos services <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-de-chauffeur-prive/">Service de chauffeur privé <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/service-touristique/">Service touristique <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/voyages-daffaires/">Voyages d’affaires <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/destinations/">Destinations <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="cpc-faq" aria-labelledby="cpc-faq-title">
            <div class="container cpc-faq-grid">
                <div class="cpc-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="cpc-faq-title">Questions fréquentes sur le <em>service local</em></h2>
                </div>
                <div class="cpc-faq-list">
                    <details class="cpc-faq-item">
                        <summary>Qu’est-ce qu’un chauffeur privé à Chamonix ?</summary>
                        <p>C’est un transport privé organisé sur réservation entre un lieu de prise en charge et une destination définis dans la vallée. L’itinéraire, l’horaire, les passagers et les bagages sont indiqués dans la demande.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Pour quels trajets locaux peut-on réserver un chauffeur ?</summary>
                        <p>Vous pouvez demander un trajet entre un hôtel, un chalet, une gare ou un point de rendez-vous et un lieu de la vallée. Précisez le départ, l’arrivée et les arrêts prévus.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Quels secteurs de la vallée de Chamonix sont concernés ?</summary>
                        <p>Les demandes peuvent porter sur Chamonix-Mont-Blanc, Argentière, Les Houches et les hameaux environnants. Indiquez le village ou l’adresse exacte pour situer la prise en charge.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Peut-on demander un trajet vers une autre destination alpine ?</summary>
                        <p>Oui. Indiquez la destination alpine souhaitée dans votre demande ; l’itinéraire est étudié à partir de ces informations.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Comment organiser un transfert vers un aéroport ?</summary>
                        <p>Précisez l’aéroport, l’horaire de vol ou de rendez-vous et votre adresse de départ. Les pages dédiées aux transferts aéroport détaillent cette catégorie de trajet.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Quelles informations faut-il fournir lors de la réservation ?</summary>
                        <p>Indiquez l’adresse de départ, la date et l’heure souhaitées, la destination, les arrêts éventuels, le nombre de passagers et les bagages. Ajoutez les précisions utiles sur votre programme.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Comment indiquer le nombre de passagers et les bagages ?</summary>
                        <p>Écrivez le nombre de voyageurs et décrivez les bagages prévus, même si les quantités ne sont pas encore définitives. Ces éléments aident à préparer le trajet.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Peut-on préciser des skis ou des équipements volumineux ?</summary>
                        <p>Oui. Mentionnez skis, sacs volumineux ou autres équipements dans votre demande, avant la réservation.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Peut-on demander un aller simple ou un trajet avec plusieurs étapes ?</summary>
                        <p>Vous pouvez décrire un aller simple, un retour ou plusieurs étapes. Indiquez chaque adresse et l’ordre souhaité des arrêts ; la demande est étudiée sur cette base.</p>
                    </details>
                    <details class="cpc-faq-item">
                        <summary>Comment envoyer une demande et obtenir les informations de réservation ?</summary>
                        <p>Utilisez la réservation en ligne ou appelez le numéro indiqué. La disponibilité est confirmée après étude de votre demande.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta cpc-final-cta" aria-labelledby="cpc-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content cpc-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="cpc-final-cta-title">Préparer votre trajet local <em>depuis Chamonix</em></h2>
                <p>Un chauffeur privé à Chamonix peut être demandé pour un trajet local, un rendez-vous ou une sortie dans la vallée. Communiquez votre départ, votre destination, votre horaire et le nombre de passagers pour préparer votre demande.</p>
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
