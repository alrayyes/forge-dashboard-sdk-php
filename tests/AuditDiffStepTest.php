<?php

declare(strict_types=1);

// The audit job's diff step, run against a stub `git`. In an `if` pipeline a
// failed `git diff` reads as "nothing changed", so the audit is skipped and its
// required check passes.

/**
 * Runs the step as GitHub would: `bash -e`, with its expressions filled in.
 *
 * @return array{int, string}
 */
function runAuditDiffStep(string $git): array
{
    $workflow = (string) file_get_contents(__DIR__.'/../.github/workflows/ci.yml');
    if (preg_match('/- id: changed\n +run: \|\n((?: {10}.*\n| *\n)+)/', $workflow, $found) !== 1) {
        throw new RuntimeException('no diff step in ci.yml');
    }
    $script = (string) preg_replace('/^ {10}/m', '', $found[1]);
    $script = str_replace('${{ github.event_name }}', 'pull_request', $script);
    $script = (string) preg_replace('/\$\{\{[^}]*\}\}/', 'base', $script);

    $dir = sys_get_temp_dir().'/audit-diff-'.bin2hex(random_bytes(4));
    mkdir($dir);
    file_put_contents($dir.'/git', "#!/bin/sh\n{$git}\n");
    chmod($dir.'/git', 0755);
    $output = $dir.'/output';
    file_put_contents($output, '');

    $process = proc_open(
        ['bash', '-e', '-c', $script],
        [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
        $pipes,
        null,
        ['PATH' => $dir.':'.getenv('PATH'), 'GITHUB_OUTPUT' => $output],
    );
    if ($process === false) {
        throw new RuntimeException('bash did not start');
    }
    stream_get_contents($pipes[1]);
    stream_get_contents($pipes[2]);

    return [proc_close($process), (string) file_get_contents($output)];
}

it('fails the step when git diff fails', function (): void {
    expect(runAuditDiffStep('[ "$1" != diff ]')[0])->not->toBe(0);
});

it('still reads the diff', function (string $changed, string $deps): void {
    expect(runAuditDiffStep("[ \"\$1\" != diff ] || echo {$changed}"))->toBe([0, "{$deps}\n"]);
})->with([
    ['composer.json', 'deps=true'],
    ['README.md', 'deps=false'],
]);
