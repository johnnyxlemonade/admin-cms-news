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

namespace Lemonade\Cms\News\Tests\Unit;

use DomainException;
use Lemonade\Cms\Content\CmsDomainMapping;
use Lemonade\Cms\News\NewsData;
use PHPUnit\Framework\TestCase;

/**
 * Verifies mapping and validation of News domain values
 */
final class NewsDataTest extends TestCase
{
    public function testMapsAuthorNameToRootColumn(): void
    {
        $data = NewsData::fromEditor(['author_name' => ' Jana ']);
        $mapping = new CmsDomainMapping(NewsData::class);
        self::assertSame([
            'root' => ['author_name' => 'Jana'],
            'localized' => [],
        ], $mapping->values($data));
    }

    public function testRejectsOverlongAuthorWithExistingValidationKey(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('news.validation.author_max_length');
        NewsData::fromEditor(['author_name' => str_repeat('x', 256)]);
    }
}
