<?php

/*
|--------------------------------------------------------------------------
| Public website (frontend)
|--------------------------------------------------------------------------
|
| Structural data for the bilingual public site. Copy lives in
| lang/{ar,en}/frontend.php; contact details below are fallbacks used while
| the matching fields in the admin "Site settings" screen are empty.
|
*/

return [

    'locales' => ['ar', 'en'],

    'default_locale' => 'ar',

    /*
     * Order of the main navigation. Each key is both the route name suffix
     * (frontend.{key}) and the translation key (frontend.nav.{key}).
     */
    'pages' => [
        'home',
        'about',
        'areas',
        'programs',
        'knowledge',
        'media',
        'blog',
        'team',
        'partners',
        'membership',
        'governance',
        'contact',
    ],

    /*
     * The header menu. Similar pages are grouped under one parent and reached from its
     * submenu, so nothing is removed. `label` is a frontend.nav key, `route` the route
     * suffix, `fragment` an optional section anchor, and `active` the route names that
     * light the parent up.
     */
    'menu' => [
        ['label' => 'home', 'route' => 'home'],
        ['label' => 'about', 'route' => 'about', 'active' => ['about', 'team', 'governance'], 'children' => [
            ['label' => 'about_center', 'route' => 'about'],
            ['label' => 'team', 'route' => 'team'],
            ['label' => 'governance', 'route' => 'governance'],
        ]],
        ['label' => 'areas', 'route' => 'areas'],
        ['label' => 'programs', 'route' => 'programs', 'active' => ['programs', 'programs.*']],
        ['label' => 'knowledge', 'route' => 'knowledge'],
        ['label' => 'media_group', 'route' => 'media', 'active' => ['media', 'blog', 'blog.*'], 'children' => [
            ['label' => 'media', 'route' => 'media'],
            ['label' => 'blog', 'route' => 'blog', 'active' => ['blog', 'blog.*']],
        ]],
        ['label' => 'join', 'route' => 'membership', 'active' => ['membership', 'membership.*', 'partners'], 'children' => [
            ['label' => 'join_membership', 'route' => 'membership', 'fragment' => 'membership'],
            ['label' => 'join_partnerships', 'route' => 'membership', 'fragment' => 'partnerships'],
            ['label' => 'join_support', 'route' => 'membership', 'fragment' => 'support'],
            ['label' => 'join_volunteer', 'route' => 'membership', 'fragment' => 'volunteer'],
            ['label' => 'partners', 'route' => 'partners'],
        ]],
        ['label' => 'contact', 'route' => 'contact', 'active' => ['contact', 'contact.*']],
    ],

    /*
     * Keys of the home page's "Environmental issues in Syria" cards, in display order.
     * Each card's picture and linked blog category are set in the admin site settings.
     */
    'home_issues' => ['waste', 'water', 'industrial', 'climate'],

    'contact' => [
        'email' => 'info@sycej.org',
        'phone' => '00963950582125',
        'phone_dial' => '+963950582125',
        'whatsapp_url' => 'https://wa.me/963950582125',
        'website' => 'sycej.org',
    ],

];
