<?php

declare(strict_types=1);

namespace Manychois\Composery\Runner;

use Manychois\Composery\Environment\ComposerEnvironment;
use Manychois\Composery\Exception\ComposerNotFoundException;

/**
 * Resolves the path to the Composer binary.
 *
 * Resolution order:
 * 1. Explicit path from ComposerEnvironment if set.
 * 2. COMPOSER_HOME environment variable.
 * 3. `which composer` / `where composer`.
 * 4. `composer.phar` in the working directory.
 */
class BinaryLocator
{
    /**
     * Locates the Composer binary for the given environment.
     *
     * @throws ComposerNotFoundException If no Composer binary can be found.
     */
    public function locate(ComposerEnvironment $environment): string
    {
        $path = $this->fromExplicitPath($environment)
            ?? $this->fromComposerHome($environment)
            ?? $this->fromSystemPath()
            ?? $this->fromWorkingDirectory($environment);

        if ($path === null) {
            throw new ComposerNotFoundException(
                'Unable to locate the Composer binary. '
                . 'Provide an explicit binaryPath in ComposerEnvironment, '
                . 'set COMPOSER_HOME, or ensure composer is in your PATH.',
            );
        }

        return $path;
    }

    /**
     * Checks the explicit binary path from the environment.
     */
    private function fromExplicitPath(ComposerEnvironment $environment): ?string
    {
        if ($environment->binaryPath !== null && \is_file($environment->binaryPath)) {
            return $environment->binaryPath;
        }

        return null;
    }

    /**
     * Checks COMPOSER_HOME for a composer binary.
     */
    private function fromComposerHome(ComposerEnvironment $environment): ?string
    {
        $composerHome = $environment->composerHome;
        $candidate = $composerHome . \DIRECTORY_SEPARATOR . 'composer';

        if (\is_file($candidate)) {
            return $candidate;
        }

        $candidate .= '.phar';
        if (\is_file($candidate)) {
            return $candidate;
        }

        return null;
    }

    /**
     * Uses `which` (Unix) or `where` (Windows) to find Composer on the system PATH.
     */
    protected function fromSystemPath(): ?string
    {
        $command = \PHP_OS_FAMILY === 'Windows' ? 'where composer 2>NUL' : 'which composer 2>/dev/null';
        $result = @\exec($command, $output, $exitCode);

        if ($exitCode === 0 && $result !== false && $result !== '') {
            return $result;
        }

        return null;
    }

    /**
     * Checks for `composer.phar` in the working directory.
     */
    private function fromWorkingDirectory(ComposerEnvironment $environment): ?string
    {
        $candidate = $environment->workingDir . \DIRECTORY_SEPARATOR . 'composer.phar';

        if (\is_file($candidate)) {
            return $candidate;
        }

        return null;
    }
}
