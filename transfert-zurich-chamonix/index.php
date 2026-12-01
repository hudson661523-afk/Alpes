<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Transfert Zurich Chamonix | Chauffeur privé | Alpes Transport';
$pageDescription = 'Transfert Zurich Chamonix : indiquez votre départ à Zurich, votre destination dans la vallée et vos bagages. Retour Chamonix Zurich sur demande.';
$canonical = 'https://alpestransport.fr/transfert-zurich-chamonix/';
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
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Transfert Zurich Chamonix', 'item' => $canonical],
        ],
    ],
];
?>
<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-transfert-zurich-chamonix">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="tzr-hero" aria-labelledby="tzr-hero-title">
            <div class="tzr-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="" width="1448" height="1086" fetchpriority="high" decoding="async">
            </div>
            <div class="tzr-hero-overlay" aria-hidden="true"></div>
            <div class="container tzr-hero-content">
                <nav class="tzr-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="tzr-breadcrumb-sep" aria-hidden="true">→</span> Transfert Zurich Chamonix</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>ZURICH – CHAMONIX-MONT-BLANC</p>
                <h1 class="tzr-hero-title" id="tzr-hero-title">Transfert Zurich <em>Chamonix</em> : trajet privé sur réservation</h1>
                <p class="tzr-hero-lead">Demandez votre transfert Zurich Chamonix avec Alpes Transport : indiquez un départ à l’aéroport de Zurich (Kloten / ZRH), en centre-ville ou à la gare centrale, puis votre adresse d’arrivée dans la vallée. Nous assurons le suivi des vols pour les pickups à l’aéroport et adaptons la prise en charge en cas de retard. Précisez la date, l’horaire, les passagers et les bagages ; la disponibilité est étudiée à partir de votre demande. Le tarif de votre transfert est fixé lors de la confirmation de votre réservation.</p>
                <div class="hero-actions tzr-hero-actions">
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#trajet-zurich-chamonix">
                        DÉCOUVRIR LE TRAJET
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <section class="tzr-intro" id="trajet-zurich-chamonix" aria-labelledby="tzr-intro-title">
            <div class="container tzr-intro-grid">
                <div class="tzr-intro-head">
                    <span class="section-kicker">ENTRE ZURICH ET LA HAUTE-SAVOIE</span>
                    <h2 id="tzr-intro-title">Votre trajet entre Zurich et <em>Chamonix-Mont-Blanc</em></h2>
                    <span class="tzr-rule" aria-hidden="true"></span>
                </div>
                <div class="tzr-intro-copy">
                    <p>Un transfert Zurich Chamonix est organisé sur réservation entre la Suisse et la France. Vous décrivez votre point de départ à Zurich, votre adresse d’arrivée dans la vallée de Chamonix-Mont-Blanc, la date, l’heure souhaitée, le nombre de voyageurs et les bagages à prévoir. Ces informations permettent d’étudier la demande avant de confirmer la disponibilité.</p>
                    <p>Le trajet peut être demandé dans les deux sens : depuis Zurich vers Chamonix, ou sous forme de transfert Chamonix Zurich pour le retour. Il peut s’agir d’un départ d’avion, d’un séjour en ville, d’une arrivée par train ou d’un retour vers un hébergement alpin. Chaque itinéraire reste défini par votre demande, sans parcours collectif imposé.</p>
                    <p>Un chauffeur privé Zurich Chamonix est demandé avec les informations que vous transmettez : point de rendez-vous, destination, horaire, voyageurs et effets personnels. Si plusieurs personnes voyagent ensemble ou si votre groupe arrive par des vols différents, décrivez chaque arrivée. Cette préparation évite les approximations sur le point de prise en charge et permet d’étudier le trajet dans sa réalité, y compris les éventuelles étapes que vous souhaitez ajouter.</p>
                    <img src="<?= e(asset('images/alpes-hero-mountains.webp')) ?>" alt="Vues alpines suisses vers Chamonix-Mont-Blanc" class="tzr-intro-image" width="800" height="600" loading="lazy" decoding="async" style="border-radius:16px;object-fit:cover;float:right;margin:0 0 20px 24px;max-width:100%;height:auto;">
                    <ul class="tzr-points" aria-label="Points clés du transfert">
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Trajet privé sur réservation</li>
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Départ et arrivée précisés</li>
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Aller simple ou retour organiser</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="tzr-departures" aria-labelledby="tzr-departures-title">
            <div class="container">
                <div class="tzr-section-head">
                    <span class="section-kicker">POINTS DE DÉPART</span>
                    <h2 id="tzr-departures-title">Organiser votre départ <em>depuis Zurich</em></h2>
                    <p>Précisez le lieu exact de prise en charge. L’aéroport, le centre-ville et la gare centrale sont des points distincts : les distinguer évite toute confusion lors de la préparation du trajet.</p>
                </div>
                <div class="tzr-departure-grid">
                    <article class="tzr-departure-card">
                        <span class="tzr-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                        <p class="tzr-card-label">Aéroport · ZRH</p>
                        <h3>Depuis l’aéroport de Zurich (Kloten / ZRH)</h3>
                        <p>Pour un départ depuis Kloten, indiquez le terminal, l’heure d’arrivée et les informations de vol utiles. Le site officiel de l’<a href="https://www.flughafen-zuerich.ch/en/passengers" target="_blank" rel="noopener noreferrer">aéroport de Zurich</a> présente les zones passagers et les services d’arrivée. Consultez aussi sa page sur les <a href="https://www.flughafen-zuerich.ch/en/passengers/practical/parking-and-transport/train-tram-and-bus" target="_blank" rel="noopener noreferrer">liaisons train, tram et bus</a> si vous devez distinguer l’aéroport de la gare centrale.</p>
                        <p>Alpes Transport assure le suivi des vols pour les pickups à l’aéroport de Zurich et peut adapter l’organisation de la prise en charge en cas de retard. Communiquez votre numéro de vol lors de la réservation afin de faciliter le suivi de votre arrivée.</p>
                        <p>Lors d’un changement d’horaire, communiquez la nouvelle information dès que possible. L’organisation est alors étudiée avec les éléments mis à jour.</p>
                    </article>
                    <article class="tzr-departure-card">
                        <span class="tzr-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        <p class="tzr-card-label">Ville</p>
                        <h3>Depuis Zurich centre</h3>
                        <p>Depuis un hôtel, un bureau ou une résidence zurichoise, communiquez l’adresse complète et l’heure de rendez-vous. Si votre programme comporte plusieurs adresses en ville, précisez laquelle correspond à la prise en charge. La sortie d’agglomération peut varier selon l’heure et la circulation : transmettez votre horaire plutôt qu’une estimation vague.</p>
                        <p>Pour un départ le matin ou en fin de journée, précisez si le rendez-vous doit avoir lieu devant l’établissement ou à un autre point accessible. Les grands hôtels disposent parfois de plusieurs entrées ; un repère simple aide à situer le véhicule sans ambiguïté.</p>
                    </article>
                    <article class="tzr-departure-card">
                        <span class="tzr-card-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 19V8l8-4 8 4v11M4 19h16M8 19v-6h8v6M8 9h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                        <p class="tzr-card-label">Gare</p>
                        <h3>Depuis la gare centrale de Zurich</h3>
                        <p>Si vous arrivez par train, indiquez « gare centrale de Zurich » et non « aéroport ». Ajoutez l’heure d’arrivée, le numéro de train si vous le connaissez et un repère de rendez-vous. La gare centrale se trouve en ville : l’aéroport officiel décrit des liaisons ferroviaires régulières entre les deux points, mais il convient de choisir clairement votre point de départ.</p>
                        <p>Si vous poursuivez en train depuis l’aéroport avant de rejoindre la gare centrale, indiquez cette étape dans votre message. Elle n’est pas incluse dans la demande de transfert routier sauf si vous la décrivez explicitement comme partie de votre programme.</p>
                    </article>
                </div>
            </div>
        </section>

