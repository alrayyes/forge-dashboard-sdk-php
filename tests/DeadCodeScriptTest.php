<?php

declare(strict_types=1);

// scripts/dead-code.sh is report only: findings pass, a broken run fails.

function deadCode(string $output, int $exit): int
{
    $fake = tempnam(sys_get_temp_dir(), 'phpstan');
    file_put_contents($fake, "#!/bin/sh\nprintf '%s' ".escapeshellarg($output)."\nexit {$exit}\n");
    chmod($fake, 0o755);
    $script = __DIR__.'/../scripts/dead-code.sh';
    exec('PHPSTAN='.escapeshellarg($fake).' bash '.escapeshellarg($script).' 2>&1', $lines, $status);
    unlink($fake);

    return $status;
}

it('passes a run with findings', function (): void {
    expect(deadCode('{"totals":{"errors":0,"file_errors":1},"files":{}}', 1))->toBe(0);
});

it('fails a run that did not finish', function (string $output): void {
    expect(deadCode($output, 1))->not->toBe(0);
})->with(['', '{"totals":{"errors":1,"file_errors":0},"files":[]}', 'Fatal error']);
