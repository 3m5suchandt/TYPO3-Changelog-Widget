<?php

declare(strict_types=1);

namespace Dmf\ChangelogWidget\Widget;

use Dmf\ChangelogWidget\Service\ChangelogProvider;
use Dmf\ChangelogWidget\Service\MarkdownRenderer;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Dashboard\Widgets\AdditionalCssInterface;
use TYPO3\CMS\Dashboard\Widgets\RequestAwareWidgetInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetInterface;

/**
 * Dashboard widget that renders the latest changelog entries from a
 * configurable Markdown file (see EXT:changelog_widget extension configuration).
 */
final class ChangelogWidget implements WidgetInterface, RequestAwareWidgetInterface, AdditionalCssInterface
{
    private ServerRequestInterface $request;

    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly ChangelogProvider $changelogProvider,
        private readonly MarkdownRenderer $markdownRenderer,
        private readonly array $options = [],
    ) {}

    public function setRequest(ServerRequestInterface $request): void
    {
        $this->request = $request;
    }

    public function renderWidgetContent(): string
    {
        // Explicit package names (composer names, not extension keys) are needed here:
        // passing any package names skips the factory's route-based auto-detection, so
        // 'typo3/cms-dashboard' must be listed explicitly to keep resolving the default
        // "Widget/Widget" layout (which lives in EXT:dashboard, not EXT:backend), in
        // addition to 'dmf/changelog-widget' for this extension's own template.
        $view = $this->backendViewFactory->create($this->request, ['typo3/cms-dashboard', 'dmf/changelog-widget']);

        try {
            $markdown = $this->changelogProvider->getMarkdown();
            $view->assignMultiple([
                'content' => $this->markdownRenderer->render($markdown),
                'options' => $this->options,
                'configuration' => $this->configuration,
            ]);
        } catch (\RuntimeException $exception) {
            $view->assignMultiple([
                'error' => $exception->getMessage(),
                'options' => $this->options,
                'configuration' => $this->configuration,
            ]);
        }

        return $view->render('Widget/ChangelogWidget');
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getCssFiles(): array
    {
        return [
            'EXT:changelog_widget/Resources/Public/Css/changelog-widget.css',
        ];
    }
}
