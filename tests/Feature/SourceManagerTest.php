<?php

use App\Sources\Contracts\SourceAdapter;
use App\Sources\SourceManager;

it('resolves an adapter by its key', function () {
    $adapter = app(SourceManager::class)->adapter('otodom');

    expect($adapter)->toBeInstanceOf(SourceAdapter::class)
        ->and($adapter->key())->toBe('otodom');
});
