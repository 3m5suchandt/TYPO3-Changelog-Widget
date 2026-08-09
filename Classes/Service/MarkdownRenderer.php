<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Service;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Converts Markdown (GitHub Flavored) into HTML for display in the announcement widget.
 */
final class MarkdownRenderer
{
    public function __construct(
        private readonly AnnouncementImagePathResolver $imagePathResolver,
    ) {}

    /**
     * Renders the given Markdown source to sanitized HTML.
     *
     * Note: raw HTML embedded in the Markdown source is stripped entirely, so
     * announcement authors are limited to Markdown syntax.
     *
     * TODO: Cache the rendered HTML (e.g. via TYPO3's caching framework), keyed by
     * the announcement file's path and mtime, to avoid re-parsing on every dashboard
     * render. Skipped for now to keep the initial implementation simple.
     */
    public function render(string $markdown): string
    {
        $converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        $converter->getEnvironment()->addEventListener(DocumentParsedEvent::class, $this->imagePathResolver);

        return $converter->convert($markdown)->getContent();
    }
}
