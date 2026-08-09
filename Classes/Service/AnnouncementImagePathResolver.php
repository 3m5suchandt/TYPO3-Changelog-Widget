<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Service;

use League\CommonMark\Event\DocumentParsedEvent;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\ProcessedFile;
use TYPO3\CMS\Core\Resource\ResourceFactory;

/**
 * Resolves Markdown image sources against TYPO3's File Abstraction Layer so
 * announcement authors can reference images the same way they would anywhere else
 * in TYPO3: as a plain `fileadmin/...` path, a FAL combined identifier
 * (`1:...`) or an extension resource (`EXT:ext_key/...`).
 *
 * Any such reference that resolves to a public file is rewritten to its
 * public URL - this includes fileadmin/, other FAL storages, and extension
 * resources addressed via EXT:. Unresolvable references and folders are left
 * untouched, which means they stay as-is (a broken image reference for
 * anything that can't be resolved).
 *
 * External URLs (http://, https://, protocol-relative //) are left untouched
 * as well: ResourceFactory::retrieveFileOrFolderObject() safely returns null
 * for those without any side effect, so they simply fall through to the same
 * "leave as-is" path and render as a normal <img> tag - there is no FAL
 * resource to resolve them against, but nothing prevents a browser from
 * loading them either.
 *
 * Note: this only rewrites Markdown image syntax (`![alt](path)`). Raw
 * `<img>` HTML embedded in the announcement is stripped by MarkdownRenderer's
 * "html_input" => "strip" setting before it ever reaches this resolver.
 */
final class AnnouncementImagePathResolver
{
    public function __construct(
        private readonly ResourceFactory $resourceFactory,
    ) {}

    public function __invoke(DocumentParsedEvent $event): void
    {
        foreach ($event->getDocument()->iterator() as $node) {
            if (!$node instanceof Image) {
                continue;
            }

            $publicUrl = $this->resolvePublicUrl($node->getUrl());

            if ($publicUrl !== null) {
                $node->setUrl($publicUrl);
            }
        }
    }

    private function resolvePublicUrl(string $reference): ?string
    {
        try {
            $resource = $this->resourceFactory->retrieveFileOrFolderObject($reference);
        } catch (\Exception) {
            // Unresolvable, private, or otherwise invalid reference: leave the
            // original Markdown source untouched rather than failing the render.
            return null;
        }

        if (!$resource instanceof File && !$resource instanceof ProcessedFile) {
            return null;
        }

        return $resource->getPublicUrl();
    }
}
