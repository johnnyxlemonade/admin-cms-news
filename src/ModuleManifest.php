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

use Lemonade\Admin\Audit\AuditEventDefinition;
use Lemonade\Admin\Authorization\PermissionDefinition;
use Lemonade\Admin\Icon\AdminIcon;
use Lemonade\Admin\Module\AdminModuleMetadata;
use Lemonade\Admin\Module\AdminNavigationGroup;
use Lemonade\Admin\Module\Contract\AdminModuleDefinitionInterface;
use Lemonade\Admin\Module\Contract\AdminModuleFileCapabilitiesInterface;
use Lemonade\Admin\Modules\Manifest\ModuleManifestInterface;
use Lemonade\Admin\Modules\Migration\ModuleMigrationManifestInterface;
use Lemonade\Admin\Presentation\AdminFileCapabilities;
use Lemonade\Admin\Presentation\AdminFilePresentation;
use Lemonade\Framework\Database\Migration\MigrationInterface;

/**
 * Declares the News module, permissions, file capabilities and migrations
 */
final readonly class ModuleManifest implements
    ModuleManifestInterface,
    ModuleMigrationManifestInterface,
    AdminModuleDefinitionInterface,
    AdminModuleFileCapabilitiesInterface
{
    public const string CODE = 'cms.news';

    /**
     * Returns the stable News module code
     */
    public function code(): string
    {
        return self::CODE;
    }

    /**
     * Returns the translation key for the News module name
     */
    public function labelKey(): string
    {
        return 'news.module.name';
    }

    /**
     * Returns the News runtime provider class
     */
    public function runtimeProvider(): string
    {
        return CmsNewsServiceProvider::class;
    }

    /**
     * Returns migrations for the standard deployment lifecycle
     *
     * @return list<class-string<MigrationInterface>>
     */
    public function migrations(): array
    {
        return [Migrations\CreateNewsArticles::class];
    }

    /**
     * Returns Admin navigation and presentation metadata
     */
    public function adminMetadata(): AdminModuleMetadata
    {
        return new AdminModuleMetadata(
            nameKey: 'news.module.name',
            icon: AdminIcon::Newspaper,
            navigationGroup: AdminNavigationGroup::Cms,
            navigationOrder: 10,
            routeSegment: 'news',
            navigationPermission: 'cms.news.view_own',
            descriptionKey: 'news.module.description',
        );
    }

    /**
     * Returns the system media capabilities of News articles
     */
    public function fileCapabilities(): AdminFileCapabilities
    {
        return new AdminFileCapabilities(
            thumbnail: AdminFilePresentation::Landscape,
            gallery: true,
            attachments: true,
            richTextImages: true,
            richTextFiles: true,
        );
    }

    /**
     * Returns permissions required by News operations
     *
     * @return list<PermissionDefinition>
     */
    public function permissionDefinitions(): array
    {
        return [
            new PermissionDefinition('cms.news.view_own', self::CODE, 'news.permissions.view_own'),
            new PermissionDefinition('cms.news.view', self::CODE, 'news.permissions.view', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.create', self::CODE, 'news.permissions.create', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.edit_own', self::CODE, 'news.permissions.edit_own', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.edit', self::CODE, 'news.permissions.edit', requires: ['cms.news.edit_own', 'cms.news.view']),
            new PermissionDefinition('cms.news.publish_own', self::CODE, 'news.permissions.publish_own', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.publish', self::CODE, 'news.permissions.publish', requires: ['cms.news.publish_own', 'cms.news.view']),
            new PermissionDefinition('cms.news.delete_own', self::CODE, 'news.permissions.delete_own', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.delete', self::CODE, 'news.permissions.delete', requires: ['cms.news.delete_own', 'cms.news.view']),
            new PermissionDefinition('cms.news.restore_own', self::CODE, 'news.permissions.restore_own', requires: ['cms.news.view_own']),
            new PermissionDefinition('cms.news.restore', self::CODE, 'news.permissions.restore', requires: ['cms.news.restore_own', 'cms.news.view']),
            new PermissionDefinition('cms.news.assign_owner', self::CODE, 'news.permissions.assign_owner', requires: ['cms.news.view_own']),
        ];
    }

    /**
     * Returns presentation metadata for News audit events
     *
     * @return list<AuditEventDefinition>
     */
    public function auditEventDefinitions(): array
    {
        return [
            new AuditEventDefinition('created', 'news.audit.events.created', AdminIcon::PlusLg),
            new AuditEventDefinition('updated', 'news.audit.events.updated', AdminIcon::PencilSquare),
            new AuditEventDefinition('translation_created', 'news.audit.events.translation_created', AdminIcon::PlusLg),
            new AuditEventDefinition('translation_updated', 'news.audit.events.translation_updated', AdminIcon::PencilSquare),
            new AuditEventDefinition('published', 'news.audit.events.published', AdminIcon::CheckCircle),
            new AuditEventDefinition('unpublished', 'news.audit.events.unpublished', AdminIcon::PauseCircle),
            new AuditEventDefinition('deleted', 'news.audit.events.deleted', AdminIcon::Trash3),
            new AuditEventDefinition('restored', 'news.audit.events.restored', AdminIcon::ArrowCounterclockwise),
            new AuditEventDefinition('owner_transferred', 'news.audit.events.owner_transferred', AdminIcon::PersonGear),
        ];
    }
}
