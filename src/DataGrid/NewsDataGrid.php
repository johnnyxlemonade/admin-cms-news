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

namespace Lemonade\Cms\News\DataGrid;

use DateTimeImmutable;
use Lemonade\Admin\Action\Presentation\ModuleActionPresentationFactory;
use Lemonade\Admin\Authorization\AuthorizationService;
use Lemonade\Admin\Cms\Content\CmsContentDataGrid;
use Lemonade\Admin\DataGrid\Action\DataGridRowActionDefinition;
use Lemonade\Admin\DataGrid\Cell\ScalarCell;
use Lemonade\Admin\DataGrid\Cell\StackedCell;
use Lemonade\Admin\DataGrid\Cell\StatusCell;
use Lemonade\Admin\DataGrid\Cell\StatusVariant;
use Lemonade\Admin\DataGrid\Cell\ThumbnailCell;
use Lemonade\Admin\DataGrid\Contract\DataGridProviderInterface;
use Lemonade\Admin\DataGrid\DataGridColumnDefinition;
use Lemonade\Admin\DataGrid\DataGridDefinition;
use Lemonade\Admin\DataGrid\DataGridFilterDefinition;
use Lemonade\Admin\DataGrid\DataGridResult;
use Lemonade\Admin\DataGrid\DataGridRowDefinition;
use Lemonade\Admin\DataGrid\Query\DataGridQuery;
use Lemonade\Admin\Icon\AdminIcon;
use Lemonade\Admin\Localization\LanguageRegistry;
use Lemonade\Admin\Module\AdminModuleRouteResolver;
use Lemonade\Admin\Presentation\AdminThumbnailComponent;
use Lemonade\Admin\Presentation\Models\AdminFileModel;
use Lemonade\Admin\Select\SelectOptionDefinition;
use Lemonade\Admin\Select\StaticSelectOptionSource;
use Lemonade\Cms\CmsPublicationState;
use Lemonade\Cms\Content\CmsContentReadModel;
use Lemonade\Framework\Localization\TranslatorInterface;
use Lemonade\Framework\Routing\UrlGenerator;

/**
 * Projects News articles into the shared Admin DataGrid without per-row queries
 */
