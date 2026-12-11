<?php

namespace App\Sources;

use App\Sources\Adapters\OtodomAdapter;
use App\Sources\Contracts\SourceAdapter;
use Illuminate\Support\Manager;

class SourceManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return 'otodom';
    }

    public function adapter(string $key): SourceAdapter
    {
        $adapter = $this->driver($key);

        assert($adapter instanceof SourceAdapter);

        return $adapter;
    }

    /**
     * @return list<string>
     */
    public function keys(): array
    {
        return ['otodom'];
    }

    public function createOtodomDriver(): SourceAdapter
    {
        return $this->container->make(OtodomAdapter::class);
    }
}
