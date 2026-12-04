<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = $config['page_title'];
$pageDescription = $config['page_description'];
$canonical = 'https://equal-indigo-jay-25.hostingersite.com/a-propos-de-nous/';
$ogImage = 'https://equal-indigo-jay-25.hostingersite.com/assets/images/logo-Alpes-Transport.png?v=1796223481';
$ogType = 'website';
$preloadImage = asset('images/logo-Alpes-Transport.png?v=1796223481');
$activeNav = 'about';
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-a-propos-de-nous">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="about-hero" aria-labelledby="about-hero-title">
            <div class="container about-hero-content">
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>À PROPOS</p>
                <h1 id="about-hero-title"><?= e($config['site_name']) ?></h1>
                <p class="about-hero-lead"><?= e($config['page_description']) ?></p>
            </div>
        </section>

        <section class="about-content" id="main">
            <div class="container">
                <div class="about-section">
                    <h2>Notre histoire</h2>
                    <p>Alpes Transport propose depuis 2011 un service de taxi et de chauffeur privé à Chamonix-Mont-Blanc. Notre flotte de véhicules Mercedes accompagne particuliers, professionnels, groupes et personnes à mobilité réduite avec des chauffeurs multilingues attentifs à chaque demande.</p>
                    <p>Nous proposons des transferts aéroport vers les principaux aéroports de la région (Genève, Lyon, Milan, Zurich), des services de chauffeur privé sur réservation, des excursions touristiques dans les Alpes et des transports pour les mariages et événements spéciaux.</p>
                </div>
                <div class="about-section">
                    <h2>Nos valeurs</h2>
                    <ul>
                        <li>Ponctualité et fiabilité</li>
                        <li>Discrétion et professionnalisme</li>
                        <li>Sécurité et confort</li>
                        <li>Adaptabilité aux besoins du client</li>
                    </ul>
                </div>
                <div class="about-section">
                    <h2>Nos certifications</h2>
                    <dl>
                        <dt>Licence voyageurs</dt>
                        <dd>Licence voyageurs 2022/84/0000371</dd>
                        <dt>Licence VTC</dt>
                        <dd>Licence VTC EVTC074220050</dd>
                        <dt>Licence Taxe</dt>
                        <dd>Licence Taxi n° 9 Chamonix-Mont-Blanc</dd>
                    </dl>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>