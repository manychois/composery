<?php

declare(strict_types=1);

namespace Manychois\Composery\Environment;

/**
 * Holds environment configuration for Composer process execution.
 */
final class ComposerEnvironment
{
    /**
     * Creates a new environment configuration.
     *
     * @param string $workingDir The working directory for the Composer process.
     * @param string $composerHome The COMPOSER_HOME directory path.
     * @param string $memoryLimit The PHP memory limit to apply.
     * @param ?string $binaryPath An explicit path to the Composer binary, or null for auto-detection.
     */
    public function __construct(
        public readonly string $workingDir,
        public readonly string $composerHome = '/tmp/composer-home',
        public readonly string $memoryLimit = '512M',
        public readonly ?string $binaryPath = null,
    ) {
    }

    /**
     * Converts the environment into a map of environment variables for the process.
     *
     * @return array<string, string>
     */
    public function toEnv(): array
    {
        $env = [
            'COMPOSER_HOME' => $this->composerHome,
            'PHP_MEMORY_LIMIT' => $this->memoryLimit,
        ];

        $path = \getenv('PATH');
        if ($path !== false) {
            $env['PATH'] = $path;
        }

        return $env;
    }
}
