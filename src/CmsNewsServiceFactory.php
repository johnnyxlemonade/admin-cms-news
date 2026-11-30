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

use Lemonade\Admin\Authorization\AuthorizationService;
use Lemonade\Admin\Cms\Content\CmsContentAdminProvider;
use Lemonade\Admin\Identity\LocalActorGuard;
use Lemonade\Admin\Localization\LanguageRegistry;
use Lemonade\Admin\Module\AdminModuleRouteResolver;
use Lemonade\Cms\Content\CmsContentDefinition;
use Lemonade\Cms\News\DataGrid\NewsDataGrid;
use Lemonade\Cms\News\Editor\NewsEditor;
use Lemonade\Cms\News\Editor\NewsEditorValidationSchema;
use Lemonade\Framework\Container\ContainerInterface;
use Lemonade\Framework\Localization\TranslatorInterface;
use Lemonade\Framework\Routing\UrlGenerator;

/**
 * Constructs the News definition, editor and Admin composition
 *
 * @internal
 */
final readonly class CmsNewsServiceFactory
{
    public static function makeContentDefinition(): CmsContentDefinition
    {
        return new CmsContentDefinition(
            moduleCode: ModuleManifest::CODE,
            entityType: 'cms_news_article',
            rootTable: 'cms_news_article',
            translationTable: 'cms_news_article_translation',
            translationForeignKey: 'article_id',
            tagTable: 'cms_news_article_translation_tag',
            translationUniqueConstraint: 'uq_cms_news_article_translation_locale',
            validationPrefix: 'news',
            dataClass: NewsData::class,
        );
    }

    public static function makeEditor(ContainerInterface $container): NewsEditor
    {
        return new NewsEditor(
            $container->get('cms.news.read'),
            $container->get('cms.news.lifecycle'),
            $container->get(LanguageRegistry::class),
            $container->get(LocalActorGuard::class),
            $container->get(NewsEditorValidationSchema::class),
            $container->get(AdminModuleRouteResolver::class),
            $container->get(UrlGenerator::class),
            $container->get(AuthorizationService::class),
            $container->get(TranslatorInterface::class),
        );
    }

    public static function makeAdminProvider(): CmsContentAdminProvider
    {
        return new CmsContentAdminProvider(
            moduleCode: ModuleManifest::CODE,
            translationGroup: 'news',
            translationPath: __DIR__ . '/Resources/lang',
            dataGridService: NewsDataGrid::class,
            pageService: NewsModulePageProvider::class,
            editorService: NewsEditor::class,
            lifecycleService: 'cms.news.lifecycle',
            contentDefinitionService: 'cms.news.definition',
        );
    }
}
