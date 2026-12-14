<?php

declare(strict_types=1);

use App\Admin\Repository\Offer;

function offerWithUrl(string $url): Offer
{
    $now = new DateTimeImmutable('2026-01-01');
    return new Offer('id', 'name', $url, 'token', null, 'USD', true, $now, $now);
}

test('offers lead to the same partner link', function (string $a, string $b, bool $same): void {
    expect(offerWithUrl($a)->leadsToSameLinkAs(offerWithUrl($b)))->toBe($same);
    expect(offerWithUrl($b)->leadsToSameLinkAs(offerWithUrl($a)))->toBe($same);
})->with([
    'identical'                => ['https://p.example/c?pid=1&o=2&s={click_id}', 'https://p.example/c?pid=1&o=2&s={click_id}', true],
    'other order and macros'   => ['https://p.example/c?pid=1&o=2&s={click_id}', 'https://P.example/c?s1={campaign_slug}&o=2&pid=1', true],
    'empty parameter'          => ['https://p.example/c?pid=1&s1={click_id}&s2=', 'https://p.example/c?pid=1&s1={click_id}', true],
    'same rotated values'      => ['https://p.example/c?o={spin:1|2}&s={click_id}', 'https://p.example/c?s={click_id}&o={spin:1|2}', true],
    'other rotated values'     => ['https://p.example/c?o={spin:1|2}&s={click_id}', 'https://p.example/c?o={spin:3|4}&s={click_id}', false],
    'account next to a macro'  => ['https://p.example/c?ref=acc7_{click_id}', 'https://p.example/c?ref=acc8_{click_id}', false],
    'account in a fragment'    => ['https://p.example/#/ref/7?s={click_id}', 'https://p.example/#/ref/8?s={click_id}', false],
    'other fixed value'        => ['https://p.example/c?pid=1&s={click_id}', 'https://p.example/c?pid=2&s={click_id}', false],
    'extra fixed parameter'    => ['https://p.example/c?pid=1', 'https://p.example/c?pid=1&o=2', false],
    'other host'               => ['https://p.example/c?pid=1', 'https://q.example/c?pid=1', false],
    'other port'               => ['https://p.example/c?pid=1', 'https://p.example:8443/c?pid=1', false],
    'other path'               => ['https://p.example/c?pid=1', 'https://p.example/d?pid=1', false],
    'account in a path'        => ['https://p.example/1/?s={click_id}', 'https://p.example/2/?s={click_id}', false],
    'both empty'               => ['', '', false],
    'not a link'               => ['c?pid=1', 'c?pid=1', false],
]);