<!-- Image-supported pickup context -->
<div class="tzr-pickup-context" style="margin:32px 0;background:var(--tzr-cream);border-radius:16px;overflow:hidden;">
    <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Zurich Airport and city pickup context" style="width:100%;height:auto;display:block;object-fit:cover;border-radius:16px;">
    <div style="padding:24px;max-width:800px;margin:auto;">
        <p style="color:var(--charcoal);font-family:var(--font-sans);font-size:15px;line-height:1.8;">
            <strong>Prise en charge à l'aéroport de Zurich (ZRH) :</strong> Nous assurons le suivi des vols et adaptons la prise en charge en cas de retard. <br>
            <strong>Prise en charge en ville :</strong> Disponible depuis Zurich centre (HB) et hôtels privés. <br>
            <strong>Conditions :</strong> Temps d'attente, inclusion des péages et stationnement, langues du chauffeur et véhicule adapté sur demande dépendent des conditions spécifiques de votre réservation.
        </p>
    </div>
</div>

        <section class="tzr-crossborder" aria-labelledby="tzr-crossborder-title">
            <div class="container">
                <div class="tzr-section-head tzr-center">
                    <span class="section-kicker">SUISSE – FRANCE</span>
                    <h2 id="tzr-crossborder-title">Comprendre le trajet entre la Suisse et <em>Chamonix</em></h2>
                    <p>Ce déplacement traverse la Suisse d’est en ouest avant d’entrer en France. Sa préparation dépend de l’itinéraire, des conditions de route et des documents de voyage des passagers.</p>
                </div>
                <div class="tzr-practical-grid">
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3 4 6v5c0 5 3.4 8.6 8 10 4.6-1.4 8-5 8-10V6l-8-3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Un trajet transfrontalier</h3>
                        <p>La Suisse et la France font partie de l’espace Schengen. Selon la <a href="https://home-affairs.ec.europa.eu/policies/schengen/schengen-area/temporary-reintroduction-border-control_en" target="_blank" rel="noopener noreferrer">Commission européenne</a>, des contrôles peuvent être temporairement réintroduits aux frontières. Aucun passage sans contrôle n’est annoncé.</p>
                        <p>Selon les dispositions en vigueur, prévoyez le temps nécessaire pour présenter vos documents. Le transfert reste organisé selon votre horaire, mais le déroulement du passage de frontière ne dépend pas de la réservation.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 18h16M6 18 9 6h6l3 12M9 11h6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <h3>Les axes alpins possibles</h3>
                        <p>Le site officiel du tourisme de <a href="https://en.chamonix.com/plan-my-stay/usual-information-services/how-to-get-here" target="_blank" rel="noopener noreferrer">Chamonix</a> décrit un accès depuis la Suisse par Martigny, le col de la Forclaz et le col des Montets. D’autres itinéraires peuvent être retenus selon la circulation, la saison et les conditions de circulation.</p>
                        <p>Le parcours définitif est étudié au moment du trajet, en tenant compte de l’état des routes alpines. Si vous souhaitez passer par une localité précise, indiquez-la comme étape volontaire : elle ne sera pas ajoutée sans accord.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Durée à vérifier</h3>
                        <p>La durée réelle dépend du parcours, du trafic, de la météo, d'éventuels contrôles et des arrêts demandés. Nous ne communiquons pas de durée fixe : indiquez votre horaire souhaité et laissez la demande être étudiée avec ces éléments.</p>
                        <p>Pour un vol, un train ou un rendez-vous professionnel, ajoutez la contrainte d'arrivée la plus importante. Une marge dans votre programme permet de faire face aux aléas de circulation sans transformer le transfert en succession d'étapes imposées.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M6 3h9l3 3v15H6V3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 9h6M9 13h6M9 17h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Documents à vérifier</h3>
                        <p>Avant le départ, vérifiez les règles applicables aux voyageurs, en particulier pour les mineurs et les documents d'identité. Les autorités suisses et françaises publient les informations de référence ; les conditions peuvent évoluer.</p>
                        <p>Gardez ces documents accessibles pendant le trajet plutôt que dans une valise en soute. Si vous voyagez avec des enfants ou des personnes accompagnées, précisez-le dans la demande afin d'organiser la prise en charge en conséquence.</p>
                    </article>
                    <!-- Supporting wide image for cross-border / winter section -->
                    <img src="<?= e(asset('images/alpes-airport-transfer.webp')) ?>" alt="Contexte prise en charge Zurich et trajet transfrontalier vers Chamonix" style="width:100%;height:auto;margin:32px 0;border-radius:16px;object-fit:cover;display:block;" loading="lazy" decoding="async">
                </div>
            </div>
        </section>

        <section class="tzr-arrival" aria-labelledby="tzr-arrival-title">
            <div class="container tzr-arrival-grid">
                <div class="tzr-arrival-media">
                    <img src="<?= e(asset('images/alpes-destination-vallee-chamonix.webp')) ?>" alt="Vallée de Chamonix-Mont-Blanc et paysage alpin" width="1448" height="1086" loading="lazy" decoding="async">
                </div>
                <div class="tzr-arrival-copy">
                    <span class="section-kicker">ARRIVÉE DANS LA VALLÉE</span>
                    <h2 id="tzr-arrival-title">Votre arrivée dans la <em>vallée de Chamonix</em></h2>
                    <p>Votre destination peut se trouver à Chamonix centre, aux Houches, à Servoz, à Argentière ou dans un hameau environnant. Indiquez le village, la rue et le type d’hébergement : chalet, hôtel ou résidence. Une adresse précise permet de situer le dépôt sur les derniers kilomètres de montagne.</p>
                    <p>Si votre séjour commence par le train, la gare de <a href="https://www.garesetconnexions.sncf/en/stations-services/chamonix-mont-blanc" target="_blank" rel="noopener noreferrer">Chamonix-Mont-Blanc</a> est référencée par la SNCF à 40 Place de la Gare. Précisez si vous souhaitez un dépôt à proximité ou une prise en charge en vallée pour un retour vers Zurich.</p>
                    <p>En hiver, l’accès aux hameaux peut être influencé par l’enneigement et les conditions de circulation. Mentionnez le nom du village et l’altitude approximative si votre hébergement se trouve hors du centre : ces détails aident à situer la dernière portion du trajet.</p>
                    <ul class="tzr-arrival-list">
                        <li>Chamonix-Mont-Blanc et ses quartiers</li>
                        <li>Les Houches, Servoz et Argentière</li>
                        <li>Hameaux et adresses de chalet à préciser</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="tzr-prepare" aria-labelledby="tzr-prepare-title">
            <div class="container">
                <div class="tzr-section-head tzr-center">
                    <span class="section-kicker">AVANT LA DEMANDE</span>
                    <h2 id="tzr-prepare-title">Préparer votre transfert Zurich Chamonix</h2>
                    <p>Quelques informations suffisent pour décrire votre trajet. Plus elles sont précises, plus l’organisation peut être étudiée clairement.</p>
                </div>
                <div class="tzr-prepare-grid">
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Adresse exacte</h3>
                        <p>Indiquez le point de départ à Zurich et l’adresse de dépôt dans la vallée. Ajoutez un repère si le lieu est difficile à situer ou si plusieurs établissements partagent le même nom.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Date et horaire</h3>
                        <p>Précisez la date de voyage et l’heure souhaitée. Pour un vol ou un train, ajoutez les informations de transport dont vous disposez, sans présumer d’une prise en charge automatiquement ajustée.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm8 1a2.5 2.5 0 1 0 0-5M3 19c0-2.8 2.2-5 5-5h2c2.8 0 5 2.2 5 5M16 14c1.7 0 3.3.8 4.3 2.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>Passagers et bagages</h3>
                        <p>Communiquez le nombre de voyageurs, le nombre de valises et les objets volumineux. Comparez ensuite les capacités indiquées pour chaque véhicule de la flotte.</p>
                    </article>
                    <article class="tzr-info-card">
                        <span class="tzr-info-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3v18M3 12h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                        <h3>Besoins particuliers</h3>
                        <p>Signalez un siège enfant, un équipement sportif ou un besoin d’aide à la montée à bord. La réponse adaptée est examinée après réception de votre demande et selon le véhicule retenu.</p>
