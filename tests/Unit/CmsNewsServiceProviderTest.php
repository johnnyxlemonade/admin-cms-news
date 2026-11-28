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

use Lemonade\Admin\Action\ModuleActionRegistry;
use Lemonade\Admin\DataGrid\DataGridRegistry;
use Lemonade\Admin\Editor\EditorRegistry;
use Lemonade\Admin\Localization\ClientTranslationGroupRegistry;
use Lemonade\Admin\Page\ModulePageRegistry;
use Lemonade\Cms\News\CmsNewsServiceProvider;
use Lemonade\Cms\News\Public\PublishedNewsReadModel;
use Lemonade\Framework\Container\Container;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Localization\TranslationResourceRegistry;
use Lemonade\Framework\Routing\RouteRegistrarInterface;
use PHPUnit\Framework\TestCase;

/**
 * Verifies News service registration without activating host public routes
 */
final class CmsNewsServiceProviderTest extends TestCase
{
    /**
     * Verifies existing Admin registries and separate action permissions
     */
    public function testBootRegistersExistingAdminCapabilities(): void
    {
        $grid = new DataGridRegistry();
        $editors = new EditorRegistry();
        $pages = new ModulePageRegistry();
        $actions = new ModuleActionRegistry();
        $groups = new ClientTranslationGroupRegistry();
        $resources = new TranslationResourceRegistry();
        $services = [
            DataGridRegistry::class => $grid,
            EditorRegistry::class => $editors,
            ModulePageRegistry::class => $pages,
            ModuleActionRegistry::class => $actions,
            ClientTranslationGroupRegistry::class => $groups,
            TranslationResourceRegistry::class => $resources,
        ];
        $container = self::createStub(ContainerInterface::class);
        $container->method('get')->willReturnCallback(static fn(string $id): object => $services[$id]);

        (new CmsNewsServiceProvider())->boot($container);

        self::assertSame(\Lemonade\Cms\News\DataGrid\NewsDataGrid::class, $grid->providerServiceId('cms.news'));
        self::assertSame(\Lemonade\Cms\News\Editor\NewsEditor::class, $editors->providerServiceId('cms.news'));
        self::assertSame(\Lemonade\Cms\News\NewsModulePageProvider::class, $pages->indexProviderServiceId('cms.news'));
        self::assertSame(\Lemonade\Cms\News\NewsModulePageProvider::class, $pages->editorProviderServiceId('cms.news'));
        self::assertTrue($groups->has('news'));
        foreach (['create', 'save', 'change-url', 'delete', 'restore', 'assign-owner'] as $action) {
            self::assertTrue($actions->has('cms.news', $action));
        }
        self::assertSame('cms.news.delete_own', $actions->action('cms.news', 'delete')['definition']->permission());
    }

    /**
     * Verifies service registration without public route registrars
     */
    public function testItDoesNotActivatePublicNewsRouting(): void
    {
        $container = new Container();

        (new CmsNewsServiceProvider())->register($container);

        self::assertTrue($container->isBound('admin.cms.news.action.create'));
        self::assertTrue($container->isBound(PublishedNewsReadModel::class));
        self::assertSame([], iterator_to_array($container->tagged(RouteRegistrarInterface::class)));
    }
}
