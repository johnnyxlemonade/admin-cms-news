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

namespace Lemonade\Cms\News\Tests\Unit\Models;

use Lemonade\Admin\Cms\Content\CmsContentDataGrid;
use Lemonade\Admin\DataGrid\Query\DataGridQuery;
use Lemonade\Cms\Content\CmsContentReadModel;
use Lemonade\Cms\News\CmsNewsServiceFactory;
use Lemonade\Framework\Database\Connection\ConnectionInterface;
use Lemonade\Framework\Database\Database;
use Lemonade\Framework\Database\DatabaseDriverInterface;
use Lemonade\Framework\Database\DatabaseResultInterface;
use PHPUnit\Framework\TestCase;

/**
 * Verifies News-specific SQL mapping into the shared publication lifecycle
 */
final class NewsPublicationContractTest extends TestCase
{
    /**
     * Verifies canonical route projection and search in the DataGrid query
     */
    public function testDataGridReadsCanonicalPathFromCmsRoute(): void
    {
        $capturedSql = [];
        $capturedBindings = [];
        $result = self::createStub(DatabaseResultInterface::class);
        $result->method('row_array')->willReturn(['numrows' => 1]);
        $result->method('result_array')->willReturn([[
            'id' => 7,
            'canonical_path' => 'test',
        ]]);
        $driver = self::createStub(DatabaseDriverInterface::class);
        $driver->method('protect_identifiers')->willReturnCallback(static fn(string $identifier): string => $identifier);
        $driver->method('query')->willReturnCallback(
            static function (string $sql, array $bindings = []) use (&$capturedSql, &$capturedBindings, $result): DatabaseResultInterface {
                $capturedSql[] = $sql;
                $capturedBindings[] = $bindings;

                return $result;
            },
        );

        (new CmsContentDataGrid(new Database(self::createStub(ConnectionInterface::class), $driver), CmsNewsServiceFactory::makeContentDefinition()))->listForDataGrid(new DataGridQuery(
            page: 1,
            pageSize: 25,
            sortKey: 'title',
            sortDirection: 'asc',
            search: 'test',
            filters: ['locale' => 'en'],
        ), 'cs');

        self::assertCount(2, $capturedSql);
        foreach ($capturedSql as $sql) {
            self::assertStringContainsString('LEFT JOIN cms_route AS route', $sql);
            self::assertStringContainsString('JOIN cms_news_article_translation AS t', $sql);
            self::assertStringContainsString('route.module_code = ?', $sql);
            self::assertStringContainsString('t.locale = ?', $sql);
            self::assertStringContainsString('route.path LIKE ?', $sql);
        }
        self::assertContains('en', $capturedBindings[0]);
        self::assertContains('en', $capturedBindings[1]);
        self::assertSame('cms.news', $capturedBindings[0][0]);
        self::assertSame('cms.news', $capturedBindings[1][0]);
        self::assertStringContainsString('route.path AS canonical_path', $capturedSql[1]);
    }

    /**
     * Verifies active locales and disabled locales with existing translations
     */
    public function testDataGridLocalesIncludeDisabledLanguageWithTranslation(): void
    {
        $capturedSql = '';
        $result = self::createStub(DatabaseResultInterface::class);
        $result->method('result_array')->willReturn([
            ['code' => 'cs', 'name' => 'Čeština'],
            ['code' => 'en', 'name' => 'English'],
        ]);
        $driver = self::createStub(DatabaseDriverInterface::class);
        $driver->method('protect_identifiers')->willReturnCallback(static fn(string $identifier): string => $identifier);
        $driver->method('query')->willReturnCallback(
            static function (string $sql) use (&$capturedSql, $result): DatabaseResultInterface {
                $capturedSql = $sql;

                return $result;
            },
        );

        $locales = (new CmsContentReadModel(new Database(self::createStub(ConnectionInterface::class), $driver), CmsNewsServiceFactory::makeContentDefinition()))->dataGridLocales();

        self::assertSame(['cs', 'en'], array_column($locales, 'code'));
        self::assertStringContainsString('LEFT JOIN cms_news_article_translation AS translation ON translation.locale = language.code', $capturedSql);
        self::assertStringContainsString('language.enabled = 1 OR translation.id IS NOT NULL', $capturedSql);
    }

    /**
     * Verifies article identity binding in the editor locale join
     */
    public function testEditorLocalesBindArticleIdentityInJoin(): void
    {
        $capturedSql = '';
        $capturedBindings = [];
        $result = self::createStub(DatabaseResultInterface::class);
        $result->method('result_array')->willReturn([]);
        $driver = self::createStub(DatabaseDriverInterface::class);
        $driver->method('protect_identifiers')->willReturnCallback(static fn(string $identifier): string => $identifier);
        $driver->method('query')->willReturnCallback(
            static function (string $sql, array $bindings = []) use (&$capturedSql, &$capturedBindings, $result): DatabaseResultInterface {
                $capturedSql = $sql;
                $capturedBindings = $bindings;

                return $result;
            },
        );

        (new CmsContentReadModel(new Database(self::createStub(ConnectionInterface::class), $driver), CmsNewsServiceFactory::makeContentDefinition()))->editorLocales(37);

        self::assertStringContainsString('translation.article_id = ?', $capturedSql);
        self::assertSame([37], $capturedBindings);
    }
}
