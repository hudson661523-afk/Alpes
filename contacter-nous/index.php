<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = $config['site_name'] . ' | Contact';
$pageDescription = 'Contactez Alpes Transport : téléphone, email et formulaire de contact pour vos demandes de transfert ou de chauffeur privé à Chamonix-Mont-Blanc.';
$canonical = 'https://equal-indigo-jay-25.hostingersite.com/contacter-nous/';
$ogImage = 'https://equal-indigo-jay-25.hostingersite.com/assets/images/logo-Alpes-Transport.png?v=1796223481';
$ogType = 'website';
$preloadImage = asset('images/logo-Alpes-Transport.png?v=1796223481');
$activeNav = 'contact';
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="page-contacter-nous">
    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">
        <section class="contact-hero" aria-labelledby="contact-hero-title">
            <div class="container contact-hero-content">
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>CONTACT</p>
                <h1 id="contact-hero-title">Contactez-nous</h1>
                <p class="contact-hero-lead">Nous sommes à votre disposition pour organiser vos transferts ou répondre à vos questions.</p>
            </div>
        </section>

        <section class="contact-info" id="main">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-card">
                        <h2>Téléphone</h2>
                        <a class="contact-link" href="tel:+33673549805">
                            +33 (0)6 73 54 98 05
                        </a>
                    </div>
                    <div class="contact-card">
                        <h2>Email</h2>
                        <a class="contact-link" href="mailto:alpestransport@gmail.com">
                            alpestransport@gmail.com
                        </a>
                    </div>
                    <div class="contact-card">
                        <h2>Adresse</h2>
                        <p>15 Route des Combes</p>
                        <p>74400 Chamonix-Mont-Blanc</p>
                        <p>France</p>
                    </div>
                    <div class="contact-card">
                        <h2>SIRET</h2>
                        <p>538 714 072 00021</p>
                    </div>
                    <div class="contact-card">
                        <h2>Licences</h2>
                        <ul>
                            <li>Licence voyageurs 2022/84/0000371</li>
                            <li>Licence VTC EVTC074220050</li>
                            <li>Licence Taxi n° 9 Chamonix-Mont-Blanc</li>
                        </ul>
                    </div>
                </div>
                <div class="contact-map">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1s15+Route+des+Combes%2C+74400+Chamonix-Mont-Blanc!2m3!1d7418.22470574555!2d6.871882513843444!3d45.92379779717876!2m3!1f0!2f0!3f0!3m2!1i0!2i1600!2m3!1f0!2f0!3f0!3m3!1s0x479e4f5a9e8e3d81%3A0x789b8472a7b3c3b7!2s15+Route+des+Combes%2C+74400+Chamonix-Mont-Blanc!5e0!3m2!1sfr!2sfr!4vECITY_PARAMS"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>