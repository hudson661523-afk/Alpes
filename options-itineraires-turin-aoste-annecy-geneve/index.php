<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Itinéraires privés | Chamonix vers Turin, Aoste, Annecy & Genève';
$pageDescription = 'Découvrez les itinéraires privés depuis Chamonix-Mont-Blanc vers Turin, la Vallée d\'Aoste, Annecy et Genève avec Alpes Transport. Planifiez votre trajet sur réservation.';
$canonical = 'https://alpestransport.fr/options-itineraires-turin-aoste-annecy-geneve/';
$ogImage = 'https://equal-indigo-jay-25.hostingersite.com/assets/images/logo-Alpes-Transport.png?v=1796386676';
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-mountains.webp');
$activeNav = 'destinations';
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/options-itineraires.css')) ?>">
</head>

<body class="page-options-itineraires-turin-aoste-annecy-geneve">

    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">

        <!-- === HERO — Match Zurich tzr-hero === -->
        <section class="tzr-hero" aria-labelledby="tzr-hero-title">
            <div class="tzr-hero-media" aria-hidden="true">
                <img src="<?= asset('images/alpes-hero-mountains.webp') ?>" alt="Montagnes alpines sur les routes reliant Chamonix à l'Italie" width="1448" height="1086" loading="lazy" decoding="async">
            </div>
            <div class="tzr-hero-overlay" aria-hidden="true"></div>
            <div class="container tzr-hero-content">
                <nav class="tzr-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="tzr-breadcrumb-sep" aria-hidden="true">→</span> Itinéraires</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>ITINÉRAIRES</p>
                <h1 class="tzr-hero-title" id="tzr-hero-title"><em>Itinéraires</em> privés depuis Chamonix vers Turin, Aoste, Annecy &amp; Genève</h1>
                <p class="tzr-hero-lead">Organisez votre voyage privé au cœur des Alpes : de Chamonix vers les plus belles destinations italiennes et suisses, sur réservation.</p>
                <div class="hero-actions tzr-hero-actions">
                    <a class="btn btn-gold" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="#planifier">
                        DÉCOUVRIR LES ITINÉRAIRES
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- === INTRODUCTION — Match Zurich tzr-intro === -->
        <section class="tzr-intro" id="planifier" aria-labelledby="tzr-intro-title">
            <div class="container tzr-intro-grid">
                <div class="tzr-intro-head">
                    <span class="section-kicker">ITINÉRAIRES</span>
                    <h2 id="tzr-intro-title">Planifier un trajet privé en altitude</h2>
                    <span class="tzr-rule" aria-hidden="true"></span>
                </div>
                <div class="tzr-intro-copy">
                    <p>Que vous souhaitiez rejoindre l'Italie du Nord, la ville génoise ou les rives du lac d'Annecy, votre trajet privé au départ de Chamonix-Mont-Blanc se prépare selon trois critères essentiels&nbsp;:</p>
                    <ul class="tzr-points" aria-label="Critères de planification">
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>Objectif du voyage — tourisme, transfert d'aéroport, événement professionnel ou ski.</li>
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Nombre de passagers — de 1 à 8 selon le véhicule choisi.</li>
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 12h18M7 8l-4 4 4 4M17 8l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Bagages et équipement — valises, matériel de ski, poussettes ou équipement spécifique.</li>
                        <li><span class="tzr-point-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v18M3 12h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="12" r="8.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>Saison — conditions météorologiques alpines, ouvertures de col, affluence hivernale.</li>
                    </ul>
                    <p>Chaque itinéraire est étudié individuellement. Nous vous confirmons la disponibilité et les options de véhicule avant toute réservation définitive.</p>
                </div>
            </div>
        </section>

        <!-- === TURIN ITINERARY — Zurich tzr-alpine-journey grid === -->
        <section class="tzr-itinerary" aria-labelledby="tzr-turin-title">
            <div class="container">
                <div class="tzr-alpine-journey" style="display:grid;gap:32px;margin-bottom:48px;">
                    <div>
                        <h2 id="tzr-turin-title" class="tzr-section-head" style="font-family:var(--font-serif);font-size:28px;color:var(--charcoal);margin-bottom:16px;">
                            <span class="section-kicker">TURIN</span>
                            Turin
                        </h2>
                        <p>Capitale du Piémont, Turin séduit par son architecture baroque, ses cafés historiques et sa réputation de ville de la connaissance. La Mole Antonelliana domine le skyline tandis que le Palais Royal rappelle son passé de capitale du royaume de Sardaigne.</p>
                        <h3>Expériences à ne pas manquer</h3>
                        <ul>
                            <li>Se promener dans les jardins du Parco del Valentino le long du Pô.</li>
                            <li>Découvrir les cafés historiques du centre, institutions turinoises depuis le XVIIIe siècle.</li>
                            <li>Déguster un verre de Barolo ou de vermouth dans les enotecas du centre historique.</li>
                            <li>Explorer l'héritage automobile de Turin, berceau du design italien et siège de Lancia.</li>
                        </ul>
                        <p>Depuis Chamonix, le trajet vers Turin emprunte le col du Mont-Blanc ou le tunnel du Mont-Blanc selon les conditions météorologiques et votre préférence. La durée réelle dépend du parcours retenu, de la circulation et des éventuels contrôles frontaliers.</p>
                        <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">Voir le transfert Turin-Chamonix</a>
                    </div>
                    <figure>
                        <img src="<?= asset('images/alpes-hero-valley.webp') ?>" alt="Route alpine reliant Chamonix à l'Italie vers Turin" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- === VALÉE D'AOSTE ITINERARY === -->
        <section class="tzr-itinerary" aria-labelledby="tzr-aoste-title">
            <div class="container">
                <div class="tzr-alpine-journey" style="display:grid;gap:32px;margin-bottom:48px;">
                    <div>
                        <h2 id="tzr-aoste-title" class="tzr-section-head" style="font-family:var(--font-serif);font-size:28px;color:var(--charcoal);margin-bottom:16px;">
                            <span class="section-kicker">VALLÉE D'AOSTE</span>
                            Vallée d'Aoste
                        </h2>
                        <p>La Vallée d'Aoste, seule région autonome d'Italie, s'étend des montagnes du Mont-Blanc aux collines du Piémont. C'est la porte d'entrée des stations de ski italiennes : Courmayeur, le Cervin et le Grand-Paradis.</p>
                        <p>Au-delà du ski, la vallée charme par ses villages médiévaux, ses châteaux perchés et sa gastronomie unique&nbsp;: fromage fontina et vins locaux comme l'Arnad Montjovet.</p>
                        <h3>Stations et activités</h3>
                        <ul>
                            <li>Courmayeur : élégance alpine, rues piétonnes et vues sur le Mont-Blanc.</li>
                            <li>Découvrir le Cervin, l'un des sommets les plus emblématiques des Alpes.</li>
                            <li>Déguster la fontina locale dans les refuges de montagne.</li>
                            <li>Suivre des sentiers de randonnée entre villages de caractère comme Châtillon ou Aoste.</li>
                        </ul>
                        <p>Le trajet depuis Chamonix vers la Vallée d'Aoste est particulièrement fréquenté en hiver comme en été, les routes étant entretenues pour l'accès aux stations. Les conditions de circulation et la saison restent déterminantes le jour du trajet.</p>
                        <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">Voir le transfert Turin-Chamonix</a>
                    </div>
                    <figure>
                        <img src="<?= asset('images/alpes-destination-courmayeur.webp') ?>" alt="Vallée d'Aoste, station de Courmayeur et montagnes alpines" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- === ANNECY ITINERARY === -->
        <section class="tzr-itinerary" aria-labelledby="tzr-annecy-title">
            <div class="container">
                <div class="tzr-alpine-journey" style="display:grid;gap:32px;margin-bottom:48px;">
                    <div>
                        <h2 id="tzr-annecy-title" class="tzr-section-head" style="font-family:var(--font-serif);font-size:28px;color:var(--charcoal);margin-bottom:16px;">
                            <span class="section-kicker">ANNECY</span>
                            Annecy
                        </h2>
                        <p>La ville d'Annecy, surnommée la "Venise des Alpes", séduit par son lac cristallin, son vieux quartier aux canaux et ses ruelles fleuries. C'une destination prisée pour les séjours détente et les activités nautiques en été comme les balades hivernales.</p>
                        <p>Depuis Chamonix, Annecy se rejoint par une route alpine qui traverse des paysages variés entre montagnes et plaine lémanique. Le temps de trajet dépend de la saison, de la circulation et des conditions routières du jour.</p>
                        <h3>À découvrir à Annecy</h3>
                        <ul>
                            <li>Se promener sur les rives du lac d'Annecy, l'un des lacs les plus purs d'Europe.</li>
                            <li>Explorer le vieux quartier avec ses canaux et la plage du Bout du Lac.</li>
                            <li>Déguster une spécialité locale dans les restaurants du quai.</li>
                            <li>Suivre la piste cyclable qui longe le lac entre Annecy et ses rives sud.</li>
                        </ul>
                        <p>Pour un transfert privé vers Annecy, votre demande précise le nombre de passagers, les bagages et la date de voyage afin que nous puissions étudier le véhicule adapté.</p>
                    </div>
                    <figure>
                        <img src="<?= asset('images/alpes-destination-annecy.webp') ?>" alt="Annecy, lac cristallin et vieux quartier aux canaux" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- === GENÈVE ITINERARY === -->
        <section class="tzr-itinerary" aria-labelledby="tzr-geneve-title">
            <div class="container">
                <div class="tzr-alpine-journey" style="display:grid;gap:32px;margin-bottom:48px;">
                    <div>
                        <h2 id="tzr-geneve-title" class="tzr-section-head" style="font-family:var(--font-serif);font-size:28px;color:var(--charcoal);margin-bottom:16px;">
                            <span class="section-kicker">GENÈVE</span>
                            Genève
                        </h2>
                        <p>Capitale internationale, Genève abrite de nombreuses organisations mondiales, des sièges d'entreprises et un patrimoine mondial. Entre le Jet d'eau, le vieux quartier et le quai du Mont-Blanc, la ville allie affaires et détente.</p>
                        <p>Depuis Chamonix, Genève se rejoint par la route en empruntant la vallée, via la France ou la Suisse selon votre itinéraire. Notre service propose des prises en charge au centre-ville, à la gare Cornavin ou à l'aéroport international.</p>
                        <h3>Points d'intérêt</h3>
                        <ul>
                            <li>Le Jet d'eau, icône de la ville sur le lac Léman.</li>
                            <li>Explorer le vieux quartier piétonnier et ses ruelles historiques.</li>
                            <li>Visiter les organisations internationales et les centres d'affaires.</li>
                            <li>Découvrir le quai du Mont-Blanc et les berges du lac Léman.</li>
                        </ul>
                        <p>Notez que le service de transfert Genève-Chamonix est distinct de la ligne régulière vers l'aéroport de Genève (GVA). Pour toute demande spécifique, merci de préciser votre point de prise en charge et votre destination exacte.</p>
                    </div>
                    <figure>
                        <img src="<?= asset('images/alpes-destination-geneve-aeroport.webp') ?>" alt="Genève, Jet d'eau sur le lac Léman et ville internationale" loading="lazy" decoding="async">
                    </figure>
                </div>
            </div>
        </section>

        <!-- === ITINERARY PLANNING === -->
        <section class="tzr-intro" id="itineraire-planifier" aria-labelledby="tzr-itinerary-planifier-title">
            <div class="container tzr-intro-grid">
                <div class="tzr-intro-head">
                    <span class="section-kicker">PREPARER VOTRE ITINERAIRE</span>
                    <h2 id="tzr-itinerary-planifier-title">Les informations essentielles</h2>
                    <span class="tzr-rule" aria-hidden="true"></span>
                </div>
                <div class="tzr-intro-copy">
                    <p>Pour nous permettre d'étudier votre demande dans les meilleurs délais, merci d'indiquer les informations suivantes&nbsp;:</p>
                    <dl>
                        <dt>Dates et horaires de voyage</dt>
                        <dd>Date préférée, heure de prise en charge et heure visée d'arrivée.</dd>
                        <dt>Itinéraire complet</dt>
                        <dd>Adresse de prise en charge à Chamonix-Mont-Blanc et destination précise en Italie, Suisse ou France.</dd>
                        <dt>Nombre de passagers</dt>
                        <dd>Incluant les enfants et les personnes à mobilité réduite le cas échéant.</dd>
                        <dt>Bagages et équipement</dt>
                        <dd>Nombre de valises, matériel de ski, poussette ou tout autre équipement spécifique.</dd>
                        <dt>Documentation frontalière</dt>
                        <dd>Passeport ou carte d'identité en règle pour le passage italo-français ou suisse-français.</dd>
                        <dt>Requêtes spéciales</dt>
                        <dd>Siège enfant, besoin d'espace supplémentaire, animal de compagnie, etc.</dd>
                    </dl>
                    <p>Une fois ces informations transmises, nous étudions la disponibilité des véhicules et vous confirmons les détails dans les plus brefs délais.</p>
                </div>
            </div>
        </section>

        <!-- === FLEET — Match Zurich fleet-section === -->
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
                                <p>Berline d'exception, la Mercedes Classe S offre un confort raffiné pour les clients VIP et les déplacements professionnels au départ de Chamonix.</p>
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

        <!-- === FAQ — Match Zurich tzr-faq === -->
        <section class="tzr-faq" aria-labelledby="tzr-faq-title">
            <div class="container tzr-faq-grid">
                <div class="tzr-faq-head">
                    <span class="section-kicker">FAQ</span>
                    <h2 id="tzr-faq-title">Questions fréquentes sur les itinéraires Alpins</h2>
                    <p>Des réponses pour préparer un itinéraire privé depuis Chamonix vers Turin, Aoste, Annecy ou Genève.</p>
                </div>
                <div class="tzr-faq-list">
                    <details class="tzr-faq-item">
                        <summary>Doit-on réserver à l'avance pour un itinéraire privé ?</summary>
                        <p>Nous recommandons de réserver votre transfert privé le plus en amont possible, surtout en saison hivernale où la demande est forte et les conditions météorologiques peuvent varier. La disponibilité est confirmée après étude de votre demande.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Peut-on combiner plusieurs destinations en une seule réservation ?</summary>
                        <p>Oui, notre service privé permet de planifier un itinéraire multi-destinations (par exemple Turin → Vallée d'Aoste → retour à Chamonix) en une seule réservation, avec un véhicule adapté au nombre de passagers et aux bagages.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Quels documents faut-il pour franchir la frontière italo-française ?</summary>
                        <p>Un passeport ou une carte d'identité en règle est nécessaire pour traverser la frontière italo-française. Nos chauffeurs peuvent vous conseiller sur les éventuels contrôles temporaires selon la période.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Le transport vers Turin inclut-il le passage par le tunnel du Mont-Blanc ?</summary>
                        <p>Selon l'itinéraire retenu et les conditions de circulation, le parcours peut emprunter le tunnel du Mont-Blanc. Le trajet définitif est étudié au moment du trajet, en tenant compte de l'état des routes alpines, de la météo et de la circulation.</p>
                    </details>
                    <details class="tzr-faq-item">
                        <summary>Quelles sont les conditions en hiver vers les stations italiennes ?</summary>
                        <p>En hiver, les routes sont entretenues pour l'accès aux stations de ski, mais les conditions météorologiques peuvent affecter le trajet. Nous recommandons de réserver tôt et de suivre les indications de vos chauffeurs le jour du trajet.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- === RELATED DESTINATIONS AND CTA === -->
        <section class="nos-final-cta tzr-final-cta" aria-labelledby="tzr-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= asset('images/alpes-final-cta-background.webp') ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content tzr-final-cta-content">
                <span class="section-kicker">RÉSERVATION</span>
                <h2 id="tzr-final-cta-title">Votre prochain trajet vers les Alpes italiennes et suisses</h2>
                <p>Choisissez votre prestation et communiquez les détails de votre déplacement pour organiser votre réservation privé vers Turin, la Vallée d'Aoste, Annecy ou Genève.</p>
                <div class="final-cta-actions">
                    <a class="btn btn-gold final-cta-btn" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline final-cta-btn-secondary" href="<?= $config['home_url'] . 'transfert-geneve-chamonix/' ?>">Vers Genève</a>
                    <a class="btn btn-outline final-cta-btn-secondary" href="<?= $config['home_url'] . 'turin-aoste-italie/' ?>">Vers Turin & Aoste</a>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>