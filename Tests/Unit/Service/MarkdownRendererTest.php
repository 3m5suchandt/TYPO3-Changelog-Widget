<?php

declare(strict_types=1);

namespace Dmf\ChangelogWidget\Tests\Unit\Service;

use Dmf\ChangelogWidget\Service\MarkdownRenderer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class MarkdownRendererTest extends TestCase
{
    private MarkdownRenderer $subject;

    protected function setUp(): void
    {
        parent::setUp();
        $this->subject = new MarkdownRenderer();
    }

    #[Test]
    public function rendersHeadlineAsHtml(): void
    {
        self::assertStringContainsString(
            '<h1>Changelog</h1>',
            $this->subject->render('# Changelog')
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
}
