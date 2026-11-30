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
        'name' => 'News',
        'description' => 'Manage and publish news articles.',
    ],

    'actions' => [
        'create' => 'Add news article',
        'confirm_create' => 'Create',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'restore' => 'Restore',
        'assign_owner' => 'Change owner',
        'assign_owner_submit' => 'Change owner',
        'owner_assigned' => 'News article owner changed',
        'deleted' => 'News article deleted',
        'restored' => 'News article restored as a draft',
    ],

    'fields' => [
        'title' => 'Article title',
        'title_help' => 'The title shown in news listings and on the article page.',
        'author_name' => 'Author',
        'author_name_help' => 'The author name that can be shown on a published article.',
        'tags' => 'Tags',
        'tags_help' => 'Used to label and filter news articles. Select an existing tag or enter a new one.',
        'summary' => 'Summary',
        'summary_help' => 'A short summary used in public news listings.',
        'content' => 'Content',
        'content_help' => 'The main article text shown on its detail page.',
        'thumbnail' => 'Thumbnail',
        'recommended' => 'Recommended article',
        'recommended_help' => 'Show this article among recommended articles.',
        'show_author' => 'Show author',
        'show_author_help' => 'The article displays the author name.',
        'sharing_enabled' => 'Enable sharing',
        'sharing_enabled_help' => 'Show sharing buttons on the article.',
        'show_published_at' => 'Show publication date',
        'show_published_at_help' => 'The date appears in the article header.',
        'show_thumbnail' => 'Show thumbnail',
        'show_thumbnail_help' => 'Show the main image on the article page.',
        'show_reading_time' => 'Show reading time',
        'show_reading_time_help' => 'Automatically calculated approximate reading time.',
        'show_tags' => 'Show tags',
        'show_tags_help' => 'Show tags for the selected language.',
        'publication_state' => 'Publication status',
        'published_at' => 'Publication date',
        'created_by' => 'Created by',
        'created_at' => 'Created',
        'updated_by' => 'Last updated by',
        'updated_at' => 'Updated',
        'deleted_by' => 'Deleted by',
        'deleted_at' => 'Deleted',
        'owner' => 'Owner',
    ],

    'list' => [
        'title' => 'News',
        'description' => 'Published articles and drafts',
        'search' => 'Search news…',
        'loading' => 'Loading news…',
        'empty' => 'No news articles yet',
        'active' => 'Overview',
        'deleted' => 'Deleted',
        'untitled_locale' => 'Untitled ({locale})',
    ],

    'filters' => [
        'state' => 'Publication status',
        'all_states' => 'All publication statuses',
        'locale' => 'Language',
        'all_locales' => 'All languages',
    ],

    'editor' => [
        'title' => 'Edit news article',
        'create_title' => 'New news article',
        'content' => 'Content',
        'publication' => 'Publication',
        'ownership' => 'Authorship and ownership',
        'locale' => [
            'label' => 'Language versions',
            'existing_translation' => 'Translation available',
            'new_translation' => 'Translation missing',
            'disabled' => 'Language unavailable',
        ],
        'tabs' => [
            'content' => 'Content',
            'settings' => 'Settings',
        ],
        'sections' => [
            'localized_content' => 'Content',
            'localized_content_help' => 'Article details',
            'content' => 'Article content',
            'content_help' => 'Article text',
            'recommendation' => 'Recommendation',
            'recommendation_help' => 'Show among recommended articles',
            'display' => 'Display settings',
            'display_help' => 'Article display options',
            'gallery_help' => 'Gallery images',
            'attachments_help' => 'Downloadable files',
            'publication_help' => 'Publication status and date',
            'ownership_help' => 'Change history and owner',
            'thumbnail_help' => 'Image in listings and shared links',
        ],
        'not_implemented' => 'Not available yet',
        'thumbnail' => [
            'title' => 'Main image',
            'help' => 'Used in listings and shared links.',
        ],
        'created' => 'News article created',
        'updated' => 'News article saved',
    ],

    'validation' => [
        'translation_required' => 'Enter a title in at least one language',
        'locale_required' => 'Select a language',
        'title_required' => 'Title is required',
        'title_max_length' => 'Title must be 180 characters or fewer',
        'author_max_length' => 'Author name must be 255 characters or fewer',
        'page_title_max_length' => 'Page title must be 180 characters or fewer',
        'meta_description_max_length' => 'Meta description must be 255 characters or fewer',
        'keywords_max_length' => 'Keywords must be 180 characters or fewer',
        'tag_max_length' => 'Each tag must be 255 characters or fewer',
        'locale_invalid' => 'The selected language is not enabled',
        'publication_invalid' => 'Select a valid publication status',
        'owner_invalid' => 'The selected owner does not exist or has been deleted',
        'not_found' => 'The news article does not exist',
        'save_failed' => 'The news article could not be saved',
    ],

    'confirm' => [
        'delete' => 'Delete this news article?',
        'restore' => 'Restore this news article as a draft?',
    ],

    'audit' => [
        'events' => [
            'created' => 'News article created',
            'updated' => 'News article updated',
            'translation_created' => 'News article translation added',
            'translation_updated' => 'News article translation updated',
            'published' => 'News article published',
            'unpublished' => 'News article moved to draft',
            'deleted' => 'News article deleted',
            'restored' => 'News article restored as a draft',
            'owner_transferred' => 'News article owner changed',
        ],
    ],

    'permissions' => [
        'view' => 'View news articles',
        'view_own' => 'View own news articles',
        'create' => 'Create news articles',
        'edit' => 'Edit news article',
        'edit_own' => 'Edit own news articles',
        'publish' => 'Publish news articles',
        'publish_own' => 'Publish own news articles',
        'delete' => 'Delete news articles',
        'delete_own' => 'Delete own news articles',
        'restore' => 'Restore news articles',
        'restore_own' => 'Restore own news articles',
        'assign_owner' => 'Change news article owners',
    ],
];