final readonly class NewsDataGrid implements DataGridProviderInterface
{
    /**
     * Receives News queries, authorization and grid presentation services
     */
    public function __construct(
        private CmsContentReadModel $news,
        private AuthorizationService $authorization,
        private TranslatorInterface $translator,
        private ModuleActionPresentationFactory $actionPresentation,
        private AdminModuleRouteResolver $routes,
        private UrlGenerator $urls,
        private AdminFileModel $files,
        private AdminThumbnailComponent $thumbnails,
        private LanguageRegistry $languages,
        private CmsContentDataGrid $contentGrid,
    ) {}

    /**
     * Returns the permission required to read the News grid
     */
    public function permission(): string
    {
        return 'cms.news.view_own';
    }

    /**
     * Defines columns, filters and deterministic sorting for News
     */
    public function dataGridDefinition(): DataGridDefinition
    {
        return new DataGridDefinition(
            id: 'cms-news',
            columns: [
                new DataGridColumnDefinition('title', 'news.fields.title', 'title'),
                new DataGridColumnDefinition('state', 'news.fields.publication_state', 'state'),
                new DataGridColumnDefinition('publishedAt', 'news.fields.published_at', 'publishedAt', configurable: true),
                new DataGridColumnDefinition('owner', 'news.fields.owner', class: 'd-none d-xl-table-cell', configurable: true, visibleByDefault: false),
                new DataGridColumnDefinition('createdAt', 'news.fields.created_at', configurable: true, visibleByDefault: false),
                new DataGridColumnDefinition('updatedAt', 'news.fields.updated_at', 'updatedAt', 'd-none d-xl-table-cell', configurable: true, visibleByDefault: false),
                new DataGridColumnDefinition('deletedAt', 'news.fields.deleted_at', configurable: true, visibleByDefault: false),
                new DataGridColumnDefinition('actions', 'admin.common.actions'),
            ],
            searchEnabled: true,
            filters: [
                new DataGridFilterDefinition(
                    key: 'status',
                    optionSource: new StaticSelectOptionSource(
                        options: [
                            new SelectOptionDefinition('active', $this->translator->get('news.list.active')),
                            new SelectOptionDefinition('deleted', $this->translator->get('news.list.deleted')),
                        ],
                    ),
                ),
                new DataGridFilterDefinition('state', new StaticSelectOptionSource([
                    new SelectOptionDefinition('new', $this->translator->get('admin.status.new')),
                    new SelectOptionDefinition('draft', $this->translator->get('admin.status.draft')),
                    new SelectOptionDefinition('published', $this->translator->get('admin.status.published')),
                ])),
                new DataGridFilterDefinition('locale', new StaticSelectOptionSource(array_map(
                    fn(array $language): SelectOptionDefinition => new SelectOptionDefinition($language['code'], $language['name']),
                    $this->news->dataGridLocales(),
                ))),
            ],
            defaultSortKey: 'publishedAt',
            defaultSortDirection: 'desc',
            defaultPageSize: 25,
            maximumPageSize: 100,
            defaultView: 'active',
            showAllView: false,
        );
    }

    /**
     * Returns typed rows from a batched News projection
     */
    public function execute(DataGridQuery $query): DataGridResult
    {
        $canViewAll = $this->authorization->hasPermission('cms.news.view');
        $ownerId = $canViewAll ? null : $this->authorization->currentUserId();
        if (!$canViewAll && $ownerId === null) {
            return new DataGridResult([], $query->page(), $query->pageSize(), 0);
        }
        $page = $this->contentGrid->listForDataGrid(
            $query,
            $this->languages->defaultLocale(),
            $ownerId,
        );
        $featuredImages = $this->files->findForEntities(
            'cms.news',
            array_map(static fn(array $article): int => (int) $article['id'], $page->items()),
            'thumbnail',
        );
        $rows = array_map(
            fn(array $article): DataGridRowDefinition => $this->row(
                $article,
                $featuredImages[(int) $article['id']] ?? null,
            ),
            $page->items(),
        );

        return new DataGridResult($rows, $page->page(), $page->perPage(), $page->total());
    }

    /**
     * Projects one article into an active or deleted grid row
     *
     * @param array<string,mixed> $article
     * @param array{
     *     id:int,
     *     module_code:string,
     *     entity_id:int,
     *     usage:string,
     *     kind:string,
     *     original_filename:string,
     *     display_name:string|null,
     *     caption:string|null,
     *     extension:string,
     *     mime_type:string,
     *     file_size:int,
     *     width:int|null,
     *     height:int|null,
     * }|null $featuredImage
     */
    private function row(array $article, ?array $featuredImage): DataGridRowDefinition
    {
        $articleId = (int) $article['id'];
        $locale = (string) $article['locale'];
        $title = trim((string) ($article['title'] ?? ''));
        $displayTitle = $title === ''
            ? $this->translator->get('admin.datagrid.untitled')
            : $title;
        $deleted = $article['deleted_at'] !== null;
        $ownerId = $article['owner_id'] === null ? null : (int) $article['owner_id'];
        $editable = !$deleted && $this->authorization->canForOwner(
            'cms.news.edit',
            'cms.news.edit_own',
            $ownerId,
        );

        return new DataGridRowDefinition(
            id: $articleId,
            cells: [
                'title' => new ThumbnailCell(
                    value: $displayTitle,
                    thumbnail: $featuredImage === null
                        ? $this->thumbnails->fallback(
                            fallback: null,
                            size: 'compact',
                            shape: 'rounded',
                        )
                        : $this->thumbnails->image(
                            fileId: (int) $featuredImage['id'],
                            alt: $displayTitle,
                            fallback: null,
                            size: 'compact',
                            shape: 'rounded',
                            presentation: 'datagrid',
                        ),
                    secondary: (string) ($article['canonical_path'] ?? ''),
                    url: $editable ? $this->editUrl($articleId, $locale) : null,
                ),
                'state' => new StatusCell(
                    $this->publicationStateLabel((int) $article['publication_state']),
                    (int) $article['publication_state'] === CmsPublicationState::Published->value ? StatusVariant::Success : StatusVariant::Muted,
                ),
                'publishedAt' => new ScalarCell($this->formatDateTime($article['published_at'] ?? null)),
                'owner' => new ScalarCell((string) ($article['owner_name'] ?? '—')),
                'createdAt' => $this->auditMetadataCell($article['created_at'] ?? null, $article['created_by_name'] ?? null),
                'updatedAt' => $this->auditMetadataCell($article['updated_at'] ?? null, $article['updated_by_name'] ?? null),
                'deletedAt' => $this->auditMetadataCell($article['deleted_at'] ?? null, $article['deleted_by_name'] ?? null),
            ],
            actions: $this->rowActions($articleId, $deleted, $locale, $ownerId),
        );
    }

    /**
     * Returns the localized label for a stored publication state
     */
    private function publicationStateLabel(int $value): string
    {
        $state = CmsPublicationState::tryFrom($value) ?? CmsPublicationState::New;

        return $this->translator->get('admin.status.' . match ($state) {
            CmsPublicationState::New => 'new',
            CmsPublicationState::Draft => 'draft',
            CmsPublicationState::Published => 'published',
        });
    }

    /**
     * Offers row actions as presentation after authorization checks
     *
     * @return list<DataGridRowActionDefinition>
     */
    private function rowActions(
        int $articleId,
        bool $deleted,
        string $contentLocale,
        ?int $ownerId,
    ): array {
        $actions = [];
        if (!$deleted && $this->authorization->canForOwner('cms.news.edit', 'cms.news.edit_own', $ownerId)) {
            $actions[] = (new DataGridRowActionDefinition(
                key: 'edit',
                label: $this->translator->get('admin.common.edit'),
                url: $this->editUrl($articleId, $contentLocale),
                method: 'GET',
            ))->withIcon(AdminIcon::PencilSquare);
        }
        $canChangeLifecycle = $deleted
            ? $this->authorization->canForOwner('cms.news.restore', 'cms.news.restore_own', $ownerId)
            : $this->authorization->canForOwner('cms.news.delete', 'cms.news.delete_own', $ownerId);
        if ($canChangeLifecycle) {
            $action = $this->actionPresentation->rowAction(
                moduleCode: 'cms.news',
                action: $deleted ? 'restore' : 'delete',
                entityId: $articleId,
            );
            if ($action !== null) {
                $actions[] = $action;
            }
        }

        return $actions;
    }

    /**
     * Stacks an audit date above the actor name
     */
    private function auditMetadataCell(mixed $date, mixed $actor): StackedCell
    {
        $date = trim((string) $date);
        $actor = trim((string) $actor);

        return new StackedCell(
            value: $this->formatDateTime($date),
            secondary: $date === '' || $actor === '' ? '—' : $actor,
        );
    }

    /**
     * Formats a date without seconds for the Admin UI locale
     */
    private function formatDateTime(mixed $value): string
    {
        $text = trim((string) $value);
        if ($text === '') {
            return '—';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $text);
        if ($date === false) {
            return $text;
        }

        return $date->format(match ($this->translator->locale()) {
            'en' => 'M j, Y H:i',
            default => 'd. m. Y H:i',
        });
    }

    /**
     * Builds the Admin editor URL for a selected content locale
     */
    private function editUrl(int $articleId, string $contentLocale): string
    {
        $url = $this->urls->route(
            $this->routes->managementRouteName('news', 'edit'),
            ['module' => 'news', 'id' => $articleId],
        );

        return $url . '?locale=' . rawurlencode($contentLocale);
    }
}
