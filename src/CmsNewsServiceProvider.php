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

namespace Lemonade\Cms\News;

use Lemonade\Admin\Cms\Content\CmsContentAdminProvider;
use Lemonade\Admin\Cms\Content\CmsContentModuleRegistration;
use Lemonade\Cms\News\Editor\NewsEditor;
use Lemonade\Cms\News\Public\PublishedNewsReadModel;
use Lemonade\Framework\Container\ContainerBuilderInterface;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Core\BootableServiceProviderInterface;
use Lemonade\Framework\Core\ServiceProviderInterface;

/**
 * Connects News to the shared CMS Admin transport and public reader
 */
final readonly class CmsNewsServiceProvider implements ServiceProviderInterface, BootableServiceProviderInterface
{
    /**
     * @var CmsContentModuleRegistration<NewsData>
     */
    private CmsContentModuleRegistration $content;

    private CmsContentAdminProvider $admin;

    /**
     * Prepares cohesive service construction without resolving runtime dependencies
     */
    public function __construct()
    {
        $this->content = new CmsContentModuleRegistration(
            definitionService: 'cms.news.definition',
            contentModelService: 'cms.news.content_model',
            lifecycleService: 'cms.news.lifecycle',
            dataClass: NewsData::class,
            definitionFactory: CmsNewsServiceFactory::makeContentDefinition(...),
        );
        $this->admin = CmsNewsServiceFactory::makeAdminProvider();
    }

    /**
     * Registers News services before the container is frozen
     */
    public function register(ContainerBuilderInterface $container): void
    {
        $container->scoped(PublishedNewsReadModel::class, PublishedNewsReadModel::class);
        $this->content->registerScoped($container);
        $container->scoped(NewsEditor::class, CmsNewsServiceFactory::makeEditor(...));

        $this->admin->register($container);
    }

    /**
     * Connects News resources and Admin contributions after registration
     */
    public function boot(ContainerInterface $container): void
    {
        $this->admin->boot($container);
    }
}
