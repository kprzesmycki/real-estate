<?php

namespace App\Sources\Data;

use App\Enums\ImportOutcome;

final readonly class ImportResult
{
    public function __construct(
        public ImportOutcome $outcome,
        public bool $priceChanged = false,
    ) {}
}
