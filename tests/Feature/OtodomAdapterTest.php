<?php

use App\Enums\PropertyMarket;
use App\Sources\Exceptions\ParseException;
use App\Sources\SourceManager;
use Illuminate\Support\Facades\Http;

const OTODOM_SEARCH_URL = 'https://www.otodom.pl/pl/wyniki/sprzedaz/mieszkanie,rynek-wtorny/mazowieckie/warszawa/warszawa/warszawa';

function otodomHtml(array $items): string
{
    $json = json_encode(['props' => ['pageProps' => ['data' => ['searchAds' => ['items' => $items]]]]]);

    return '<html><body><script id="__NEXT_DATA__" type="application/json">'.$json.'</script></body></html>';
}

it('parses a results page from a fixture', function () {
    Http::fake(['*otodom.pl/*' => Http::response(file_get_contents(base_path('tests/Fixtures/otodom/search-page-1.html')))]);

    $listings = app(SourceManager::class)->adapter('otodom')->fetchPage(OTODOM_SEARCH_URL);
    $first = $listings->first();

    expect($listings)->toHaveCount(8)
        ->and($first->externalId)->toBe('68727542')
        ->and($first->price)->toBe(848500)
        ->and($first->areaM2)->toBe(56.6)
        ->and($first->rooms)->toBe(3)
        ->and($first->floor)->toBe(2)
        ->and($first->city)->toBe('Warszawa')
        ->and($first->district)->toBe('Włochy')
        ->and($first->street)->toBe('Fasolowa')
        ->and($first->market)->toBe(PropertyMarket::Secondary)
        ->and($first->url)->toBe('https://www.otodom.pl/pl/oferta/3-pokoje-na-wlochach-ID4EnaK');
});

it('handles hidden prices and strips contact data', function () {
    Http::fake(['*otodom.pl/*' => Http::response(otodomHtml([
        [
            'id' => 1,
            'title' => 'Test',
            'slug' => 'test-ID1',
            'hidePrice' => true,
            'totalPrice' => ['value' => 500000],
            'floorNumber' => 'GROUND',
            'roomsNumber' => 'TWO',
            'advertOwner' => ['contacts' => [['name' => 'Jan Kowalski']]],
        ],
        ['title' => 'Kafelek bez identyfikatora'],
    ]))]);

    $listings = app(SourceManager::class)->adapter('otodom')->fetchPage(OTODOM_SEARCH_URL);

    expect($listings)->toHaveCount(1)
        ->and($listings->first()->price)->toBeNull()
        ->and($listings->first()->floor)->toBe(0)
        ->and($listings->first()->payload)->not->toHaveKey('advertOwner');
});

it('throws a parse exception when the page structure changes', function () {
    Http::fake(['*otodom.pl/*' => Http::response('<html><body>Brak danych</body></html>')]);

    app(SourceManager::class)->adapter('otodom')->fetchPage(OTODOM_SEARCH_URL);
})->throws(ParseException::class);
