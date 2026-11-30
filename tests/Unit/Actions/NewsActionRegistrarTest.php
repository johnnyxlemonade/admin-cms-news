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

namespace Lemonade\Cms\News\Tests\Unit\Actions;

use Lemonade\Admin\Action\ModuleActionRegistry;
use Lemonade\Cms\News\CmsNewsServiceFactory;
use PHPUnit\Framework\TestCase;

/**
 * Verifies explicit News action registration and permission boundaries
 */
final class NewsActionRegistrarTest extends TestCase
{
    /**
     * Verifies URL and ownership actions independently from editor save
     */
    public function testRegistersIndependentUrlChangeAction(): void
    {
        $actions = new ModuleActionRegistry();
        CmsNewsServiceFactory::makeAdminProvider()->registerActions($actions);

        self::assertTrue($actions->has('cms.news', 'change-url'));
        self::assertSame(
            'cms.news.edit_own',
            $actions->action('cms.news', 'change-url')['definition']->permission(),
        );
        self::assertTrue($actions->has('cms.news', 'assign-owner'));
    }
}
