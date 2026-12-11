<?php

use App\Models\Listing;
use App\Models\PriceChange;
use App\Models\RawListing;
use App\Models\Source;
use Illuminate\Support\Facades\Http;

const SCRAPE_URL = 'https://www.otodom.pl/pl/wyniki/sprzedaz/mieszkanie,rynek-wtorny/mazowieckie/warszawa/warszawa/warszawa';

it('imports listings and does not duplicate them on a second run', function () {
    Http::fake(['*otodom.pl/*' => Http::response(file_get_contents(base_path('tests/Fixtures/otodom/search-page-1.html')))]);

    $this->artisan('listings:scrape', ['source' => 'otodom', '--url' => SCRAPE_URL])->assertSuccessful();

    $priceChanges = PriceChange::count();

    expect(Listing::count())->toBe(8)
        ->and(RawListing::count())->toBe(8)
        ->and(Source::where('key', 'otodom')->first()->last_success_at)->not->toBeNull();

    $this->artisan('listings:scrape', ['source' => 'otodom', '--url' => SCRAPE_URL])->assertSuccessful();

    expect(Listing::count())->toBe(8)
        ->and(RawListing::count())->toBe(8)
        ->and(PriceChange::count())->toBe($priceChanges);
});

it('records a failure when the page cannot be parsed', function () {
    Http::fake(['*otodom.pl/*' => Http::response('<html></html>')]);

    $this->artisan('listings:scrape', ['source' => 'otodom', '--url' => SCRAPE_URL])->assertFailed();

    $source = Source::where('key', 'otodom')->first();

    expect($source->consecutive_failures)->toBe(1)
        ->and($source->last_error)->not->toBeNull();
});

it('rejects an unknown source', function () {
    $this->artisan('listings:scrape', ['source' => 'nope', '--url' => SCRAPE_URL])->assertFailed();
});
