<?php

declare(strict_types=1);

namespace Manychois\Composery\Runner;

use Generator;
use Manychois\Composery\Contract\OptionsInterface as IOption;
use Manychois\Composery\Environment\ComposerEnvironment;

/**
 * Executes Composer commands via proc_open() and streams output line by line.
 */
final class ComposerRunner
{
    private readonly BinaryLocator $locator;

    /**
     * Creates a new runner with the given environment.
     *
     * @param ComposerEnvironment $environment The environment configuration.
     * @param ?BinaryLocator $locator The binary locator, or null to use the default.
     */
    public function __construct(
        private readonly ComposerEnvironment $environment,
        ?BinaryLocator $locator = null,
    ) {
        $this->locator = $locator ?? new BinaryLocator();
    }

    /**
     * Streams output from a Composer command as a generator of OutputLine instances.
     *
     * The generator's return value (accessible via getReturn()) is the ComposerResult.
     *
     * @param string $command The Composer command name (e.g. 'install', 'update').
     * @param list<string> $packages The package arguments.
     * @param IOption $options The command options.
     *
     * @return Generator<int, OutputLine, null, ComposerResult>
     */
    public function stream(string $command, array $packages, IOption $options): Generator
    {
        $binary = $this->locator->locate($this->environment);
        $argv = \array_merge(
            [$binary, $command, '--no-interaction', '--no-ansi'],
            $packages,
            $options->toArgs(),
        );

        $commandLine = \implode(' ', \array_map(
            static fn(string $arg): string => \str_contains($arg, ' ') ? '"' . $arg . '"' : $arg,
            $argv,
        ));

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $startTime = \microtime(true);

        $process = @\proc_open(
            $commandLine,
            $descriptors,
            $pipes,
            $this->environment->workingDir,
            $this->environment->toEnv(),
        );

        if ($process === false) {
            return new ComposerResult(1, '', \microtime(true) - $startTime);
        }

        /** @var array{0: resource, 1: resource, 2: resource} $pipes */

        \fclose($pipes[0]);

        \stream_set_blocking($pipes[1], false);
        \stream_set_blocking($pipes[2], false);

        $output = '';
        $index = 0;
        $stdoutBuffer = '';
        $stderrBuffer = '';

        while (!\feof($pipes[1]) || !\feof($pipes[2])) {
            $read = [];
            if (!\feof($pipes[1])) {
                $read[] = $pipes[1];
            }
            if (!\feof($pipes[2])) {
                $read[] = $pipes[2];
            }

            if ($read === []) {
                break;
            }

            $write = null;
            $except = null;
            $changed = @\stream_select($read, $write, $except, 0, 50000);

            if ($changed === false || $changed === 0) {
                continue;
            }

            foreach ($read as $stream) {
                $source = $stream === $pipes[1] ? OutputSource::Stdout : OutputSource::Stderr;
                $chunk = \fread($stream, 8192);

                if ($chunk === false || $chunk === '') {
                    continue;
                }

                $isStdout = $source === OutputSource::Stdout;
                $buffer = $isStdout ? $stdoutBuffer : $stderrBuffer;
                $buffer .= $chunk;

                while (($newlinePos = \strpos($buffer, "\n")) !== false) {
                    $line = \substr($buffer, 0, $newlinePos);
                    $line = \rtrim($line, "\r");
                    $buffer = \substr($buffer, $newlinePos + 1);
                    $timestamp = \microtime(true);

                    $outputLine = new OutputLine($line, $source, $timestamp);
                    $output .= $line . \PHP_EOL;

                    yield $index => $outputLine;
                    $index++;
                }

                if ($isStdout) {
                    $stdoutBuffer = $buffer;
                } else {
                    $stderrBuffer = $buffer;
                }
            }
        }

        $remainingBuffers = [
            [$stdoutBuffer, OutputSource::Stdout],
            [$stderrBuffer, OutputSource::Stderr],
        ];
        foreach ($remainingBuffers as [$remaining, $source]) {
            if ($remaining !== '') {
                $timestamp = \microtime(true);
                $outputLine = new OutputLine($remaining, $source, $timestamp);
                $output .= $remaining . \PHP_EOL;

                yield $index => $outputLine;
                $index++;
            }
        }

        \fclose($pipes[1]);
        \fclose($pipes[2]);
        $exitCode = \proc_close($process);
        $duration = \microtime(true) - $startTime;

        return new ComposerResult($exitCode, $output, $duration);
    }
}
