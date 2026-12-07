# Lemonade CMS News

[![Tests](https://img.shields.io/github/actions/workflow/status/johnnyxlemonade/admin-cms-news/phpunit.yml?branch=main&label=Tests&logo=githubactions&logoColor=white&labelColor=0f766e)](https://github.com/johnnyxlemonade/admin-cms-news/actions/workflows/phpunit.yml)
[![PHP 8.3–8.6](https://img.shields.io/badge/PHP-8.3%20%7C%208.4%20%7C%208.5%20%7C%208.6-777BB4?logo=php&logoColor=white)](#requirements)
[![PHPStan](https://img.shields.io/github/actions/workflow/status/johnnyxlemonade/admin-cms-news/phpstan.yml?branch=main&label=PHPStan&logo=php&logoColor=white&labelColor=5b4baf)](https://github.com/johnnyxlemonade/admin-cms-news/actions/workflows/phpstan.yml)
[![License](https://img.shields.io/badge/license-Apache--2.0-green.svg)](LICENSE)

Manage localized news in Lemonade Admin, including publication dates,
recommendations, SEO, tags and media. The host renders public articles and lists.

## Requirements

- PHP 8.3 or newer, tested on PHP 8.3–8.6.
- Lemonade Framework and CMS Core `^1.0`, and Admin Platform `^1.2`.

## Installation

```bash
composer require johnnyxlemonade/admin-cms-news:^1.0
```

Composer discovers the module automatically. Run the host's migrations,
permission sync and Admin asset publication, then grant the module permissions
to the appropriate roles. Open `<admin-base>/cms/news` to manage news.

## Public news

Inject [PublishedNewsReadModel](src/Public/PublishedNewsReadModel.php) and pass
the `PublicLocaleResolution` from CMS routing.

```php
$article = $news->record($articleId, $locale);

$page = $news->collection(
    locale: $locale,
    page: $pageNumber,
    perPage: 12,
    tag: $tag,
    search: $query,
    publishedAt: ['from' => '2026-01-01', 'to' => '2026-12-31'],
    sortBy: 'publishedAt',
    sortDirection: 'desc',
);

foreach ($page->getItems() as $item) {
    $title = $item->getTitle();
    $url = $item->getPublicUrl();
    $thumbnail = $item->getThumbnail();
}

$pagination = $page->getPagination('/news', query: ['tag' => $tag]);
```

Reads return active articles with a published translation in an enabled locale
once its publication time is reached and its canonical route is active.
Use `latest()`, `recommended()` or `others()`
for short lists and `languageAlternatives()` for localized canonical URLs.
`sitemapEntries()` supplies URLs and update times for the host's sitemap.
`isPublicInAnyLocale()` checks whether a file's article owner is public.

## Development

```bash
composer install
composer qa
```

Database integration tests run separately against a dedicated
`cms_news_test_*` database.

## License

[Apache License 2.0](LICENSE)
