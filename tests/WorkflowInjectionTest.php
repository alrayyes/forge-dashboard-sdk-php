<?php

declare(strict_types=1);

// A `${{ ... }}` expression is substituted into a `run:` script before the
// shell sees it, so text derived from the spec, a PR title or a branch name
// can run as commands (docs.github.com/en/actions/reference/security/secure-use).
// Values reach scripts through `env:` and are read as shell variables instead.

/**
 * @return list<array{string, int, string}> workflow, line number, offending line
 */
function expressionsInRunScripts(): array
{
    $found = [];
    foreach (glob(__DIR__.'/../.github/workflows/*.yml') ?: [] as $file) {
        $inScript = false;
        $indent = 0;
        foreach (explode("\n", (string) file_get_contents($file)) as $n => $line) {
            $lead = strlen($line) - strlen(ltrim($line));
            if ($inScript && trim($line) !== '' && $lead <= $indent) {
                $inScript = false;
            }
            if (! $inScript && preg_match('/^(\s*)(?:- )?run:\s*(.*)$/', $line, $m) === 1) {
                $indent = strlen($m[1]) + (str_contains($line, '- run:') ? 2 : 0);
                if (preg_match('/^[|>][+-]?$/', $m[2]) === 1) {
                    $inScript = true;

                    continue;
                }
                $line = $m[2];
            } elseif (! $inScript) {
                continue;
            }
            if (str_contains($line, '${{')) {
                $found[] = [basename($file), $n + 1, trim($line)];
            }
        }
    }

    return $found;
}

it('keeps every expression out of run scripts', function () {
    expect(expressionsInRunScripts())->toBe([]);
});

it('keeps the spec diff report literal when it holds backticks and $()', function () {
    $workflow = (string) file_get_contents(__DIR__.'/../.github/workflows/regenerate.yml');
    expect(preg_match('/id: message\n.*?run: \|\n(.*?)\n\n      - name:/s', $workflow, $m))->toBe(1);
    $script = (string) preg_replace('/^ {10}/m', '', $m[1] ?? '');

    $dir = sys_get_temp_dir().'/wf-injection-'.bin2hex(random_bytes(4));
    mkdir($dir);
    $report = "removed `GET /x`\n\$(touch $dir/pwned)\nEOF\nbody_x";
    file_put_contents($dir.'/script.sh', $script);
    $out = $dir.'/output';
    touch($out);
    exec(sprintf(
        'cd %s && BREAKING=true REPORT=%s GITHUB_OUTPUT=%s bash script.sh 2>&1',
        escapeshellarg($dir), escapeshellarg($report), escapeshellarg($out),
    ), $log, $code);
    $written = (string) file_get_contents($out);

    expect($code)->toBe(0)
        ->and(file_exists($dir.'/pwned'))->toBeFalse()
        ->and($written)->toContain("removed `GET /x`\n\$(touch $dir/pwned)\nEOF\nbody_x\n");
    array_map(unlink(...), glob($dir.'/*') ?: []);
    rmdir($dir);
});
