<?php
$config = site_config();

/*
 * Language selector data.
 * These were previously undefined, which left the selector trigger and the
 * dropdown empty and produced the header logo link href="".
 * Codes must stay in sync with window.gtranslateSettings in partials/footer.php.
 */
$supportedLangs = [
    'fr'    => ['flag' => '🇫🇷', 'name' => 'Français'],
    'en'    => ['flag' => '🇬🇧', 'name' => 'English'],
    'de'    => ['flag' => '🇩🇪', 'name' => 'Deutsch'],
    'nl'    => ['flag' => '🇳🇱', 'name' => 'Nederlands'],
    'ar'    => ['flag' => '🇸🇦', 'name' => 'العربية'],
    'zh-CN' => ['flag' => '🇨🇳', 'name' => '中文（简体）'],
];
$currentLang = 'fr';
$currentLangInfo = $supportedLangs[$currentLang];

/* Pages may set these before including the header; keep safe defaults so
   pages that do not set them still render correctly. */
$activeNav = isset($activeNav) && is_string($activeNav) ? $activeNav : '';
$homeHref = isset($homeHref) && is_string($homeHref) && $homeHref !== '' ? $homeHref : '/';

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
            <p class="utility-note">Chamonix · 24h/26 sur réservation</p>

            <!-- Language selector: site-owned charcoal/gold control, driven by the
                 official GTranslate engine mounted in the footer. -->
            <div class="lang-selector notranslate" translate="no" data-current-lang="<?= e($currentLang) ?>">
                <button class="lang-selector-btn" type="button" aria-haspopup="dialog" aria-label="Sélectionner une langue" aria-expanded="false">
                    <span class="lang-flag"><?= e($currentLangInfo['flag']) ?></span>
                    <span class="lang-name"><?= e($currentLangInfo['name']) ?></span>
                    <svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                </button>
                <div class="lang-dropdown" role="dialog" aria-modal="false" aria-label="Sélectionner une langue" style="display: none;">
                    <?php foreach ($supportedLangs as $code => $lang): ?>
                        <?php $isCurrentLang = $code === $currentLang; ?>
                        <button class="lang-dropdown-item<?= $isCurrentLang ? ' lang-dropdown-item-selected' : '' ?>" type="button" data-lang="<?= e($code) ?>" aria-pressed="<?= $isCurrentLang ? 'true' : 'false' ?>">
                            <span class="lang-flag"><?= e($lang['flag']) ?></span>
                            <span class="lang-name"><?= e($lang['name']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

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

            <a class="nav-link<?= $isAbout ? ' is-active' : '' ?>" href="<?= e($config['about_url']) ?>"<?= $isAbout ? ' aria-current="page"' : '' ?>>À propos</a>

            <a class="nav-link<?= $isContact ? ' is-active' : '' ?>" href="<?= e($config['contact_url']) ?>"<?= $isContact ? ' aria-current="page"' : '' ?>>Contact</a>

            <a class="btn btn-gold nav-cta" href="<?= e($config['booking_url']) ?>" target="_blank" rel="noopener noreferrer">
                Réserver
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
            </a>
        </nav>
    </div>
</header>

<script>
(function() {
    'use strict';

    /*
     * Language selector — drives the official GTranslate widget.
     *
     * The visible control is the site's own charcoal/gold selector. It calls
     * window.doGTranslate(), exposed by dropdown.js, which is loaded only after
     * lib.min.js has executed (see partials/footer.php). That order is the fix
     * for the vendor's first-click "Uncaught ReferenceError: __GT is not
     * defined": the widget never sees a script element whose engine is still
     * loading. No retry timer and no second click are involved.
     */
    const selector = document.querySelector('.lang-selector');
    if (!selector) return;

    const langBtn = selector.querySelector('.lang-selector-btn');
    const langDropdown = selector.querySelector('.lang-dropdown');
    if (!langBtn || !langDropdown) return;

    const flagEl = langBtn.querySelector('.lang-flag');
    const nameEl = langBtn.querySelector('.lang-name');
    const langItems = Array.from(selector.querySelectorAll('.lang-dropdown-item'));

    // Rendered from the same PHP array as the markup, so the UI cannot drift
    // from the options the GTranslate widget was configured with.
    const LANG_NAMES = <?= json_encode(array_map(static fn ($lang) => $lang['name'], $supportedLangs), JSON_UNESCAPED_UNICODE) ?>;
    const LANG_FLAGS = <?= json_encode(array_map(static fn ($lang) => $lang['flag'], $supportedLangs), JSON_UNESCAPED_UNICODE) ?>;

    function setTrigger(code) {
        if (!LANG_NAMES[code]) return;
        if (flagEl) flagEl.textContent = LANG_FLAGS[code];
        if (nameEl) nameEl.textContent = LANG_NAMES[code];
        selector.setAttribute('data-current-lang', code);
        langItems.forEach(function (item) {
            const isCurrent = item.getAttribute('data-lang') === code;
            item.classList.toggle('lang-dropdown-item-selected', isCurrent);
            item.setAttribute('aria-pressed', isCurrent ? 'true' : 'false');
        });
    }

    function applyLanguage(code) {
        if (!LANG_NAMES[code]) return;
        setTrigger(code);

        if (typeof window.doGTranslate === 'function') {
            // The widget's own entry point. fr|fr restores the original French.
            window.doGTranslate('fr|' + code);
            return;
        }

        // Widget script has not executed yet (very early click). Wait for the
        // one readiness event the footer dispatches after dropdown.js loads.
        window.addEventListener('gt:widget-ready', function () {
            if (typeof window.doGTranslate === 'function') {
                window.doGTranslate('fr|' + code);
            }
            setTrigger(code);
        }, { once: true });
    }

    // The engine restores the last language from localStorage on load; make the
    // trigger reflect that immediately instead of showing French until a click.
    (function syncStoredLanguage() {
        let code = 'fr';
        try {
            const stored = JSON.parse(localStorage.getItem('__GT_TRANSLATE_LANGS'));
            if (stored && stored.tgtLang && LANG_NAMES[stored.tgtLang]) {
                code = stored.tgtLang;
            }
        } catch (error) {}
        setTrigger(code);
    })();

    function closeDropdown(returnFocus) {
        langBtn.setAttribute('aria-expanded', 'false');
        langDropdown.style.display = 'none';
        document.body.style.overflow = '';
        if (returnFocus) langBtn.focus();
    }

    langBtn.addEventListener('click', function() {
        const isOpen = langBtn.getAttribute('aria-expanded') === 'true';
        if (isOpen) {
            closeDropdown(true);
            return;
        }

        langDropdown.style.display = 'block';
        langBtn.setAttribute('aria-expanded', 'true');

        const rect = langBtn.getBoundingClientRect();
        const width = langDropdown.offsetWidth;
        const viewportWidth = Math.max(document.documentElement.clientWidth || 0, window.innerWidth || 0);
        if (rect.left + width > viewportWidth) {
            langDropdown.style.left = 'auto';
            langDropdown.style.right = '0';
        } else {
            langDropdown.style.left = '0';
            langDropdown.style.right = 'auto';
        }

        document.body.style.overflow = 'hidden';
        const selected = langDropdown.querySelector('.lang-dropdown-item-selected') || langDropdown.querySelector('.lang-dropdown-item');
        if (selected) selected.focus();
    });

    langItems.forEach(function (item) {
        item.addEventListener('click', function () {
            const code = this.getAttribute('data-lang');
            if (!LANG_NAMES[code]) return;
            closeDropdown(true);
            applyLanguage(code);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && langBtn.getAttribute('aria-expanded') === 'true') {
            closeDropdown(true);
        }
    });

    document.addEventListener('click', function (event) {
        if (!langBtn.contains(event.target) && !langDropdown.contains(event.target)) {
            closeDropdown(false);
        }
    });
})();
</script>

<style>
/* Official GTranslate mount: present for the widget, never visible or focusable.
   The site selector above is the only language control. */
.gt-engine-mount {
    display: none;
}

/* Language selector — premium dark theme matching header design system */
.lang-selector {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.lang-selector-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    padding: 6px 10px;
    background: var(--charcoal);
    border: 1px solid rgba(255, 255, 255, .1);
    border-radius: 20px;
    color: var(--gold);
    font-family: var(--font-sans);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .28em;
    text-transform: uppercase;
    cursor: pointer;
    transition: background .2s var(--ease), border-color .2s var(--ease);
    white-space: nowrap;
}
.lang-selector-btn:hover {
    background: var(--gold);
    color: var(--charcoal);
    border-color: var(--gold);
}
.lang-selector-btn:focus-visible {
    outline: 2px solid var(--gold);
    outline-offset: 2px;
}
/* The trigger's children set their own gold colour, which would otherwise
   stay gold on the gold hover background. Scope the inversion to them. */
.lang-selector-btn:hover .lang-flag,
.lang-selector-btn:hover .lang-name {
    color: var(--charcoal);
}
.lang-flag {
    margin-right: 4px;
    font-size: 1em;
    color: var(--gold);
}
.lang-name {
    white-space: nowrap;
    color: var(--gold);
    font-size: 0.9em;
}
.lang-dropdown {
    position: absolute;
    top: 100%;
    min-width: 140px;
    margin-top: 4px;
    background: var(--charcoal);
    border: 1px solid rgba(255, 255, 255, .15);
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .4);
    padding: 8px 0;
    list-style: none;
    margin: 0;
    z-index: 100;
    row-gap: 8px;
    display: none;
    color: var(--gold);
}
.lang-dropdown-item {
    display: flex;
    align-items: center;
    gap: 6px;
    width: 100%;
    padding: 6px 10px;
    background: transparent;
    border: 0;
    text-align: left;
    color: var(--gold);
    font-family: var(--font-sans);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background .15s var(--ease);
    border-radius: 6px;
    white-space: nowrap;
}
.lang-dropdown-item:hover,
.lang-dropdown-item:focus-visible {
    background: rgba(216, 195, 154, .18);
    color: var(--white);
}
.lang-dropdown-item-selected {
    background: rgba(216, 195, 154, .24);
    color: var(--gold);
}
.lang-dropdown-item-selected:hover {
    background: rgba(216, 195, 154, .32);
}
.lang-dropdown-item .lang-flag {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
    color: var(--gold);
}
.lang-dropdown-item .lang-name {
    white-space: nowrap;
    color: var(--gold);
    font-size: 0.85em;
}

/* Mobile: language selector, no overlap */
@media (max-width: 767px) {
    .lang-selector {
        margin: 8px 0 0 0;
        order: 2;
    }
    .lang-selector-btn {
        padding: 5px 8px;
        font-size: 10px;
        min-width: 32px;
    }
    .lang-dropdown {
        left: unset;
        right: 0;
        margin-top: 2px;
        min-width: 120px;
    }
}
</style>