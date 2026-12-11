<?php

namespace App\Sources\Contracts;

use App\Sources\Data\ListingData;
use Illuminate\Support\Collection;

interface SourceAdapter
{
    /** Krótki klucz portalu, np. "otodom". Odpowiada kolumnie sources.key. */
    public function key(): string;

    public function name(): string;

    /**
     * Pobiera jedną stronę wyników wyszukiwania i zamienia ją na DTO.
     *
     * @return Collection<int, ListingData>
     */
    public function fetchPage(string $searchUrl, int $page = 1): Collection;
}
