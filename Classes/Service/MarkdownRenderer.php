<?php

declare(strict_types=1);

namespace Dmf\ChangelogWidget\Service;

use League\CommonMark\GithubFlavoredMarkdownConverter;

/**
 * Converts Markdown (GitHub Flavored) into HTML for display in the changelog widget.
 */
final class MarkdownRenderer
{
    /**
     * Renders the given Markdown source to sanitized-by-convention HTML.
     *
     * Note: raw HTML embedded in the Markdown source is passed through, since the
     * changelog file is expected to be maintained by trusted developers/editors,
     * not by anonymous frontend users. Adjust the "html_input" setting below if the
     * changelog file path can be influenced by untrusted users in your setup.
     *
     * TODO: Cache the rendered HTML (e.g. via TYPO3's caching framework), keyed by
     * the changelog file's path and mtime, to avoid re-parsing on every dashboard
     * render. Skipped for now to keep the initial implementation simple.
     */
    public function render(string $markdown): string
    {
        $converter = new GithubFlavoredMarkdownConverter([
            'html_input' => 'allow',
            'allow_unsafe_links' => false,
        ]);

        return $converter->convert($markdown)->getContent();
    }
}