<p>Notez que les conditions de prise en charge (temps d’attente, inclusion des péages et stationnement, langues du chauffeur, véhicule adapté sur demande) dépendent des conditions spécifiques de votre réservation.</p>
                    </article>
                </div>
                <p class="tzr-prepare-note">Après l’envoi, une demande peut nécessiter une précision sur le nombre de bagages, l’adresse de dépôt ou l’horaire. Répondez avec les éléments dont vous disposez : ils servent à préparer le trajet et à vérifier la disponibilité. Si votre programme change, signalez-le avant le départ plutôt que de supposer une modification tacite.</p>
            </div>
        </section>

        <section class="tzr-booking" aria-labelledby="tzr-booking-title">
            <div class="container tzr-booking-grid">
                <div class="tzr-booking-copy">
                    <span class="section-kicker">RÉSERVATION</span>
                    <h2 id="tzr-booking-title">Comment organiser votre <em>transfert ?</em></h2>
                    <p>Envoyez votre demande en ligne en décrivant votre trajet dans les deux sens si nécessaire. La disponibilité est confirmée après étude des informations transmises.</p>
                    <a class="btn btn-gold" href="https://alpestransport.fr/reserver-en-ligne/" target="_blank" rel="noopener noreferrer">
                        DEMANDER UNE RÉSERVATION
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
                <ol class="tzr-step-list">
                    <li><h3><span class="tzr-step-num">01</span> — Préciser votre point de départ</h3><p>Choisissez l’aéroport de Zurich (Kloten / ZRH), Zurich centre, la gare centrale ou une autre adresse exacte. Pour l’aéroport, précisez le terminal et l’heure d’arrivée ; pour la ville, indiquez la rue et le repère de rendez-vous.</p></li>
                    <li><h3><span class="tzr-step-num">02</span> — Indiquer votre destination et votre horaire</h3><p>Indiquez le village, l’adresse de dépôt, la date et l’heure souhaitée, ou décrivez le retour vers Zurich. Si une contrainte d’arrivée existe, mentionnez-la clairement plutôt qu’une simple estimation de durée.</p></li>
                    <li><h3><span class="tzr-step-num">03</span> — Ajouter les passagers et les bagages</h3><p>Précisez les voyageurs, les valises, les équipements sportifs et les besoins particuliers à signaler. Le nombre de passagers et le volume des effets personnels permettent de comparer les capacités des véhicules.</p></li>
                    <li><h3><span class="tzr-step-num">04</span> — Envoyer votre demande</h3><p>Utilisez la réservation en ligne pour transmettre les informations et attendre la confirmation de disponibilité.</p></li>
                </ol>
            </div>
        </section>

        <section class="tzr-return" aria-labelledby="tzr-return-title">
            <div class="container tzr-return-grid">
                <div class="tzr-return-copy">
                    <span class="section-kicker">TRAJET RETOUR</span>
                    <h2 id="tzr-return-title">Transfert Chamonix Zurich : organiser le trajet retour</h2>
                    <p>Le transfert Chamonix Zurich se demande comme un départ ordinaire, mais dans le sens inverse. Indiquez l’adresse de prise en charge dans la vallée, la destination à Zurich — aéroport, centre-ville ou gare centrale — et l’horaire auquel vous souhaitez arriver.</p>
                    <p>Si votre vol ou votre train impose une heure précise, transmettez cette contrainte dès la demande. Pour un retour depuis un chalet ou un hôtel, précisez le nom de l’établissement et l’accès au véhicule. Aucun trajet n’est programmé en sens inverse sans demande explicite : le retour doit être décrit clairement.</p>
                    <p>Pour un retour depuis Les Houches, Servoz ou Argentière, indiquez le village et l’adresse exacte. Si vous partez d’un chalet, précisez si le véhicule peut accéder directement à l’établissement ou s’il doit stationner à un point de rendez-vous. Cette information est particulièrement utile en hiver, lorsque l’accès dépend des conditions locales.</p>
                </div>
                <div class="tzr-return-panel">
                    <p class="tzr-panel-kicker">POUR UN RETOUR CLAIREMENT DÉFINI</p>
                    <ul class="tzr-panel-list">
                        <li><span class="tzr-panel-dot" aria-hidden="true"></span><span>Adresse de prise en charge en vallée</span></li>
                        <li><span class="tzr-panel-dot" aria-hidden="true"></span><span>Destination zurichoise à préciser</span></li>
                        <li><span class="tzr-panel-dot" aria-hidden="true"></span><span>Date, horaire, passagers et bagages</span></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="tzr-why" aria-labelledby="tzr-why-title">
            <div class="container">
                <div class="tzr-section-head tzr-center">
                    <span class="section-kicker">ALPES TRANSPORT</span>
                    <h2 id="tzr-why-title">Pourquoi choisir Alpes Transport pour votre <em>demande ?</em></h2>
                    <p>Sur un axe aussi long, la qualité de la préparation compte autant que le véhicule. Voici les points que nous prenons en compte lors de l’étude de votre demande.</p>
                </div>
                <div class="tzr-why-grid">
                    <article class="tzr-why-card">
                        <h3>Un trajet défini par vous</h3>
                        <p>Le départ, l’arrivée et l’horaire sont indiqués dans votre demande. Vous décrivez votre voyage sans itinéraire collectif prédéfini.</p>
                    </article>
                    <article class="tzr-why-card">
                        <h3>Une longue distance à anticiper</h3>
                        <p>La traversée de la Suisse vers les Alpes françaises demande de tenir compte de la circulation, de la météo et des conditions saisonnières.</p>
                    </article>
                    <article class="tzr-why-card">
                        <h3>Des véhicules selon le besoin</h3>
                        <p>Les capacités passagers et bagages sont indiquées pour chaque modèle afin de comparer les options avant d’envoyer la demande.</p>
                    </article>
                    <article class="tzr-why-card">
                        <h3>Une information claire</h3>
                        <p>Vous savez quels éléments transmettre : adresses, horaire, voyageurs, bagages et informations de transport utiles.</p>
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

        <section class="tzr-faq" aria-labelledby="tzr-faq-title">
            <div class="container tzr-faq-grid">
                <div class="tzr-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="tzr-faq-title">Questions fréquentes sur le <em>transfert Zurich Chamonix</em></h2>
                    <p>Des réponses pour préparer un départ depuis Zurich, une arrivée dans la vallée ou un retour vers la Suisse.</p>
                </div>
                <div class="tzr-faq-list">
                    <details class="tzr-faq-item">
                        <summary>Quel point de départ dois-je indiquer à Zurich ?</summary>
                        <p>Indiquez l’aéroport de Zurich (Kloten / ZRH), Zurich centre, la gare centrale de Zurich ou une adresse précise. Ces points ne se confondent pas : précisez celui qui correspond réellement à votre voyage, avec l’heure et les informations de transport utiles.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>L’aéroport de Zurich et la gare centrale sont-ils au même endroit ?</summary>
                        <p>Non. L’aéroport se trouve à Kloten, tandis que la gare centrale est en ville. Le site officiel de l’aéroport présente les <a href="https://www.flughafen-zuerich.ch/en/passengers/practical/parking-and-transport/train-tram-and-bus" target="_blank" rel="noopener noreferrer">liaisons ferroviaires entre les deux</a>. Pour votre demande, choisissez clairement le point de prise en charge souhaité.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Quelles destinations puis-je indiquer dans la vallée de Chamonix ?</summary>
                        <p>Vous pouvez indiquer Chamonix centre, Les Houches, Servoz, Argentière ou un hameau. Ajoutez l’adresse complète, le nom de l’hébergement et un repère d’accès si le chalet, l’hôtel ou la résidence est difficile à situer sur les derniers kilomètres.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Puis-je demander un transfert Chamonix Zurich ?</summary>
                        <p>Oui. Le retour peut être demandé depuis la vallée vers Zurich, son aéroport ou sa gare centrale. Décrivez ce sens dans la même demande : adresse de prise en charge en vallée, destination zurichoise, date, horaire, passagers et bagages. Aucun retour n’est créé automatiquement.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Quelles informations faut-il fournir pour organiser le trajet ?</summary>
                        <p>Transmettez le départ exact, la destination, la date, l’heure souhaitée, le nombre de passagers et les bagages. Pour un vol ou un train, ajoutez les informations dont vous disposez. Un numéro de téléphone permet d’être contacté si une précision est nécessaire.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Comment prévoir la durée du transfert ?</summary>
                        <p>Il n’existe pas de durée garantie. Le temps de trajet dépend de l’itinéraire, de la circulation, de la météo, d’éventuels contrôles et des arrêts demandés. Indiquez l’heure à laquelle vous souhaitez arriver et demandez les informations adaptées à votre date.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Le trajet traverse-t-il la frontière entre la Suisse et la France ?</summary>
                        <p>Oui. Le transfert quitte la Suisse pour entrer en France. Les deux pays appartiennent à l’espace Schengen, mais des contrôles temporaires peuvent être réintroduits, comme l’indique la <a href="https://home-affairs.ec.europa.eu/policies/schengen/schengen-area/temporary-reintroduction-border-control_en" target="_blank" rel="noopener noreferrer">Commission européenne</a>. Prévoyez vos documents de voyage et vérifiez les règles avant de partir.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Quels itinéraires peuvent relier la Suisse et Chamonix ?</summary>
                        <p>Le site officiel de Chamonix décrit un accès depuis la Suisse via Martigny, le col de la Forclaz et le col des Montets. Selon les conditions, d’autres parcours peuvent être envisagés. L’itinéraire retenu dépend de la circulation, de la saison et des contraintes routières du jour.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Comment préparer un transfert en période hivernale ?</summary>
                        <p>Consultez les recommandations officielles sur les <a href="https://www.service-public.gouv.fr/particuliers/actualites/A14389?lang=en" target="_blank" rel="noopener noreferrer">équipements hivernaux en France</a> et les <a href="https://www.ch.ch/en/travel-and-emigrate/holidays-in-switzerland/how-to-behave-in-road-traffic/winter-tyres/" target="_blank" rel="noopener noreferrer">règles suisses relatives aux pneus d’hiver</a>. En montagne, la météo et l’état des cols peuvent évoluer : laissez une marge dans votre programme.</p>
