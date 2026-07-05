<?php

declare(strict_types=1);

namespace Dmf\ChangelogWidget\Tests\Functional\Widget;

use Dmf\ChangelogWidget\Widget\ChangelogWidget;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class ChangelogWidgetTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['dashboard'];

    protected array $testExtensionsToLoad = ['changelog_widget'];

    #[Test]
    public function rendersConfiguredMarkdownFileAsHtml(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['changelog_widget']['changelogFilePath'] =
            'EXT:changelog_widget/Tests/Functional/Widget/Fixtures/changelog-fixture.md';

        $widget = $this->get(ChangelogWidget::class);
        $widget->setRequest($this->createBackendRequest());

        $content = $widget->renderWidgetContent();

        self::assertStringContainsString('<h1>Fixture Changelog</h1>', $content);
        self::assertStringContainsString('type="checkbox"', $content);
    }

    #[Test]
    public function rendersErrorInfoboxWhenConfiguredFileIsMissing(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['changelog_widget']['changelogFilePath'] =
            'EXT:changelog_widget/Resources/Private/Changelog/does-not-exist.md';

        $widget = $this->get(ChangelogWidget::class);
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
