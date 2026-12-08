<?php
$config = site_config();

/*
 * Central active-navigation state.
 * Priority: exact current URL inside a dropdown -> unambiguous top-level page
 * (home / about / contact / services overview) -> page-declared $activeNav
 * fallback for URLs not present in a dropdown -> no highlight.
 * Exactly one top-level item can be active, and aria-current="page" is only
 * ever set on the link that is genuinely the current page (never on a parent
 * dropdown button).
 */
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$currentPath = '/' . trim($currentPath, '/');
if ($currentPath !== '/') {
    $currentPath .= '/';
}
$declaredNav = isset($activeNav) && is_string($activeNav) && $activeNav !== '' ? $activeNav : '';
$isHome = $currentPath === '/';
$isServicesOverview = $currentPath === '/nos-services/';
$isAbout = $currentPath === $config['about_url'];
$isContact = $currentPath === $config['contact_url'];

$activeChildUrl = '';
$activeChildGroup = '';
foreach ($config['services'] as $service) {
    if ($service['url'] === $currentPath) {
        $activeChildUrl = $service['url'];
        $activeChildGroup = 'services';
        break;
    }
}
if ($activeChildGroup === '') {
    foreach ($config['destinations'] as $destination) {
        if ($destination['url'] === $currentPath) {
            $activeChildUrl = $destination['url'];
            $activeChildGroup = 'destinations';
            break;
        }
    }
}

if ($activeChildGroup !== '') {
    $activeNav = $activeChildGroup;
} elseif ($isHome) {
    $activeNav = 'home';
} elseif ($isAbout) {
    $activeNav = 'about';
} elseif ($isContact) {
    $activeNav = 'contact';
} elseif ($isServicesOverview) {
    $activeNav = 'services';
} elseif ($declaredNav !== '') {
    $activeNav = $declaredNav;
} else {
    $activeNav = '';
}
$homeHref = $isHome ? '#accueil' : '/';
?>
<header class="site-header" id="site-header">
    <div class="utility-bar">
        <div class="container utility-inner">
            <ul class="utility-list">
                <li>
                    <a href="<?= e($config['phone_href']) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6.6 2.8 9 7.1 7.4 9c1 2 2.6 3.6 4.6 4.6l1.9-1.6 4.3 2.4-.4 3.1c-.2 1.1-1.1 1.9-2.2 1.9C8.2 19.4 4.6 15.8 4 7.5c0-1.1.8-2 1.8-2.2l.8-.5Z"/></svg>
                        <span><?= e($config['phone']) ?></span>
                    </a>
                </li>
                <li>
                    <a href="<?= e($config['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 11.7c0 4.3-3.5 7.8-7.8 7.8-1.3 0-2.6-.3-3.7-.9L3 20l1.5-4.4A7.7 7.7 0 0 1 3.3 11C3.3 6.7 6.8 3.2 11 3.2S20 6.7 20 11Zm-5.5 3.1c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8 1-.1.2-.3.2-.5.1-.2-.1-1-.4-2-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.3.1-.4l.4-.5c.1-.1.1-.3.2-.4 0-.1 0-.3 0-.4l-.8-1.8c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.4.1-.6.3-.2.2-.7.7-.7 1.7s.7 2 .8 2.1c.1.2 1.4 2.1 3.4 2.9 1.2.5 1.6.6 2.2.5.3 0 1-.1 1.6-.6.5-.4.8-1 .9-1.1.1-.2.1-.3 0-.4Z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                </li>
                <li>
                    <a href="<?= e($config['email_href']) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 5.5h18v13H3v-13Zm1.6 1.5L12 13l7.4-6H4.6Z"/></svg>
                        <span><?= e($config['email']) ?></span>
                    </a>
                </li>
            </ul>
            <p class="utility-note">Chamonix · 24h/24 sur réservation</p>
        </div>
    </div>

    <div class="container header-inner">
        <a class="brand" href="<?= e($homeHref) ?>">
            <img
                class="brand-logo"
                src="<?= e(asset('images/logo-Alpes-Transport.png')) ?>"
                alt="Alpes Transport – Chauffeur privé à Chamonix-Mont-Blanc"
                width="904"
                height="225"
            >
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Ouvrir le menu">
            <span></span><span></span><span></span>
        </button>

        <nav class="primary-nav" id="primary-navigation" aria-label="Navigation principale">
            <a class="nav-link<?= $activeNav === 'home' ? ' is-active' : '' ?>" href="<?= e($homeHref) ?>"<?= $isHome ? ' aria-current="page"' : '' ?>>Accueil</a>

            <div class="nav-item">
                <button class="nav-link nav-dropdown-toggle<?= $activeNav === 'services' ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-controls="services-dropdown">
                    Nos services
                    <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                </button>
                <div class="nav-dropdown" id="services-dropdown">
                    <a class="dropdown-heading" href="/nos-services/"<?= $isServicesOverview ? ' aria-current="page"' : '' ?>>Toutes les prestations</a>
                    <?php foreach ($config['services'] as $service): ?>
                        <?php $isCurrentService = $currentPath === $service['url']; ?>
                        <a href="<?= e($service['url']) ?>"<?php if ($isCurrentService): ?> class="is-active" aria-current="page"<?php endif; ?>><?= e($service['label']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="nav-item">
                <button class="nav-link nav-dropdown-toggle<?= $activeNav === 'destinations' ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-controls="destinations-dropdown">
                    Destinations
                    <svg class="nav-chevron" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                </button>
                <div class="nav-dropdown" id="destinations-dropdown">
                    <?php foreach ($config['destinations'] as $destination): ?>
                        <?php $isCurrentDestination = $currentPath === $destination['url']; ?>
                        <a href="<?= e($destination['url']) ?>"<?php if ($isCurrentDestination): ?> class="is-active" aria-current="page"<?php endif; ?>><?= e($destination['label']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <a class="nav-link<?= $activeNav === 'about' ? ' is-active' : '' ?>" href="<?= e($config['about_url']) ?>"<?= $isAbout ? ' aria-current="page"' : '' ?>>À propos</a>
            <a class="nav-link<?= $activeNav === 'contact' ? ' is-active' : '' ?>" href="<?= e($config['contact_url']) ?>"<?= $isContact ? ' aria-current="page"' : '' ?>>Contact</a>

            <a class="btn btn-gold nav-cta" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                Réserver
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
            </a>
        </nav>
    </div>
</header>
