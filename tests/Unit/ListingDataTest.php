<?php

use App\Sources\Data\ListingData;

it('ignores the raw payload when hashing', function () {
    $a = new ListingData(externalId: '1', url: 'https://x.test/1', title: 'A', price: 500000);
    $b = new ListingData(externalId: '1', url: 'https://x.test/1', title: 'A', price: 500000, payload: ['views' => 10]);

    expect($a->contentHash())->toBe($b->contentHash());
});

it('changes the hash when the price changes', function () {
    $a = new ListingData(externalId: '1', url: 'https://x.test/1', title: 'A', price: 500000);
    $b = new ListingData(externalId: '1', url: 'https://x.test/1', title: 'A', price: 480000);

    expect($a->contentHash())->not->toBe($b->contentHash());
});
