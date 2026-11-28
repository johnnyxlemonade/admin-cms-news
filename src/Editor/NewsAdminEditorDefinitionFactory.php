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

namespace Lemonade\Cms\News\Editor;

use Lemonade\Admin\Action\Presentation\AdminActionFormDefinition;
use Lemonade\Admin\Cms\Content\CmsDisplaySettings;
use Lemonade\Admin\Editor\AdminEditor\AdminEditorBuilder;
use Lemonade\Admin\Editor\AdminEditor\AdminEditorDefinition;
use Lemonade\Admin\Editor\AdminEditor\Field\Field;
use Lemonade\Admin\Editor\AdminEditor\Header\AdminEditorHeaderContextDefinition;
use Lemonade\Admin\Editor\AdminEditor\Layout\AdminEditorSidebarDefinition;
use Lemonade\Admin\Editor\AdminEditor\Layout\AdminEditorTab;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsEditorHeader;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsEditorSaveBar;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsMediaSection;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsOwnershipSection;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsPublicationSection;
use Lemonade\Admin\Editor\AdminEditor\Layout\CmsTagsField;
use Lemonade\Admin\Editor\AdminEditor\Layout\FieldColumn;
use Lemonade\Admin\Editor\AdminEditor\Layout\FieldGroupBlock;
use Lemonade\Admin\Editor\AdminEditor\Layout\SectionBlock;
use Lemonade\Admin\Editor\AdminEditor\Layout\SeoSection;
use Lemonade\Admin\Module\AdminModuleRouteResolver;
use Lemonade\Admin\Presentation\AdminFileUploadCollection;
use Lemonade\Framework\Routing\UrlGenerator;

/**
 * Builds the News editor from shared tabs, fields and save controls
 */
final readonly class NewsAdminEditorDefinitionFactory
{
    /**
     * Receives canonical Admin URL and module route services
     */
    public function __construct(
        private UrlGenerator $urls,
        private AdminModuleRouteResolver $routes,
    ) {}

    /**
     * Builds an editor for one content locale and its authorized controls
     *
     * @param array{id:int,translations:list<array<string,mixed>>} $article
     * @param list<string> $tagOptions
     * @param array<int,string> $ownerOptions
     */
    public function create(
        array $article,
        string $contentLocale,
        bool $canPublish,
        bool $canAssignOwner = false,
        array $ownerOptions = [],
        ?AdminEditorHeaderContextDefinition $context = null,
        ?AdminFileUploadCollection $featuredImageUpload = null,
        ?AdminFileUploadCollection $galleryUpload = null,
        ?AdminFileUploadCollection $attachmentUpload = null,
        array $tagOptions = [],
    ): AdminEditorDefinition {
        $articleId = $article['id'];
        $translation = $article['translations'][0] ?? [];
        $indexUrl = $this->urls->route($this->routes->managementRouteName('news', 'index'), ['module' => 'news']);
        $builder = AdminEditorBuilder::create('cms.news')
            ->form($this->editorForm((int) $articleId, $contentLocale))
            ->header(CmsEditorHeader::create('news', $indexUrl, $context))
            ->saveBar(CmsEditorSaveBar::create());
        $builder
            ->tab($this->contentTab($translation, $contentLocale, $tagOptions, $canPublish))
            ->tab(SeoSection::tab(pathPrefix: '/', autoGenerateUrl: trim((string) ($translation['canonical_path'] ?? '')) === ''))
            ->tab(CmsDisplaySettings::tab())
            ->tab(CmsMediaSection::gallery('news', $galleryUpload))
            ->tab(CmsMediaSection::attachments('news', $attachmentUpload));

        $sidebarSections = [];
        $publication = CmsPublicationSection::create('news', $canPublish);
        if ($publication !== null) {
            $sidebarSections[] = $publication;
        }
        $sidebarSections[] = CmsOwnershipSection::create('news', $article, $canAssignOwner, $ownerOptions);
        $thumbnail = CmsMediaSection::thumbnail('news', $featuredImageUpload);
        if ($thumbnail !== null) {
            $sidebarSections[] = $thumbnail;
        }
        $builder->sidebar(new AdminEditorSidebarDefinition($sidebarSections));

        return $builder->build();
    }

    /**
     * Builds the action form used to save an existing article
     */
    private function editorForm(int $articleId, string $contentLocale): AdminActionFormDefinition
    {
        $routeParams = ['module' => 'news', 'id' => $articleId, 'locale' => $contentLocale];

        return new AdminActionFormDefinition(
            id: 'news-editor-form',
            action: $this->urls->route(name: $this->routes->managementRouteName('news', 'update'), params: $routeParams),
            actionUrl: $this->urls->route(name: $this->routes->managementRouteName('news', 'ajax.entity'), params: $routeParams),
            actionKey: 'save',
            novalidate: true,
        );
    }

    /**
     * Builds the localized content and rich-text editor tab
     *
     * @param array<string,mixed> $translation
     * @param list<string> $tagOptions
     */
    private function contentTab(array $translation, string $contentLocale, array $tagOptions, bool $canPublish): AdminEditorTab
    {
        return new AdminEditorTab(
            id: 'content',
            label: '',
            blocks: [
                new SectionBlock(
                    id: 'content-basic',
                    blocks: [
                        Field::hidden('locale')->defaultValue($contentLocale),
                        new FieldGroupBlock([
                            new FieldColumn(
                                Field::text('title', labelKey: 'news.fields.title')
                                    ->required()
                                    ->help('', 'admin.cms_validation.required_help')
                                    ->placeholder('', 'admin.datagrid.untitled')
                                    ->attributes(['maxlength' => '180'] + CmsPublicationSection::requiredAttributes((int) ($translation['publication_state'] ?? 0), $canPublish)),
                                md: 12,
                            ),
                            new FieldColumn(
                                Field::text('author_name', labelKey: 'news.fields.author_name')
                                    ->help('', 'news.fields.author_name_help')
                                    ->attributes(['maxlength' => '255']),
                                md: 12,
                            ),
                            CmsTagsField::column('news', $tagOptions, $translation['tags'] ?? []),
                            new FieldColumn(
                                Field::textarea('summary', labelKey: 'news.fields.summary')
                                    ->help('', 'news.fields.summary_help'),
                                md: 12,
                            ),
                        ]),
                    ],
                    title: '',
                    titleKey: 'news.editor.sections.localized_content',
                    descriptionKey: 'news.editor.sections.localized_content_help',
                ),
                new SectionBlock(
                    id: 'content-body',
                    blocks: [
                        new FieldGroupBlock([
                            new FieldColumn(
                                Field::textarea('content', labelKey: 'news.fields.content')
                                    ->help('', 'news.fields.content_help')
                                    ->richText(imageUpload: true, fileUpload: true),
                                md: 12,
                            ),
                        ]),
                    ],
                    title: '',
                    titleKey: 'news.editor.sections.content',
                    descriptionKey: 'news.editor.sections.content_help',
                ),
            ],
            labelKey: 'news.editor.tabs.content',
            default: true,
        );
    }
}
