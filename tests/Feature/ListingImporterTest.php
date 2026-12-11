<?php

use App\Enums\ImportOutcome;
use App\Models\Listing;
use App\Models\PriceChange;
use App\Models\RawListing;
use App\Models\Source;
use App\Sources\Data\ListingData;
use App\Sources\ListingImporter;

function sampleListing(array $overrides = []): ListingData
{
    return new ListingData(...array_merge([
        'externalId' => '100',
        'url' => 'https://www.otodom.pl/pl/oferta/test-ID100',
        'title' => 'Test flat',
        'price' => 800000,
        'areaM2' => 55.0,
        'rooms' => 3,
        'city' => 'Warszawa',
        'district' => 'Włochy',
    ], $overrides));
}

beforeEach(function () {
    $this->source = Source::factory()->create(['key' => 'otodom']);
    $this->importer = app(ListingImporter::class);
});

it('creates a listing, a raw listing and the first price point', function () {
    $result = $this->importer->import($this->source, sampleListing());

    expect($result->outcome)->toBe(ImportOutcome::Created)
        ->and(Listing::count())->toBe(1)
        ->and(RawListing::count())->toBe(1)
        ->and(PriceChange::count())->toBe(1)
        ->and(PriceChange::first()->old_price)->toBeNull()
        ->and(PriceChange::first()->new_price)->toBe(800000);
});

it('does not duplicate anything on a repeated import', function () {
    $this->importer->import($this->source, sampleListing());
    $result = $this->importer->import($this->source, sampleListing());

    expect($result->outcome)->toBe(ImportOutcome::Unchanged)
        ->and(Listing::count())->toBe(1)
        ->and(RawListing::count())->toBe(1)
        ->and(PriceChange::count())->toBe(1);
});

it('records a price change', function () {
    $this->importer->import($this->source, sampleListing());
    $result = $this->importer->import($this->source, sampleListing(['price' => 760000]));

    $last = PriceChange::latest('id')->first();

    expect($result->outcome)->toBe(ImportOutcome::Updated)
        ->and($result->priceChanged)->toBeTrue()
        ->and(PriceChange::count())->toBe(2)
        ->and($last->old_price)->toBe(800000)
        ->and($last->new_price)->toBe(760000)
        ->and(Listing::first()->price)->toBe(760000);
});

it('refreshes last_seen_at without changing data', function () {
    $this->importer->import($this->source, sampleListing());
    $this->travel(2)->days();
    $this->importer->import($this->source, sampleListing());

    $raw = RawListing::first();

    expect($raw->last_seen_at->gt($raw->first_seen_at))->toBeTrue();
});

it('keeps existing values when a later import has nothing for them', function () {
    $this->importer->import($this->source, sampleListing(['description' => 'Opis z podstrony']));
    $this->importer->import($this->source, sampleListing(['title' => 'Zmieniony tytuł']));

    expect(Listing::first()->description)->toBe('Opis z podstrony')
        ->and(Listing::first()->title)->toBe('Zmieniony tytuł');
});
