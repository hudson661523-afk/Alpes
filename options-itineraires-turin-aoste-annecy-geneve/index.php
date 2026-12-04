<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Itinéraires Alpes | Chamonix vers Turin, Aoste, Annecy et Genève';
$pageDescription = 'Découvrez les itinéraires privés depuis Chamonix-Mont-Blanc vers Turin, la Vallée d\'Aoste, Annecy et Genève. Planifiez votre trajet avec Alpes Transport : options de véhicule, considérations saisonnières et réservation sur mesure.';
$canonical = 'https://alpestransport.fr/options-itineraires-turin-aoste-annecy-geneve/';
$ogImage = 'https://equal-indigo-jay-25.hostingersite.com/assets/images/logo-Alpes-Transport.png?v=1796223481';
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

        <!-- === Section 1: Premium Hero === -->
        <section class="destination-hero" aria-labelledby="destination-hero-title">
            <div class="container destination-hero-content">
                <p class="section-kicker">Itinéraires</p>
                <h1 id="destination-hero-title">Chamonix vers Turin, Aoste, Annecy & Genève</h1>
                <p class="destination-hero-lead">Organisez votre voyage privé au cœur des Alpes : de Chamonix vers les plus belles destinations italiennes et suisses, sur réservation.</p>
                <a class="btn btn-gold" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                    RÉSERVER UN TRANSFERT
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                </a>
            </div>
        </section>

        <!-- === Section 2: Itinerary Overview === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Planifier un trajet privé en altitude</h2>
                        <p>Que vous souhaitiez rejoindre l'Italie du Nord, la ville génoise ou les rives du lac d'Annecy, votre trajet privé au départ de Chamonix-Mont-Blanc se prépare selon trois critères essentiels&nbsp;:</p>
                        <ul>
                            <objective>
                                <li><strong>Objectif du voyage</strong> — tourisme, transfert d'aéroport, événement professionnel ou ski.</li>
                                <li><strong>Nombre de passagers</strong> — de 1 à 8 selon le véhicule choisi.</li>
                                <li><strong>Bagages et équipement</strong> — valises, matériel de ski, poussettes ou équipement spécifique.</li>
                                <li><strong>Saison</strong> — conditions météorologiques alpines, ouvertures de col, affluence hivernale.</li>
                                <li><strong>Points de prise et de dépose</strong> — hôtel, station de ski, aéroport ou gare.</li>
                                <li><strong>Réservation advance</strong> — nous recommandons d'envoyer votre demande au moins 24 heures avant le départ, surtout en saison hivernale.</li>
                            </objective>
                        </ul>
                        <p>Chaque itinéraire est étudié individuellement. Nous vous confirmons la disponibilité et les options de véhicule avant toute réservation définitive.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- === Section 3: Turin Itinerary === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Turin</h2>
                        <p>Capitale du Piémont, Turin séduit par son architecture baroque, ses cafés historiques et sa reputation de ville de la connaissance. La Mole Antonelliana domine le skyline tandis que le Palais Royal rappelle son passé de capitale du royaume de Sardaigne.</p>
                        <h3>Expériences à ne pas manquer</h3>
                        <ul>
                            <li>Se promener dans les jardins du Parco del Valentino le long du Pô.</li>
                            <découvrir les caffè historique comme le Caffè al Bicerin, institution locale depuis 1758.</li>
                            <déguster un verre de Barolo ou un verre de vermouth dans les enotecas du centre historique.</li>
                            <découvrir l'automobilisme de Turin, capitale du design automobile et siège de Ferrari et Lancia.</li>
                        </ul>
                        <p>Depuis Chamonix, le trajet vers Turin emprunte le col du Mont-Blanc ou le tunnel du Mont-Blanc selon les conditions météorologiques et votre préférence. Le trajet dure environ 1h30 à 2h30.</p>
                        <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">Voir le transfert Turin-Chamonix</a>
                    </div>
                    <img src="<?= asset('images/alpes-hero-valley.webp') ?>" alt="Paysage alpin sur les routes reliant Chamonix à l'Italie" width="1672" height="941" loading="lazy" decoding="async" aria-label="Paysage alpin sur les routes reliant Chamonix à l'Italie">
                </div>
            </div>
        </section>

        <!-- === Section 4: Vallée d'Aoste Itinerary === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Vallée d'Aoste</h2>
                        <p>La Vallée d'Aoste, seule région autonome d'Italie, s'étend des montagnes du Mont-Blanc aux collines du Piémont. C'est la porte d'entrée des stations de ski italiennes : Courmayeur, Cervin et le Grand-Paradis.</p>
                        <p>Au-delà du ski, la vallée charme par ses villages médiévaux, ses châteaux perchés et sa gastronomie unique&nbsp;: fromage fontina, mocchinos et vins locaux comme l'Arnad Montjovet.</p>
                        <h3>Stations et activités</h3>
                        <ul>
                            <li>Courmayeur : élégance alpine, rues piétonnes, vues sur le Mont-Blanc.</li>
                            <découvrir Cervin (Mattern) : l'un des sommets les plus emblématiques des Alpes.</li>
                            <déguster la fontina locale dans les refuges de montagne.</li>
                            <suivre des sentiers de randonnée entre villages de caractère comme Châtillon ou Aosta.</li>
                        </ul>
                        <p>Le trajet depuis Chamonix vers la Vallée d'Aoste est particulièrement accessible en hiver comme en été, les routes étant maintenues pour l'accès aux stations.</p>
                        <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-turin-chamonix/' ?>">Voir le transfert Turin-Chamonix</a>
                    </div>
                    <img src="<?= asset('images/alpes-destination-courmayeur.webp') ?>" alt="Vallée d'Aoste, station de Courmayeur et montagnes alpines" width="1672" height="941" loading="lazy" decoding="async" aria-label="Vallée d'Aoste, station de Courmayeur et montagnes alpines">
                </div>
            </div>
        </section>

        <!-- === Section 5: Annecy Itinerary === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Annecy</h2>
                        <p>La ville d'Annecy, surnommée la "Venise des Alpes", séduit par son lac cristallin, son vieux town aux canaux et ses ruelles fleuries. C'une destination prisée pour les séjours détente et les activités nautiques en été comme les balades hivernales.</p>
                        <p>Depuis Chamonix, Annecy est accessible par une route alpine directe d'environ 1h30. Le trajet traverse des paysages variés entre montagnes et plaine lémanique.</p>
                        <h3>À découvrir à Annecy</h3>
                        <ul>
                            <li>Se promener sur les rives du lac d'Annecy, l'un des plus purs d'Europe.</li>
                            <découvrir le vieux town avec ses canaux et la plage du Bout du Lac.</li>
                            <déguster une spécialité locale dans les restaurants du quai.</li>
                            <suivre le sentier cyclable entre Annecy et Lovely.</li>
                        </ul>
                        <p>Pour un transfert privé vers Annecy, votre demande inclut le nombre de passagers, les bagages et la date de voyage afin que nous puissions confirmer le véhicule adapté.</p>
                    </div>
                    <img src="<?= asset('images/alpes-destination-annecy.webp') ?>" alt="Annecy, lac cristallin et vieux town aux canaux" width="1672" height="941" loading="lazy" decoding="async" aria-label="Annecy, lac cristallin et vieux town aux canaux">
                </div>
            </div>
        </section>

        <!-- === Section 6: Genève Itinerary === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Genève</h2>
                        <p>Capitale internationale, Genève abrite de nombreuses organisations mondiales, des sièges d'entreprises et un patrimoine mondial. Entre le Jet d'eau, le vieux town et le quai du Mont-Blanc, la ville allie affaires et détente.</p>
                        <p>Depuis Chamonix, Genève est accessible en environ 1h selon le trafic et le trajet (via France ou Suisse selon votre itinéraire). Notre service propose des prises en charge au centre-ville, à la gare Cornavin ou à l'aéroport international.</p>
                        <h3>Points d'intérêt</h3>
                        <ul>
                            <li>Le Jet d'eau, icône de la ville sur le lac Léman.</li>
                            <découvrir le vieux town piétonnier et ses ruelles historiques.</li>
                            <visiter les organisations internationales et les centres d'affaires.</li>
                            <découvrir le quai du Mont-Blanc et les berges du lac Léman.</li>
                        </ul>
                        <p>Notez que le service de transfert Genève-Chamonix est distinct de la ligne régulière vers l'aéroport de Genève (GVA). Pour toute demande spécifique, merci de préciser votre point de prise en charge et votre destination exacte.</p>
                    </div>
                    <img src="<?= asset('images/alpes-destination-geneve-aeroport.webp') ?>" alt="Genève, Jet d'eau sur le lac Léman et ville internationale" width="1672" height="941" loading="lazy" decoding="async" aria-label="Genève, Jet d'eau sur le lac Léman et ville internationale">
                </div>
            </div>
        </section>

        <!-- === Section 7: Preparing Your Itinerary === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Préparer votre itinéraire</h2>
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
            </div>
        </section>

        <!-- === Section 8: Fleet (shared, unchanged) === -->
        <section class="destination-section" id="main">
            <div class="container">
                <div class="destination-content">
                    <div class="destination-text">
                        <h2>Notre flotte</h2>
                        <p>Alpes Transport met à votre disposition des véhicules Mercedes et Renault récents, conduits par des chauffeurs multilingues et expérimentés.</p>
                        <dl>
                            <dt>Mercedes Classe S</dt>
                            <dd>Confort raffiné pour les clients VIP et les déplacements professionnels au départ de Chamonix. 3 passagers / 2 bagages.</dd>
                            <dt>Mercedes Classe V</dt>
                            <dd>Espace généreux et confort premium, idéal pour les familles, les groupes et les séjours au ski dans les Alpes. 7 passagers / 6 bagages.</dd>
                            <dt>Renault Trafic Van</dt>
                            <dd>Capacity maximale pour les grands groupes et le transport d'équipement complet. 8 passagers / 8 bagages.</dd>
                        </dl>
                        <p>Les capacités exactes de passagers et de bagages sont confirmées lors de l'étude de votre demande, selon disponibilité.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- === Section 9: FAQs === -->
        <section class="destination-faq" aria-labelledby="destination-faq-title">
            <div class="container">
                <h2 class="section-kicker">FAQ</h2>
                <h2 id="destination-faq-title">Questions fréquentes sur les itinéraires Alpins</h2>
                <div class="faq-grid">
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Doit-on réserver à l'avance pour un itinéraire ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Oui, nous recommandons de réserver votre transfert privé au moins 24 heures à l'avance, surtout en saison hivernale où la demande est forte et les conditions météorologiques peuvent varier.</p>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Peut-on combiner plusieurs destinations en une seule réservation ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>Oui, notre service privé permet de planifier un itinéraire multi-destinations (par exemple Turin → Vallée d'Aoste → retour à Chamonix) en une seule réservation, avec un véhicule adapté au nombre de passagers et aux bagages.</p>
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
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            Quelles sont les conditions en hiver vers les stations italiennes ?
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <p>En hiver, les routes sont maintenues pour l'accès aux stations de ski, mais les conditions météorologiques peuvent affecter le trajet. Nous recommandons de réserver tôt et de suivre les indications de vos chauffeurs pour des conditions de voyage optimales.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- === Section 10: Related Destinations and CTA === -->
        <section class="destination-cta" aria-labelledby="destination-cta-title">
            <div class="container destination-cta-content">
                <p class="section-kicker">Réservation</p>
                <h2 id="destination-cta-title">Votre prochain trajet vers les Alpes italiennes et suisses</h2>
                <p>Choisissez votre prestation et communiquez les détails de votre déplacement pour organiser votre réservation privé vers Turin, la Vallée d'Aoste, Annecy ou Genève.</p>
                <div class="destination-cta-actions">
                    <a class="btn btn-gold" href="<?= $config['booking_url'] ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= $config['home_url'] . 'transfert-geneve-chamonix/' ?>">Vers Genève</a>
                    <a class="btn btn-outline" href="<?= $config['home_url'] . 'turin-aoste-italie/' ?>">Vers Turin & Aoste</a>
                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>