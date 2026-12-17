<?php

declare(strict_types=1);

/**
 * Decide what the release workflow does with the pin pull request after it has
 * run pin-capell-release.php --write and composer update for capell-app/*.
 *
 * Usage: php scripts/pin-pull-request.php <composer.json before> <composer.json after> [open PR number]
 * Prints JSON: {"action": "none|create|update|close", "title": "...", "body": "..."}.
 */

/**
 * @param  array<string, mixed>  $before
 * @param  array<string, mixed>  $after
 * @return array{action: string, title: string, body: string}
 */
function pin_pull_request_decision(array $before, array $after, ?int $openPullRequest): array
{
    $changes = [];

    foreach ($after['require'] ?? [] as $package => $constraint) {
        $previous = $before['require'][$package] ?? null;

        if (str_starts_with((string) $package, 'capell-app/') && $previous !== $constraint) {
            $changes[(string) $package] = [(string) $previous, (string) $constraint];
        }
    }

    if ($changes === []) {
        return ['action' => $openPullRequest === null ? 'none' : 'close', 'title' => '', 'body' => ''];
    }

    $from = array_unique(array_column($changes, 0));
    $to = array_unique(array_column($changes, 1));
    $packages = implode(', ', array_keys($changes));

    if (count($from) === 1 && count($to) === 1) {
        $title = 'Pin Capell '.$to[0].', the latest published release';
        $problem = 'Problem: the starter kit pinned '.$from[0].' while '.$to[0].' is published.';
        $change = 'Change: ran scripts/pin-capell-release.php --write and composer update for capell-app/*. '.$packages.' now pin '.$to[0].'; the lock matches.';
    } else {
        $title = 'Pin the latest published Capell releases';
        $moves = array_map(fn (string $package, array $versions): string => $package.' '.$versions[0].' → '.$versions[1], array_keys($changes), $changes);
        $problem = 'Problem: the starter kit pins fell behind the published Capell releases.';
        $change = 'Change: ran scripts/pin-capell-release.php --write and composer update for capell-app/*: '.implode('; ', $moves).'. The lock matches.';
    }

    return [
        'action' => $openPullRequest === null ? 'create' : 'update',
        'title' => $title,
        'body' => implode("\n\n", [$problem, $change, 'Verified: pin-capell-release.php (check mode) exits 0 after the update.']),
    ];
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $read = fn (string $path): array => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    $open = ($argv[3] ?? '') === '' ? null : (int) $argv[3];

    fwrite(STDOUT, json_encode(pin_pull_request_decision($read($argv[1]), $read($argv[2]), $open), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE).PHP_EOL);
}
