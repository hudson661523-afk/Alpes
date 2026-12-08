<?php
/**
 * Shared site configuration.
 * Only verified contact details and existing website URLs are included here.
 */
return [
    'site_name'        => 'Alpes Transport',
    'page_title'       => 'Taxi Chamonix | Chauffeur privé – Alpes Transport',
    'page_description' => 'Taxi Chamonix : Alpes Transport propose des transferts aéroport et des trajets avec chauffeur privé sur réservation en France, Suisse et Italie.',

    'phone'      => '+33 (0)6 73 54 98 05',
    'phone_href' => 'tel:+33673549805',
    'whatsapp'   => 'https://wa.me/+33673549805',
    'email'      => 'alpestransport@gmail.com',
    'email_href' => 'mailto:alpestransport@gmail.com',
    'address'    => '15 Route des Combes, 74400 Chamonix-Mont-Blanc, France',
    'maps_url'   => 'https://maps.app.goo.gl/anAp8irkqAi4voKp9',
    'siret'      => '538 714 072 00021',
    'licences'   => [
        'Licence voyageurs 2022/84/0000371',
        'Licence VTC EVTC074220050',
        'Licence Taxi n° 9 Chamonix-Mont-Blanc',
    ],

    'home_url'    => '/',
    'booking_url' => 'https://alpestransport.fr/reserver-en-ligne/',
    'about_url'   => '/a-propos-de-nous/',
    'contact_url' => '/contacter-nous/',
    'itineraries_url' => '/options-itineraires-turin-aoste-annecy-geneve/',
    // Temporary fallback: no staging page exists yet. Points to the verified
    // production page until /cookie-policy-eu/ is built on staging.
    'cookie_policy_url' => 'https://alpestransport.fr/cookie-policy-eu/',

    'services' => [
        ['label' => 'Transferts Aéroport', 'url' => '/transferts-aeroport/'],
        ['label' => 'Service de Chauffeur Privé', 'url' => '/service-de-chauffeur-prive/'],
        ['label' => 'Événements & Occasions Spéciales', 'url' => '/evenements-occasions-speciales/'],
        ['label' => 'Service Touristique', 'url' => '/service-touristique/'],
        ['label' => 'Voyages d’Affaires', 'url' => '/voyages-daffaires/'],
        ['label' => 'Voyages pour Mariages et Événements', 'url' => '/voyages-pour-mariages-et-evenements/'],
    ],

    'destinations' => [
        ['label' => 'Toutes les destinations', 'url' => '/destinations/'],
        ['label' => 'Genève & Aéroport GVA', 'url' => '/transfert-geneve-chamonix/'],
        ['label' => 'Lyon', 'url' => '/transfert-lyon-chamonix/'],
        ['label' => 'Milan', 'url' => '/transfert-milan-chamonix/'],
        ['label' => 'Zurich', 'url' => '/transfert-zurich-chamonix/'],
        ['label' => 'Turin & Aoste', 'url' => '/turin-aoste-italie/'],
        ['label' => 'Tous les itinéraires', 'url' => '/options-itineraires-turin-aoste-annecy-geneve/'],
    ],

    // Footer destinations use root-relative URLs for pages that exist on
    // staging. The Taxi entry is a temporary fallback: no /taxi-geneve-chamonix/
    // page exists on staging yet, so it keeps the verified production URL.
    'footer_destinations' => [
        ['label' => 'Transfert Genève – Chamonix', 'url' => '/transfert-geneve-chamonix/'],
        ['label' => 'Taxi Genève – Chamonix', 'url' => 'https://alpestransport.fr/taxi-geneve-chamonix/'],
        ['label' => 'Transfert Lyon – Chamonix', 'url' => '/transfert-lyon-chamonix/'],
        ['label' => 'Transfert Chambéry – Chamonix', 'url' => '/transfert-chambery-chamonix/'],
        ['label' => 'Transfert Zurich – Chamonix', 'url' => '/transfert-zurich-chamonix/'],
        ['label' => 'Transfert Milan – Chamonix', 'url' => '/transfert-milan-chamonix/'],
    ],

    'socials' => [
        ['label' => 'X', 'url' => 'https://x.com/AlpesTransport'],
        ['label' => 'Facebook', 'url' => 'https://www.facebook.com/profile.php?id=61591380857146'],
        ['label' => 'YouTube', 'url' => 'https://www.youtube.com/channel/UCJnDBS0c4UpfiN3H60zS6fg'],
        ['label' => 'Instagram', 'url' => 'https://www.instagram.com/alpestransportlimo/'],
    ],

    // All profiles are published on the verified original website and are used only in structured data.
    'schema_socials' => [
        'https://x.com/AlpesTransport',
        'https://www.facebook.com/profile.php?id=61591380857146',
        'https://www.youtube.com/channel/UCJnDBS0c4UpfiN3H60zS6fg',
        'https://www.pinterest.com/alpestransportlimo/_pins/',
        'https://www.instagram.com/alpestransportlimo/',
        'https://www.dailymotion.com/user/alpestransport',
        'https://www.tiktok.com/@alpestransport',
    ],
];
