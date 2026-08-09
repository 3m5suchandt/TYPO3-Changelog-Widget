<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Widget;

use Dmf\AnnouncementWidget\Service\AnnouncementProvider;
use Dmf\AnnouncementWidget\Service\MarkdownRenderer;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Dashboard\Widgets\AdditionalCssInterface;
use TYPO3\CMS\Dashboard\Widgets\RequestAwareWidgetInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetInterface;

/**
 * Dashboard widget that renders the content of a configurable Markdown file
 * (see EXT:announcement_widget extension configuration) as an announcement board.
 */
final class AnnouncementWidget implements WidgetInterface, RequestAwareWidgetInterface, AdditionalCssInterface
{
    private ServerRequestInterface $request;

    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly AnnouncementProvider $announcementProvider,
        private readonly MarkdownRenderer $markdownRenderer,
        private readonly array $options = [],
    ) {}

    public function setRequest(ServerRequestInterface $request): void
    {
        $this->request = $request;
    }

    public function renderWidgetContent(): string
    {
        $view = $this->backendViewFactory->create($this->request, ['typo3/cms-dashboard', 'dmf/announcement-widget']);

        try {
            $markdown = $this->announcementProvider->getMarkdown();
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

        return $view->render('Widget/AnnouncementWidget');
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getCssFiles(): array
    {
        return [
            'EXT:announcement_widget/Resources/Public/Css/announcement-widget.css',
        ];
    }
}
