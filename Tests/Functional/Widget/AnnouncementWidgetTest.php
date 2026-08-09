<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Tests\Functional\Widget;

use Dmf\AnnouncementWidget\Widget\AnnouncementWidget;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class AnnouncementWidgetTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['dashboard'];

    protected array $testExtensionsToLoad = ['announcement_widget'];

    #[Test]
    public function rendersConfiguredMarkdownFileAsHtml(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['announcement_widget']['announcementFilePath'] =
            'EXT:announcement_widget/Tests/Functional/Widget/Fixtures/announcement-fixture.md';

        $widget = $this->get(AnnouncementWidget::class);
        $widget->setRequest($this->createBackendRequest());

        $content = $widget->renderWidgetContent();

        self::assertStringContainsString('<h1>Fixture Announcement</h1>', $content);
        self::assertStringContainsString('type="checkbox"', $content);
    }

    #[Test]
    public function rendersErrorInfoboxWhenConfiguredFileIsMissing(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['announcement_widget']['announcementFilePath'] =
            'EXT:announcement_widget/Resources/Private/Announcement/does-not-exist.md';

        $widget = $this->get(AnnouncementWidget::class);
        $widget->setRequest($this->createBackendRequest());

        $content = $widget->renderWidgetContent();

        self::assertStringContainsString('callout', $content);
    }

    private function createBackendRequest(): ServerRequest
    {
        return (new ServerRequest())
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE)
            ->withAttribute('normalizedParams', NormalizedParams::createFromRequest(new ServerRequest()));
    }
}
