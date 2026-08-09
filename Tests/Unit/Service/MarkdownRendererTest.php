<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Tests\Unit\Service;

use Dmf\AnnouncementWidget\Service\AnnouncementImagePathResolver;
use Dmf\AnnouncementWidget\Service\MarkdownRenderer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Resource\ResourceFactory;

final class MarkdownRendererTest extends TestCase
{
    private MarkdownRenderer $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn(null);
        $this->subject = new MarkdownRenderer(new AnnouncementImagePathResolver($resourceFactory));
    }

    #[Test]
    public function rendersHeadlineAsHtml(): void
    {
        self::assertStringContainsString(
            '<h1>Announcement</h1>',
            $this->subject->render('# Announcement')
        );
    }

    #[Test]
    public function rendersGithubFlavoredTaskList(): void
    {
        $html = $this->subject->render("- [x] Done\n- [ ] Open");

        self::assertStringContainsString('type="checkbox"', $html);
        self::assertStringContainsString('checked', $html);
    }

    #[Test]
    public function rendersGithubFlavoredTable(): void
    {
        $markdown = "| A | B |\n| - | - |\n| 1 | 2 |";

        self::assertStringContainsString('<table>', $this->subject->render($markdown));
    }

    #[Test]
    public function stripsRawHtml(): void
    {
        $html = $this->subject->render('<mark>Text</mark>');

        self::assertStringNotContainsString('<mark>', $html);
        self::assertStringNotContainsString('</mark>', $html);
    }
}
