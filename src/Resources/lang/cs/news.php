<?php

declare(strict_types=1);

/*
 * This file is part of the Lemonade Framework.
 *
 * (c) Jan Mudrak <honzamudrak@gmail.com>
 *
 * This source file is licensed under the Apache License, Version 2.0.
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

return [
    'module' => [
        'name' => 'Aktuality',
        'description' => 'Správa aktualit a jejich publikace.',
    ],

    'actions' => [
        'create' => 'Přidat aktualitu',
        'confirm_create' => 'Vytvořit',
        'edit' => 'Upravit',
        'delete' => 'Smazat',
        'restore' => 'Obnovit',
        'assign_owner' => 'Změnit vlastníka',
        'assign_owner_submit' => 'Změnit vlastníka',
        'owner_assigned' => 'Vlastník aktuality byl změněn',
        'deleted' => 'Aktualita byla smazána',
        'restored' => 'Aktualita byla obnovena jako koncept',
    ],

    'fields' => [
        'title' => 'Titulek aktuality',
        'title_help' => 'Název zobrazovaný ve výpisu a detailu aktuality.',
        'author_name' => 'Autor',
        'author_name_help' => 'Jméno autora, které lze zobrazit u publikované aktuality.',
        'tags' => 'Štítky',
        'tags_help' => 'Slouží k označení a filtrování aktualit. Vyberte existující štítek nebo zadejte nový.',
        'summary' => 'Úvodní text',
        'summary_help' => 'Krátké shrnutí aktuality používané ve veřejném výpisu.',
        'content' => 'Obsah',
        'content_help' => 'Hlavní text aktuality zobrazovaný na detailu.',
        'thumbnail' => 'Hlavní obrázek',
        'recommended' => 'Doporučená aktualita',
        'recommended_help' => 'Aktualita se zobrazí mezi doporučenými.',
        'show_author' => 'Zobrazit autora',
        'show_author_help' => 'U článku se zobrazí jméno autora.',
        'sharing_enabled' => 'Povolit sdílení',
        'sharing_enabled_help' => 'U aktuality se zobrazí tlačítka pro sdílení.',
        'show_published_at' => 'Zobrazit datum publikace',
        'show_published_at_help' => 'Datum bude uvedeno v hlavičce článku.',
        'show_thumbnail' => 'Zobrazit hlavní obrázek',
        'show_thumbnail_help' => 'Hlavní obrázek se zobrazí u aktuality.',
        'show_reading_time' => 'Zobrazit dobu čtení',
        'show_reading_time_help' => 'Automaticky vypočítaná orientační doba čtení.',
        'show_tags' => 'Zobrazit štítky',
        'show_tags_help' => 'Zobrazí štítky vybrané jazykové verze.',
        'publication_state' => 'Stav publikace',
        'published_at' => 'Datum publikace',
        'created_by' => 'Vytvořil',
        'created_at' => 'Vytvořeno',
        'updated_by' => 'Upravil',
        'updated_at' => 'Upraveno',
        'deleted_by' => 'Smazal',
        'deleted_at' => 'Smazáno',
        'owner' => 'Vlastník',
    ],

    'list' => [
        'title' => 'Aktuality',
        'description' => 'Publikované aktuality a koncepty',
        'search' => 'Hledat v aktualitách…',
        'loading' => 'Načítání aktualit…',
        'empty' => 'Zatím žádné aktuality',
        'active' => 'Přehled',
        'deleted' => 'Smazané',
        'untitled_locale' => 'Bez názvu ({locale})',
    ],

    'filters' => [
        'state' => 'Stav publikace',
        'all_states' => 'Všechny stavy publikace',
        'locale' => 'Jazyk',
        'all_locales' => 'Všechny jazyky',
    ],

    'editor' => [
        'title' => 'Upravit aktualitu',
        'create_title' => 'Nová aktualita',
        'content' => 'Obsah',
        'publication' => 'Publikace',
        'ownership' => 'Autorství a vlastnictví',
        'locale' => [
            'label' => 'Jazykové verze',
            'existing_translation' => 'Překlad je k dispozici',
            'new_translation' => 'Překlad chybí',
            'disabled' => 'Jazyk není aktivní',
        ],
        'tabs' => [
            'content' => 'Obsah',
            'settings' => 'Nastavení',
        ],
        'sections' => [
            'localized_content' => 'Obsah',
            'localized_content_help' => 'Základní informace o aktualitě',
            'content' => 'Obsah článku',
            'content_help' => 'Text aktuality',
            'recommendation' => 'Doporučení',
            'recommendation_help' => 'Zobrazení mezi doporučenými aktualitami',
            'display' => 'Nastavení zobrazení',
            'display_help' => 'Zobrazení aktuality',
            'gallery_help' => 'Obrázky v galerii',
            'attachments_help' => 'Soubory ke stažení',
            'publication_help' => 'Stav a datum publikace',
            'ownership_help' => 'Historie změn a vlastník',
            'thumbnail_help' => 'Obrázek v přehledu a při sdílení',
        ],
        'not_implemented' => 'Zatím není k dispozici',
        'thumbnail' => [
            'title' => 'Hlavní obrázek',
            'help' => 'Obrázek se použije jako hlavní náhled aktuality.',
        ],
        'created' => 'Aktualita byla vytvořena',
        'updated' => 'Aktualita byla uložena',
    ],

    'validation' => [
        'translation_required' => 'Zadejte titulek alespoň v jednom jazyce',
        'locale_required' => 'Vyberte jazyk',
        'title_required' => 'Zadejte titulek',
        'title_max_length' => 'Titulek může mít nejvýše 180 znaků',
        'author_max_length' => 'Jméno autora může mít nejvýše 255 znaků',
        'page_title_max_length' => 'Titulek stránky může mít nejvýše 180 znaků',
        'meta_description_max_length' => 'Popis pro vyhledávače může mít nejvýše 255 znaků',
        'keywords_max_length' => 'Klíčová slova mohou mít nejvýše 180 znaků',
        'tag_max_length' => 'Štítek může mít nejvýše 255 znaků',
        'locale_invalid' => 'Vybraný jazyk není aktivní',
        'publication_invalid' => 'Vyberte platný stav publikace',
        'owner_invalid' => 'Vybraný vlastník neexistuje nebo byl smazán',
        'not_found' => 'Aktualita neexistuje',
        'save_failed' => 'Aktualitu se nepodařilo uložit',
    ],

    'confirm' => [
        'delete' => 'Opravdu chcete tuto aktualitu smazat?',
        'restore' => 'Opravdu chcete tuto aktualitu obnovit jako koncept?',
    ],

    'audit' => [
        'events' => [
            'created' => 'Vytvořena aktualita',
            'updated' => 'Upravena aktualita',
            'translation_created' => 'Přidána jazyková verze aktuality',
            'translation_updated' => 'Upravena jazyková verze aktuality',
            'published' => 'Publikována aktualita',
            'unpublished' => 'Aktualita převedena na koncept',
            'deleted' => 'Smazána aktualita',
            'restored' => 'Obnovena aktualita jako koncept',
            'owner_transferred' => 'Změněn vlastník aktuality',
        ],
    ],

    'permissions' => [
        'view' => 'Zobrazit aktuality',
        'view_own' => 'Zobrazit vlastní aktuality',
        'create' => 'Vytvářet aktuality',
        'edit' => 'Upravovat aktuality',
        'edit_own' => 'Upravovat vlastní aktuality',
        'publish' => 'Publikovat aktuality',
        'publish_own' => 'Publikovat vlastní aktuality',
        'delete' => 'Mazat aktuality',
        'delete_own' => 'Mazat vlastní aktuality',
        'restore' => 'Obnovovat aktuality',
        'restore_own' => 'Obnovovat vlastní aktuality',
        'assign_owner' => 'Měnit vlastníka aktualit',
    ],
];
