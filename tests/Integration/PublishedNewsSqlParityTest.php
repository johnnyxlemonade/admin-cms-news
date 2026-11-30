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

namespace Lemonade\Cms\News\Tests\Integration;

use Lemonade\Cms\News\Tests\Integration\Support\PublishedNewsIntegrationEnvironment;
use Lemonade\Cms\Routing\Locale\PublicLocaleResolution;
use Lemonade\Framework\Database\Connection\DatabaseDialect;
use Lemonade\Framework\Database\Instrumentation\DatabaseObserverInterface;
use PHPUnit\Framework\TestCase;

/**
 * Protects representative public News reads against accidental SQL changes
 */
final class PublishedNewsSqlParityTest extends TestCase
{
    public function testRepresentativeOperationsPreserveRawSqlAndQueryOrder(): void
    {
        $environment = new PublishedNewsIntegrationEnvironment();

        try {
            $database = $environment->getDatabase();
            $database->statement("INSERT INTO system_language VALUES ('cs',1,1,1)");
            foreach ([1, 2] as $id) {
                $database->statement(
                    'INSERT INTO cms_news_article (id,recommended,created_at,updated_at) VALUES (?,?,?,?)',
                    [$id, $id === 1 ? 1 : 0, '2026-01-01 00:00:00', '2026-01-02 00:00:00'],
                );
                $database->statement(
                    'INSERT INTO cms_news_article_translation (article_id,locale,publication_state,title,published_at,created_at,updated_at) VALUES (?,?,?,?,?,?,?)',
                    [$id, 'cs', 2, 'News ' . $id, '2026-01-0' . $id . ' 10:00:00', '2026-01-01 00:00:00', '2026-01-03 00:00:00'],
                );
                $database->statement(
                    'INSERT INTO cms_route (module_code,entity_id,locale,path,created_at,updated_at,deleted_at) VALUES (?,?,?,?,?,?,NULL)',
                    ['cms.news', $id, 'cs', 'news-' . $id, '2026-01-01 00:00:00', '2026-01-04 00:00:00'],
                );
            }
            $translation = $database->table('cms_news_article_translation')->where('article_id', 1)->first();
            self::assertNotNull($translation);
            $database->statement(
                'INSERT INTO cms_news_article_translation_tag (translation_id,name,sort_order,created_at,updated_at) VALUES (?,?,?,?,?)',
                [(int) $translation['id'], 'featured', 0, '2026-01-01 00:00:00', '2026-01-01 00:00:00'],
            );

            $reader = $environment->createReader();
            $locale = PublicLocaleResolution::route('cs', 'cs', 'news-1');
            $operations = [
                'record' => static fn() => $reader->record(1, $locale),
                'collection' => static fn() => $reader->collection($locale, page: 1, perPage: 10, tag: 'featured', recommended: true),
                'latest' => static fn() => $reader->latest($locale, 2, 'featured'),
                'others' => static fn() => $reader->others(1, $locale, 2),
                'recommended' => static fn() => $reader->recommended($locale, 2),
                'sitemap' => static fn() => iterator_to_array($reader->sitemapEntries($locale)),
            ];
            $queriesByOperation = [];

            foreach ($operations as $name => $operation) {
                $observer = new class implements DatabaseObserverInterface {
                    /** @var list<array{sql:string,bindings:array<int|string,mixed>,fingerprint:string}> */
                    public array $queries = [];

                    public function queryCompleted(string $sql, float $durationMs, bool $successful, array $bindings = [], ?DatabaseDialect $dialect = null): void
                    {
                        $this->queries[] = [
                            'sql' => $sql,
                            'bindings' => $bindings,
                            'fingerprint' => hash('sha256', $sql),
                        ];
                    }

                    public function connectionCompleted(float $durationMs, bool $successful): void {}
                };

                $environment->getInstrumentation()->collect(
                    static function () use ($operation): void {
                        $operation();
                    },
                    $observer,
                );
                $queriesByOperation[$name] = $observer->queries;
            }

            $expectedFingerprints = [
                'record' => [
                    '5404b950d6e1d97e7c765c9a75c971a754ca71780133d067276f75239c2ae3c8',
                    'fb6dd66954fca888f92eb8012df9d372b752e860432db1a023abff7713b5f58d',
                    'b8e18085727b07c17bf894d82f7b5acac0200c5f01effdcd8294cde9f2ea44f0',
                ],
                'collection' => [
                    'a545063f3c4506829f918d73a2315f0c6623f8f3ab999fe0d2a3d5298ccf2da9',
                    '9aba8272ab04865cbd35fce138eac1e6b00cdb30385504ea932133816b22967e',
                    'fb6dd66954fca888f92eb8012df9d372b752e860432db1a023abff7713b5f58d',
                    'b8e18085727b07c17bf894d82f7b5acac0200c5f01effdcd8294cde9f2ea44f0',
                ],
                'latest' => [
                    '40ae81461787635a40f8733f091bcda99c54f995c28a0100cca813b0b1f9e78c',
                    'fb6dd66954fca888f92eb8012df9d372b752e860432db1a023abff7713b5f58d',
                    'b8e18085727b07c17bf894d82f7b5acac0200c5f01effdcd8294cde9f2ea44f0',
                ],
                'others' => [
                    'edf8888062a0f8e50c75a4598a0aff3fda419a3b36feedf183a601c421ad03b5',
                    'fb6dd66954fca888f92eb8012df9d372b752e860432db1a023abff7713b5f58d',
                    'b8e18085727b07c17bf894d82f7b5acac0200c5f01effdcd8294cde9f2ea44f0',
                ],
                'recommended' => [
                    'bc0ed9f450692e8bb5dcd297548ae77d0f224280f35b7cb821a7004cda9678ae',
                    'fb6dd66954fca888f92eb8012df9d372b752e860432db1a023abff7713b5f58d',
                    'b8e18085727b07c17bf894d82f7b5acac0200c5f01effdcd8294cde9f2ea44f0',
                ],
                'sitemap' => [
                    'c27ee84b0ac11907f8cacc4c9c134aba6c3be8f346bdaa6711e36ac173bcbb64',
                ],
            ];
            $actualFingerprints = array_map(
                static fn(array $queries): array => array_column($queries, 'fingerprint'),
                $queriesByOperation,
            );

            self::assertSame($expectedFingerprints, $actualFingerprints);
            self::assertCount(3, $queriesByOperation['record']);
            self::assertCount(4, $queriesByOperation['collection']);
            self::assertCount(3, $queriesByOperation['latest']);
            self::assertCount(3, $queriesByOperation['others']);
            self::assertCount(3, $queriesByOperation['recommended']);
            self::assertCount(1, $queriesByOperation['sitemap']);
        } finally {
            $environment->close();
        }
    }
}