<p>Les véhicules utilisés pour les transferts sont équipés pour les conditions hivernales, conformément aux exigences applicables. L'itinéraire peut être adapté en fonction de la météo, de la circulation et de l'état des routes.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Comment préciser les bagages et les équipements sportifs ?</summary>
                        <p>Indiquez le nombre de valises, leurs dimensions approximatives et les équipements prévus : skis, snowboards, vélos ou matériel volumineux. Comparez ensuite les capacités affichées pour chaque véhicule et signalez tout besoin particulier avant la confirmation.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Que se passe-t-il en cas de retard de vol à l'aéroport de Zurich ?</summary>
                        <p>Alpes Transport assure le suivi des vols pour les pickups à l'aéroport de Zurich. En cas de retard, nous adaptons l'organisation de la prise en charge. Communiquez votre numéro de vol lors de la réservation afin de faciliter le suivi de votre arrivée.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Peut-on modifier ou annuler une demande de transfert ?</summary>
                        <p>Vous pouvez modifier ou annuler votre demande en contactant Alpes Transport par téléphone ou WhatsApp avant le départ. Les modifications et annulations sont étudiées en fonction des conditions de votre réservation. Annoncez tout changement aussi tôt que possible afin d'ajuster l'itinéraire ou le véhicule prévu.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Le service est-il disponible 24h/24 et 7j/7 ?</summary>
                        <p>Oui. Alpes Transport assure des transferts 24 heures sur 24 et 7 jours sur 7 sur réservation. Pour un départ ou une arrivée à horaire décalé, indiquez la date et l'heure précises lors de votre demande afin que l'équipe puisse organiser la prise en charge dans ces conditions.</p>
                    </details>
                </div>
            </div>
        </section>

        <section class="tzr-related" aria-labelledby="tzr-related-title">
            <div class="container tzr-related-inner">
                <div>
                    <span class="section-kicker">LIENS UTILES</span>
                    <h2 id="tzr-related-title">Autres transferts vers <em>Chamonix</em></h2>
                </div>
                <div class="tzr-related-links">
                    <a class="service-link" href="/transfert-geneve-chamonix/">Transfert Genève Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-lyon-chamonix/">Transfert Lyon Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-chambery-chamonix/">Transfert Chambéry Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-milan-chamonix/">Transfert Milan Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transfert-turin-chamonix/">Transfert Turin Chamonix <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                    <a class="service-link" href="/transferts-aeroport/">Transferts aéroport <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span></a>
                </div>
            </div>
        </section>

        <section class="nos-final-cta final-cta tzr-final-cta" aria-labelledby="tzr-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content tzr-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="tzr-final-cta-title">Préparez votre transfert <em>Zurich Chamonix</em></h2>
                <p>Communiquez votre départ zurichois, votre destination dans la vallée, votre horaire et vos bagages pour demander un trajet privé. Le retour Chamonix Zurich peut être indiqué dans la même demande.</p>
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
