<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2).'/scripts/pin-pull-request.php';

$pins = fn (string $version): array => [
    'require' => [
        'php' => '^8.4',
        'capell-app/admin' => $version,
        'capell-app/core' => $version,
        'laravel/framework' => '^13.0',
    ],
];

it('opens a pin pull request when the pins fell behind and none is open', function () use ($pins): void {
    $decision = pin_pull_request_decision($pins('1.0.91'), $pins('1.0.95'), null);

    expect($decision['action'])->toBe('create')
        ->and($decision['title'])->toBe('Pin Capell 1.0.95, the latest published release')
        ->and($decision['body'])->toContain('the starter kit pinned 1.0.91 while 1.0.95 is published')
        ->and($decision['body'])->toContain('capell-app/admin, capell-app/core');
});

it('updates the open pin pull request instead of opening a second one', function () use ($pins): void {
    expect(pin_pull_request_decision($pins('1.0.91'), $pins('1.0.96'), 21)['action'])->toBe('update');
});

it('does nothing when main already pins the latest release', function () use ($pins): void {
    expect(pin_pull_request_decision($pins('1.0.95'), $pins('1.0.95'), null)['action'])->toBe('none');
});

it('closes a leftover pin pull request once main pins the latest release', function () use ($pins): void {
    expect(pin_pull_request_decision($pins('1.0.95'), $pins('1.0.95'), 21)['action'])->toBe('close');
});

it('ignores packages outside capell-app', function () use ($pins): void {
    $after = $pins('1.0.95');
    $after['require']['laravel/framework'] = '^14.0';

    expect(pin_pull_request_decision($pins('1.0.95'), $after, null)['action'])->toBe('none');
});

it('names every version when the packages move to different releases', function (): void {
    $decision = pin_pull_request_decision(
        ['require' => ['capell-app/admin' => '1.0.91', 'capell-app/core' => '1.0.91']],
        ['require' => ['capell-app/admin' => '1.0.95', 'capell-app/core' => '1.0.96']],
        null,
    );

    expect($decision['title'])->toBe('Pin the latest published Capell releases')
        ->and($decision['body'])->toContain('capell-app/admin 1.0.91 → 1.0.95')
        ->and($decision['body'])->toContain('capell-app/core 1.0.91 → 1.0.96');
});
