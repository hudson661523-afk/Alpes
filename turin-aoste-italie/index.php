<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Turin & Aoste | Destination informations';
$pageDescription = 'Découvrez Turin et la Vallée d\'Aoste : historiques, gastronomie, stations de ski et trajets privés depuis Chamonix avec Alpes Transport.';
$canonical = 'https://alpestransport.fr/turin-aoste-italie/';
$ogImage = 'https://equal-indigo-jay-25.hostingersite.com/assets/images/logo-Alpes-Transport.png?v=1796223481';
$ogType = 'website';
$preloadImage = asset('images/logo-Alpes-Transport.png?v=1796223481');
$activeNav = 'services';
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-turin-aoste-italie">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <!-- Hero section -->
        <section class="destination-hero" aria-labelledby="destination-hero-title">
            <div class="container destination-hero-content">
                <p class="section-kicker">Destination</p>
                <h1 id="destination-hero-title">Turin & Vallée d'Aoste</h1>
                <p class="destination-hero-lead">Deux trésors italiens à découvrir depuis Chamonix-Mont-Blanc : l'élégance urbaine de Turin et les paysages alpins de la Vallée d'Aoste.</p>
            </div>
        </section>

        <!-- Turin section -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-hero-bg" aria-hidden="true">
                    <img src="<?= asset('images/alpes-turin-hero.webp') ?>" alt="Turin, Piazza Castello et la Mole Antonelliana" width="1672" height="941" loading="lazy" decoding="async">
                </div>
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Turin</h2>
                        <p>Turin, capitale de la région Piémont, séduit par son architecture baroque, ses cafés historiques et sa réputation de ville de la connaissance. La Mole Antonellina domine le skyline de la ville, tandis que le Palazzo Reale rappelle son passé de capitale du royaume de Sardaigne.</p>
                        <p>Parmi les trésors de Turin, on compte la Chapelle du Saint-Suaire, qui attire des visiteurs du monde entier, et le musée Egizio, l'un des musées archéologiques égyptiens les plus importants au monde. Les amateurs d'art apprécieront les œuvres de Caravage exposée dans les églises de la ville.</p>
                        <h3>Expériences à ne pas manquer</h3>
                        <ul>
                            <li>Se promener dans les jardins du Parco del Valentino le long du Pô</li>
                            <découvrir les caffè historique comme le Caffè al Bicerin, institution locale depuis 1758</li>
                            <déguster un verre de Barolo ou un verre de vermouth dans les enotecas du centre historique</li>
                            <découvrir le automobisme de Turin, capitale de la design automobile et siège de Ferrari et Lancia</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Aosta Valley section -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-hero-bg" aria-hidden="true">
                    <img src="<?= asset('images/alpes-aosta-hero.webp') ?>" alt="Vallée d'Aoste, montagnes enneigées et villages alpins" width="1672" height="941" loading="lazy" decoding="async">
                </div>
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Vallée d'Aoste</h2>
                        <p>La Vallée d'Aoste, seule région autonome d'Italie, s'étend des montagnes du Mont-Blanc au collines du Piémont. C'est la porte d'entrée des plus célèbres stations de ski des Alpes italiennes : Courmayeur, Cervin et le Grand-Paradis.</p>
                        <p>Au-delà du ski, la vallée charme par ses villages médiévaux, ses châteaux perchés et sa gastronomie unique : fromage fontina, mocchinos et vins locaux comme le Arnad Montjovet.</p>
                        <h3>Stations et activités</h3>
                        <ul>
                            <li>Courmayeur : élégance alpine, rues piétonnes, vues sur le Mont-Blanc</li>
                            <découvrir Cervin (Mattern) : l'un des sommets les plus emblématiques des Alpes</li>
                            <déguster la fontina locale dans les refuges de montagne</li>
                            <suivre des sentiers de randonnée entre villages de caractère comme Châtillon ou Aosta</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Travel planning from Chamonix -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-hero-bg" aria-hidden="true">
                    <img src="<?= asset('images/alpes-chamonix-valleytoweb.webp') ?>" alt="Vue de Chamonix vers la vallée d'Italie" width="1672" height="941" loading="lazy" decoding="async">
                </div>
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>De Chamonix vers l'Italie</h2>
                        <p>Depuis Chamonix-Mont-Blanc, Turin et la Vallée d'Aoste sont accessibles par des routes alpines magnifiques. Le trajet traverse le col du Mont-Blanc ou le tunnel du Mont-Blanc, selon votre préférence et la saison.</p>
                        <p>En hiver, les routes sont maintenues pour les stations de ski, mais les conditions météorologiques peuvent affecter le trajet. En été, les routes ouvertes offrent des vues imprenables sur les sommets enneigés et les vallées vertes.</p>
                        <h3>Informations pratiques</h3>
                        <ul>
                            <li>Période recommandée : juin à septembre pour les conditions météorologiques optimales ; décembre à avril pour le ski</li>
                            <li>Documents requis : passeport ou carte d'identité en règle</li>
                            <li>Durée estimée : 1h30 à 2h30 selon le itinéraire et la circulation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Private transport options -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-hero-bg" aria-hidden="true">
                    <img src="<?= asset('images/alpes-fleet-mercedes-s-class.webp') ?>" alt="Mercedes Classe V pour transfert privé vers l'Italie" width="1672" height="941" loading="lazy" decoding="async">
                </div>
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Transport privé depuis Chamonix</h2>
                        <p>Alpes Transport organise vos trajets privés vers Turin et la Vallée d'Aoste sur réservation. Vous indiquez votre point de départ, votre destination dans l'Italie du Nord, la date, l'horaire, le nombre de passagers et les bagages à prévoir. Le trajet est préparé selon vos informations, dans les limites des véhicules et des disponibilités confirmées.</p>
                        <p>Le transport peut être demandé dans les deux sens : depuis Chamonix vers Turin, ou sous forme de transfert retour vers Chamonix. Chaque itinéraire reste défini par votre demande, sans parcours collectif imposé.</p>
                        <h3>Options de véhicule</h3>
                        <dl>
                            <dt>Mercedes Classe S</dt>
                            <dd>Confort raffiné pour les clients VIP et les déplacements professionnels au départ de Chamonix.</dd>
                            <dt>Mercedes Classe V</dt>
                            <dd>Espace généreux et confort premium, idéal pour les familles, les groupes et les séjours au ski dans les Alpes.</dd>
                        </dl>
                        <p>Les capacités passagers et bagages sont indiquées pour chaque modèle afin de comparer les options avant d'envoyer la demande.</p>
                        <h3>Réserver votre trajet</h3>
                        <p>Communiquez votre itinéraire, votre date de voyage et les informations utiles pour demander votre prochain transfert privé entre Chamonix et Turin. La disponibilité est confirmée après étude des informations transmises.</p>
                        <a class="btn btn-gold" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER UN TRANSFERT
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">
                            Voir le transfert Turin-Chamonix
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ section -->
        <section class="destination-faq" aria-labelledby="destination-faq-title">
            <div class="container">
                <h2 class="section-kicker">FAQ</h2>
                <h2 id="destination-faq-title">Questions fréquentes sur le transport Turin & Aoste</h2>
                <div class="faq-grid">
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Doit-on réserver à l'avance pour Turin ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Oui, nous recommandons de réserver votre transfert privé vers Turin au moins 24 heures à l'avance, surtout en saison hivernale où la demande est forte et les conditions météorologiques peuvent varier.</p>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Peut-on combiner une visite de Turin avec la Vallée d'Aoste ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Oui, c'est tout à fait possible. Notre service privé permet de planifier un trajet Turin → Vallée d'Aoste en une seule réservation, avec un véhicule adapté au nombre de passagers et aux bagages. Le trajet entre les deux destinations italiennes dure environ 1h30.</p>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Quels documents faut-il pour franchir la frontière italo-française ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Un passeport ou une carte d'identité en règle est nécessaire pour traverser la frontière italo-française. Nos chauffeurs peuvent vous conseiller sur les éventuels contrôles temporaires selon la période.</p>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Le transport vers Turin inclut-il le passage par le tunnel du Mont-Blanc ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Selon l'itinéraire retenu et les conditions de circulation, le parcours peut emprunter le tunnel du Mont-Blanc. Le trajet définitif est étudié au moment du trajet, en tenant compte de l'état des routes alpines, de la météo et de la circulation.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Booking CTA -->
        <section class="destination-cta" aria-labelledby="destination-cta-title">
            <div class="container destination-cta-content">
                <p class="section-kicker">Réservation</p>
                <h2 id="destination-cta-title">Votre prochain trajet vers Turin & Aoste</h2>
                <p>Choisissez votre prestation et communiquez les détails de votre déplacement pour organiser votre réservation privé vers Turin et la Vallée d'Aoste.</p>
                <div class="destination-cta-actions">
                    <a class="btn btn-gold" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">
                        Voir le transfert Turin-Chamonix
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>