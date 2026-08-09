<?php

declare(strict_types=1);

namespace Dmf\AnnouncementWidget\Tests\Unit\Service;

use Dmf\AnnouncementWidget\Service\AnnouncementImagePathResolver;
use Dmf\AnnouncementWidget\Service\MarkdownRenderer;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Resource\Exception\ResourceDoesNotExistException;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\Folder;
use TYPO3\CMS\Core\Resource\ResourceFactory;

final class AnnouncementImagePathResolverTest extends TestCase
{
    private function createRenderer(ResourceFactory $resourceFactory): MarkdownRenderer
    {
        return new MarkdownRenderer(new AnnouncementImagePathResolver($resourceFactory));
    }

    #[Test]
    public function rewritesImageToPublicUrlWhenItResolvesUnderFileadmin(): void
    {
        $file = self::createStub(File::class);
        $file->method('getPublicUrl')->willReturn('fileadmin/announcement_widget/screenshot.png');

        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn($file);

        $html = $this->createRenderer($resourceFactory)->render(
            '![Screenshot](fileadmin/announcement_widget/screenshot.png)'
        );

        self::assertStringContainsString('src="fileadmin/announcement_widget/screenshot.png"', $html);
    }

    #[Test]
    public function rewritesImageToPublicUrlWhenResolvedViaExtensionReference(): void
    {
        $file = self::createStub(File::class);
        $file->method('getPublicUrl')->willReturn('typo3conf/ext/announcement_widget/Resources/Public/icon.svg');

        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn($file);

        $html = $this->createRenderer($resourceFactory)->render(
            '![Icon](EXT:announcement_widget/Resources/Public/Icons/Extension.svg)'
        );

        self::assertStringContainsString('src="typo3conf/ext/announcement_widget/Resources/Public/icon.svg"', $html);
    }

    #[Test]
    public function leavesImageUntouchedWhenResolvedFileHasNoPublicUrl(): void
    {
        $file = self::createStub(File::class);
        $file->method('getPublicUrl')->willReturn(null);

        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn($file);

        $html = $this->createRenderer($resourceFactory)->render(
            '![Private](fileadmin/private/secret.png)'
        );

        self::assertStringContainsString('src="fileadmin/private/secret.png"', $html);
    }

    #[Test]
    public function leavesImageUntouchedWhenReferenceCannotBeResolved(): void
    {
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')
            ->willThrowException(new ResourceDoesNotExistException('nope', 1));

        $html = $this->createRenderer($resourceFactory)->render('![Missing](fileadmin/does-not-exist.png)');

        self::assertStringContainsString('src="fileadmin/does-not-exist.png"', $html);
    }

    #[Test]
    public function leavesImageUntouchedWhenReferenceResolvesToAFolder(): void
    {
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')
            ->willReturn(self::createStub(Folder::class));

        $html = $this->createRenderer($resourceFactory)->render('![Folder](fileadmin/some-folder)');

        self::assertStringContainsString('src="fileadmin/some-folder"', $html);
    }

    #[Test]
    public function leavesExternalHttpsImageUntouched(): void
    {
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn(null);

        $html = $this->createRenderer($resourceFactory)->render('![External](https://example.org/image.png)');

        self::assertStringContainsString('src="https://example.org/image.png"', $html);
    }

    #[Test]
    public function leavesExternalHttpImageUntouched(): void
    {
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn(null);

        $html = $this->createRenderer($resourceFactory)->render('![External](http://example.org/image.png)');

        self::assertStringContainsString('src="http://example.org/image.png"', $html);
    }

    #[Test]
    public function leavesProtocolRelativeImageUntouched(): void
    {
        $resourceFactory = self::createStub(ResourceFactory::class);
        $resourceFactory->method('retrieveFileOrFolderObject')->willReturn(null);

        $html = $this->createRenderer($resourceFactory)->render('![External](//example.org/image.png)');

        self::assertStringContainsString('src="//example.org/image.png"', $html);
    }
}
