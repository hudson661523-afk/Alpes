<?php
require_once __DIR__ . '/../lib/helpers.php';
$config = site_config();

$pageTitle = 'Contact Alpes Transport : téléphone, WhatsApp et adresse à Chamonix';
$pageDescription = 'Contact Alpes Transport : téléphone, WhatsApp, email et adresse à Chamonix-Mont-Blanc. Préparez les informations de votre trajet et réservez en ligne.';
$canonical = 'https://alpestransport.fr/contacter-nous/';
$ogImage = 'https://alpestransport.fr' . asset('images/alpes-hero-valley.webp');
$ogType = 'website';
$preloadImage = asset('images/alpes-hero-valley.webp');
$activeNav = 'contact';

$schemaExtra = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => 'https://alpestransport.fr/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => $canonical],
        ],
    ],
];
?>

<!doctype html>
<html lang="fr">
<head>
    <?php require __DIR__ . '/../partials/head.php'; ?>
    <link rel="stylesheet" href="<?= e(asset('css/pages/contact.css')) ?>">
</head>
<body class="page-contacter-nous">

    <a class="skip-link" href="#main">Aller au contenu</a>
    <?php require __DIR__ . '/../partials/header.php'; ?>

    <main id="main">

        <!-- ==================================================================
             HERO — approved Zurich / À propos hero architecture (dark media +
             overlay, breadcrumb inside hero, gold kicker, serif H1, CTAs)
             ================================================================== -->
        <section class="ct-hero" aria-labelledby="ct-hero-title">
            <div class="ct-hero-media" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-hero-valley.webp')) ?>"
                     alt=""
                     width="1672" height="941"
                     fetchpriority="high" decoding="async">
            </div>
            <div class="ct-hero-overlay" aria-hidden="true"></div>
            <div class="container ct-hero-content">
                <nav class="ct-breadcrumb" aria-label="Fil d’Ariane">
                    <ol>
                        <li><a href="/">Accueil</a></li>
                        <li aria-current="page"><span class="ct-breadcrumb-sep" aria-hidden="true">→</span> Contact</li>
                    </ol>
                </nav>
                <p class="eyebrow"><span class="eyebrow-line" aria-hidden="true"></span>CONTACT</p>
                <h1 class="ct-hero-title" id="ct-hero-title">Contact Alpes Transport : <em>téléphone, WhatsApp et réservation</em></h1>
                <p class="ct-hero-lead">Une question sur un transfert aéroport, un trajet avec chauffeur ou une réservation ? Joignez-nous par téléphone, par WhatsApp ou par e-mail — ou envoyez directement votre demande de trajet en ligne.</p>
                <div class="hero-actions ct-hero-actions">
                    <a class="btn btn-gold" href="<?= e($config['phone_href']) ?>">
                        NOUS APPELER
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                    <a class="btn btn-outline" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                        RÉSERVER EN LIGNE
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             CONTACTEZ ALPES TRANSPORT — three direct contact methods (white)
             ================================================================== -->
        <section class="ct-methods" id="moyens" aria-labelledby="ct-methods-title">
            <div class="container">
                <div class="ct-section-head">
                    <span class="section-kicker">CONTACTEZ-NOUS</span>
                    <h2 id="ct-methods-title">Contactez <em>Alpes Transport</em></h2>
                    <p>Plusieurs moyens de contact Alpes Transport sont à votre disposition : le téléphone pour échanger rapidement, WhatsApp pour décrire votre trajet et l’e-mail pour détailler votre demande.</p>
                </div>

                <div class="ct-method-grid">
                    <article class="ct-method-card">
                        <span class="ct-method-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>Téléphone</h3>
                        <a class="ct-method-value" href="<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a>
                        <p>Pour organiser un départ ou obtenir une précision directement auprès de notre équipe.</p>
                        <a class="ct-method-action" href="<?= e($config['phone_href']) ?>">
                            Appeler maintenant
                            <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </a>
                    </article>

                    <article class="ct-method-card">
                        <span class="ct-method-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>WhatsApp</h3>
                        <a class="ct-method-value" href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                        <p>Au <?= e($config['phone']) ?> : envoyez votre itinéraire, vos horaires et vos bagages par message.</p>
                        <a class="ct-method-action" href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">
                            Ouvrir WhatsApp
                            <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </a>
                    </article>

                    <article class="ct-method-card">
                        <span class="ct-method-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="m22 7-10 6L2 7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>E-mail</h3>
                        <a class="ct-method-value ct-method-value--email" href="<?= e($config['email_href']) ?>"><?= e($config['email']) ?></a>
                        <p>Pour les demandes détaillées, les trajets multiples ou une prestation complète.</p>
                        <a class="ct-method-action" href="<?= e($config['email_href']) ?>">
                            Écrire un e-mail
                            <span aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        </a>
                    </article>
                </div>

                <p class="ct-methods-note">Vous souhaitez réserver directement ? Utilisez la <a href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">réservation en ligne</a> ou consultez <a href="/nos-services/">toutes nos prestations</a>.</p>
            </div>
        </section>

        <!-- ==================================================================
             PRÉPARER VOTRE DEMANDE — editorial image + preparation checklist
             (cream section)
             ================================================================== -->
        <section class="ct-prepare" id="preparer" aria-labelledby="ct-prepare-title">
            <div class="container ct-prepare-grid">
                <figure class="ct-prepare-media">
                    <img src="<?= e(asset('images/zurich-hb-city-chauffeur.webp')) ?>"
                         alt="Chauffeur aidant un passager avec ses bagages devant la gare centrale de Zurich"
                         width="1448" height="1086"
                         loading="lazy" decoding="async">
                </figure>
                <div class="ct-prepare-copy">
                    <span class="section-kicker">PRÉPARER VOTRE DEMANDE</span>
                    <h2 id="ct-prepare-title">Préparer votre <em>demande de trajet</em></h2>
                    <p>Que vous appeliez, écriviez sur WhatsApp ou réserviez en ligne, ces informations permettent d’étudier votre demande plus facilement :</p>
                    <ul class="ct-check-list">
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                            <div><strong>Lieu de prise en charge</strong><span>Adresse exacte, hébergement ou point de rendez-vous.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 11 21 3l-8 18-2-8-8-2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                            <div><strong>Destination</strong><span>Adresse d’arrivée précise de votre trajet.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 2v4M8 2v4M3 10h18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                            <div><strong>Date et heure</strong><span>Le jour et l’horaire de prise en charge souhaités.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="8.5" cy="7" r="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a3 3 0 0 1 0 5.75" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                            <div><strong>Passagers</strong><span>Nombre d’adultes et d’enfants à transporter.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18" fill="none" stroke="currentColor" stroke-width="1.7"/></svg></span>
                            <div><strong>Bagages</strong><span>Valises, sacs et équipements volumineux.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span>
                            <div><strong>Numéro de vol</strong><span>Pour un départ ou une arrivée aéroport, le suivi des vols facilite l’organisation.</span></div>
                        </li>
                        <li>
                            <span class="ct-check-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
                            <div><strong>Demandes particulières</strong><span>Arrêt intermédiaire, bagages particuliers ou besoin précis de véhicule.</span></div>
                        </li>
                    </ul>
                    <p class="ct-prepare-note">Ces éléments peuvent être transmis lors de votre <a href="#reservation">réservation en ligne</a> ou directement par téléphone, WhatsApp ou e-mail.</p>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             RÉSERVATION ET ORGANISATION — dark canvas, steps + CTA
             ================================================================== -->
        <section class="ct-booking" id="reservation" aria-labelledby="ct-booking-title">
            <div class="container ct-booking-grid">
                <div class="ct-booking-copy">
                    <span class="section-kicker">RÉSERVATION ET ORGANISATION</span>
                    <h2 id="ct-booking-title">Réserver et organiser <em>votre trajet</em></h2>
                    <p>La réservation se fait en ligne : vous décrivez votre départ, votre destination, votre horaire, vos passagers et vos bagages. La demande est étudiée, la disponibilité est confirmée, puis le tarif du trajet vous est communiqué.</p>
                    <div class="ct-booking-actions">
                        <a class="btn btn-gold" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                            RÉSERVER EN LIGNE
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                        <a class="btn btn-outline" href="<?= e($config['phone_href']) ?>">
                            NOUS APPELER
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                    </div>
                </div>

                <ol class="ct-step-list">
                    <li>
                        <h3><span class="ct-step-num">01</span> — Décrire votre trajet</h3>
                        <p>Départ exact, adresse d’arrivée, date, horaire, passagers et bagages. Pour un aéroport, ajoutez le terminal et les informations de vol utiles.</p>
                    </li>
                    <li>
                        <h3><span class="ct-step-num">02</span> — Envoyer la demande</h3>
                        <p>La réservation en ligne transmet ces informations. Une précision complémentaire peut vous être demandée par téléphone ou WhatsApp.</p>
                    </li>
                    <li>
                        <h3><span class="ct-step-num">03</span> — Recevoir la confirmation</h3>
                        <p>Après étude de votre demande, la disponibilité est confirmée et le tarif du trajet vous est communiqué avant votre départ.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ==================================================================
             COORDONNÉES — verified address, direct contact and business details
             ================================================================== -->
        <section class="ct-details" id="coordonnees" aria-labelledby="ct-details-title">
            <div class="container">
                <div class="ct-section-head">
                    <span class="section-kicker">COORDONNÉES</span>
                    <h2 id="ct-details-title">Nos coordonnées <em>à Chamonix-Mont-Blanc</em></h2>
                    <p>Retrouvez ici l’adresse et les informations de contact Alpes Transport utiles avant votre trajet, ainsi que les identifiants de l’entreprise.</p>
                </div>

                <div class="ct-details-grid">
                    <article class="ct-detail-card ct-address-card">
                        <span class="ct-detail-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><path d="M12 22s7-6 7-12a7 7 0 1 0-14 0c0 6 7 12 7 12Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                        </span>
                        <h3>Adresse</h3>
                        <address><?= e($config['address']) ?></address>
                        <a class="btn btn-dark ct-maps-btn" href="<?= e($config['maps_url']) ?>" target="_blank" rel="noopener noreferrer">
                            VOIR SUR GOOGLE MAPS
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
                        </a>
                    </article>

                    <article class="ct-detail-card">
                        <span class="ct-detail-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>Contact direct</h3>
                        <ul class="ct-detail-list">
                            <li>
                                <span class="ct-detail-label">Téléphone</span>
                                <a href="<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a>
                            </li>
                            <li>
                                <span class="ct-detail-label">WhatsApp</span>
                                <a href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">Écrire un message</a>
                            </li>
                            <li>
                                <span class="ct-detail-label">E-mail</span>
                                <a href="<?= e($config['email_href']) ?>"><?= e($config['email']) ?></a>
                            </li>
                        </ul>
                    </article>

                    <article class="ct-detail-card">
                        <span class="ct-detail-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false"><path d="M6 3h9l3 3v15H6V3Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 9h6M9 13h6M9 17h4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <h3>Entreprise</h3>
                        <ul class="ct-detail-list">
                            <li>
                                <span class="ct-detail-label">SIRET</span>
                                <span><?= e($config['siret']) ?></span>
                            </li>
                            <?php foreach ($config['licences'] as $licence): ?>
                            <li>
                                <span class="ct-detail-label">Licence</span>
                                <span><?= e($licence) ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             ZONE DESSERVIE — editorial image/text on the dark canvas
             ================================================================== -->
        <section class="ct-zone" id="zone" aria-labelledby="ct-zone-title">
            <div class="container ct-zone-grid">
                <div class="ct-zone-copy">
                    <span class="section-kicker">ZONE DESSERVIE</span>
                    <h2 id="ct-zone-title">Depuis la vallée de <em>Chamonix-Mont-Blanc</em></h2>
                    <p>Nous organisons vos trajets depuis Chamonix centre, Les Houches, Servoz et Argentière, ainsi que depuis les adresses d’hébergement environnantes.</p>
                    <p>Les transferts aéroport relient la vallée aux aéroports de Genève, Lyon, Milan et Zurich. Les trajets avec chauffeur couvrent la France, la Suisse et l’Italie.</p>
                    <div class="ct-zone-links" aria-label="Destinations principales">
                        <a class="ct-zone-chip" href="/transfert-geneve-chamonix/">Genève</a>
                        <a class="ct-zone-chip" href="/transfert-lyon-chamonix/">Lyon</a>
                        <a class="ct-zone-chip" href="/transfert-milan-chamonix/">Milan</a>
                        <a class="ct-zone-chip" href="/transfert-zurich-chamonix/">Zurich</a>
                        <a class="ct-zone-chip" href="/destinations/">Toutes les destinations</a>
                    </div>
                    <p class="ct-zone-note">Découvrez aussi <a href="/a-propos-de-nous/">À propos d’Alpes Transport</a> ou <a href="/transferts-aeroport/">nos transferts aéroport</a>.</p>
                </div>
                <figure class="ct-zone-media">
                    <img src="<?= e(asset('images/alpes-about-chamonix.webp')) ?>"
                         alt="Mercedes Classe V devant le panneau Chamonix-Mont-Blanc sous la neige"
                         width="1536" height="1024"
                         loading="lazy" decoding="async">
                </figure>
            </div>
        </section>

        <!-- ==================================================================
             QUESTIONS FRÉQUENTES — native <details> accordion (approved
             site pattern) on the cream section
             ================================================================== -->
        <section class="ct-faq" id="faq" aria-labelledby="ct-faq-title">
            <div class="container ct-faq-grid">
                <div class="ct-faq-head">
                    <span class="section-kicker">QUESTIONS FRÉQUENTES</span>
                    <h2 id="ct-faq-title">Questions <em>fréquentes</em></h2>
                    <p>Les réponses aux questions les plus courantes sur le contact, la réservation et l’organisation d’un trajet.</p>
                </div>
                <div class="ct-faq-list">
                    <details class="ct-faq-item">
                        <summary>Comment joindre Alpes Transport ?</summary>
                        <p>Trois moyens sont à votre disposition : le téléphone au <a href="<?= e($config['phone_href']) ?>"><?= e($config['phone']) ?></a>, <a href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a> et l’e-mail à <a href="<?= e($config['email_href']) ?>"><?= e($config['email']) ?></a>. Ces coordonnées sont également rappelées dans la section <a href="#coordonnees">Coordonnées</a>.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Où se trouve Alpes Transport ?</summary>
                        <p>Notre adresse est le <?= e($config['address']) ?>. Un itinéraire vers cette adresse est disponible sur <a href="<?= e($config['maps_url']) ?>" target="_blank" rel="noopener noreferrer">Google Maps</a>.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Comment réserver un trajet ?</summary>
                        <p>La réservation se fait en ligne : vous décrivez votre trajet dans le <a href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">formulaire de réservation</a>, puis la demande est étudiée. La disponibilité est confirmée et le tarif du trajet vous est communiqué.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Que faut-il indiquer dans ma demande ?</summary>
                        <p>Le lieu de prise en charge, la destination, la date et l’heure, le nombre de passagers, les bagages et, pour un aéroport, votre numéro de vol. Tout élément utile — arrêt intermédiaire ou besoin de véhicule — peut être ajouté.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Puis-je indiquer mon numéro de vol ?</summary>
                        <p>Oui. Le suivi des vols permet d’organiser la prise en charge et d’adapter l’horaire en cas de retard de l’avion.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Quelles zones desservez-vous ?</summary>
                        <p>Nos trajets partent de Chamonix centre, Les Houches, Servoz et Argentière. Les transferts aéroport relient la vallée à <a href="/transfert-geneve-chamonix/">Genève</a>, <a href="/transfert-lyon-chamonix/">Lyon</a>, <a href="/transfert-milan-chamonix/">Milan</a> et <a href="/transfert-zurich-chamonix/">Zurich</a> ; les trajets avec chauffeur couvrent la France, la Suisse et l’Italie. <a href="/destinations/">Voir toutes les destinations</a>.</p>
                    </details>
                    <details class="ct-faq-item">
                        <summary>Quels sont les numéros de licence d’Alpes Transport ?</summary>
                        <p>Alpes Transport est titulaire d’une licence voyageurs (2022/84/0000371), d’une licence VTC (EVTC074220050) et de la licence taxi n° 9 de Chamonix-Mont-Blanc. Le SIRET de l’entreprise est le <?= e($config['siret']) ?>.</p>
                    </details>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             FINAL CTA — approved global final-CTA pattern
             ================================================================== -->
        <section class="nos-final-cta final-cta ct-final-cta" aria-labelledby="ct-final-cta-title">
            <div class="nos-final-cta-bg" aria-hidden="true">
                <img src="<?= e(asset('images/alpes-final-cta-background.webp')) ?>" alt="" width="1672" height="941" loading="lazy" decoding="async">
            </div>
            <div class="final-cta-overlay" aria-hidden="true"></div>
            <div class="container nos-final-cta-content ct-final-cta-content">
                <span class="section-kicker">CONTACT &amp; RÉSERVATION</span>
                <h2 id="ct-final-cta-title">Un trajet à <em>organiser ?</em></h2>
                <p>Appelez-nous, écrivez-nous sur WhatsApp ou réservez en ligne : décrivez votre départ, votre destination, votre horaire et vos bagages pour demander un trajet privé.</p>
                <div class="final-cta-actions">
                    <a class="btn btn-gold final-cta-btn" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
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
