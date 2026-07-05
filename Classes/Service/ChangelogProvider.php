<?php

declare(strict_types=1);

namespace Dmf\ChangelogWidget\Service;

use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationExtensionNotConfiguredException;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationPathDoesNotExistException;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Reads the configured changelog Markdown file and provides its raw content.
 */
final class ChangelogProvider
{
    private const EXTENSION_KEY = 'changelog_widget';

    public function __construct(
        private readonly ExtensionConfiguration $extensionConfiguration,
    ) {}

    /**
     * @throws \RuntimeException if the configured file path is empty, cannot be resolved or is not readable.
     */
    public function getMarkdown(): string
    {
        $configuredPath = $this->getConfiguredFilePath();

        if ($configuredPath === '') {
            throw new \RuntimeException(
                'No changelog file path has been configured for EXT:changelog_widget. '
                . 'Please set "changelogFilePath" in the extension configuration.',
                1751000001
            );
        }

        $absoluteFilePath = GeneralUtility::getFileAbsFileName($configuredPath);

        if ($absoluteFilePath === '' || !is_file($absoluteFilePath) || !is_readable($absoluteFilePath)) {
            throw new \RuntimeException(
                sprintf(
                    'The configured changelog file "%s" could not be found or is not readable.',
                    $configuredPath
                ),
                1751000002
            );
        }

        $content = file_get_contents($absoluteFilePath);

        if ($content === false) {
            throw new \RuntimeException(
                sprintf('The configured changelog file "%s" could not be read.', $configuredPath),
                1751000003
            );
        }

        return $content;
    }

    private function getConfiguredFilePath(): string
    {
        try {
            $path = $this->extensionConfiguration->get(self::EXTENSION_KEY, 'changelogFilePath');
        } catch (
            ExtensionConfigurationExtensionNotConfiguredException
            | ExtensionConfigurationPathDoesNotExistException
        ) {
            return '';
        }

        return is_string($path) ? trim($path) : '';
    }
}
