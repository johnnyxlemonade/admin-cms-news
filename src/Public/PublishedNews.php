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

namespace Lemonade\Cms\News\Public;

use DateTimeImmutable;
use Lemonade\Admin\File\FileMetadata;
use Lemonade\Admin\File\PublishedMedia;
use Lemonade\Admin\File\PublishedMediaInterface;
use Lemonade\Cms\Content\PublishedContentInterface;
use Lemonade\Cms\Content\PublishedEditorialContent;
use Lemonade\Cms\Content\PublishedIdentity;
use Lemonade\Cms\Content\PublishedPresentation;
use Lemonade\Cms\Content\PublishedPublication;
use Lemonade\Cms\Content\PublishedSeo;

/**
 * Represents one publicly visible News translation with its system media
 */
final readonly class PublishedNews implements PublishedContentInterface, PublishedMediaInterface
{
    public function __construct(
        private PublishedIdentity $identity,
        private PublishedEditorialContent $content,
        private PublishedSeo $seo,
        private PublishedPublication $publication,
        private PublishedPresentation $presentation,
        private PublishedMedia $media,
    ) {}

    /**
     * Returns the stable News identifier
     */
    public function getId(): int
    {
        return $this->identity->getId();
    }

    /**
     * Returns the published content locale
     */
    public function getLocale(): string
    {
        return $this->identity->getLocale();
    }

    /**
     * Returns the localized title
     */
    public function getTitle(): string
    {
        return $this->content->getTitle();
    }

    /**
     * Returns the optional system summary
     */
    public function getSummary(): ?string
    {
        return $this->content->getSummary();
    }

    /**
     * Returns the optional system rich-text content
     */
    public function getContent(): ?string
    {
        return $this->content->getContent();
    }

    /**
     * Returns the optional SEO page title
     */
    public function getPageTitle(): ?string
    {
        return $this->seo->getPageTitle();
    }

    /**
     * Returns the optional SEO meta description
     */
    public function getMetaDescription(): ?string
    {
        return $this->seo->getMetaDescription();
    }

    /**
     * Returns the optional SEO keywords
     */
    public function getKeywords(): ?string
    {
        return $this->seo->getKeywords();
    }

    /**
     * Returns the start of public visibility
     */
    public function getPublishedAt(): DateTimeImmutable
    {
        return $this->publication->getPublishedAt();
    }

    /**
     * Returns the last translation update time
     */
    public function getUpdatedAt(): DateTimeImmutable
    {
        return $this->publication->getUpdatedAt();
    }

    /**
     * Returns the localized canonical URL path
     */
    public function getPublicUrl(): string
    {
        return $this->identity->getPublicUrl();
    }

    /**
     * Returns the author name when author display is enabled
     */
    public function getAuthorName(): ?string
    {
        return $this->presentation->isAuthorShown()
            ? $this->content->getAuthorName()
            : null;
    }

    /**
     * Returns localized tags when tag display is enabled
     *
     * @return list<string>
     */
    public function getTags(): array
    {
        return $this->presentation->areTagsShown()
            ? $this->content->getTags()
            : [];
    }

    /**
     * Reports whether the article is recommended
     */
    public function isRecommended(): bool
    {
        return $this->presentation->isRecommended();
    }

    public function getPresentation(): PublishedPresentation
    {
        return $this->presentation;
    }

    /**
     * Reports whether the author is shown
     */
    public function isAuthorShown(): bool
    {
        return $this->presentation->isAuthorShown();
    }

    /**
     * Reports whether sharing is enabled
     */
    public function isSharingEnabled(): bool
    {
        return $this->presentation->isSharingEnabled();
    }

    /**
     * Reports whether the publication date is shown
     */
    public function isPublishedAtShown(): bool
    {
        return $this->presentation->isPublishedAtShown();
    }

    /**
     * Reports whether the thumbnail is shown
     */
    public function isThumbnailShown(): bool
    {
        return $this->presentation->isThumbnailShown();
    }

    /**
     * Reports whether reading time is shown
     */
    public function isReadingTimeShown(): bool
    {
        return $this->presentation->isReadingTimeShown();
    }

    /**
     * Reports whether tags are shown
     */
    public function isTagsShown(): bool
    {
        return $this->presentation->areTagsShown();
    }

    /**
     * Returns the thumbnail image when display is enabled and the file is readable
     */
    public function getThumbnail(): ?FileMetadata
    {
        return $this->presentation->isThumbnailShown()
            ? $this->media->getThumbnail()
            : null;
    }

    /**
     * Returns gallery images in their stored order
     *
     * @return list<FileMetadata>
     */
    public function getGallery(): array
    {
        return $this->media->getGallery();
    }

    /**
     * Returns attachments in their stored order
     *
     * @return list<FileMetadata>
     */
    public function getAttachments(): array
    {
        return $this->media->getAttachments();
    }
}
