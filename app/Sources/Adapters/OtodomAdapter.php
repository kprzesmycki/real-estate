<?php

namespace App\Sources\Adapters;

use App\Enums\PropertyMarket;
use App\Sources\Contracts\SourceAdapter;
use App\Sources\Data\ListingData;
use App\Sources\Exceptions\ParseException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Uri;
use Throwable;

class OtodomAdapter implements SourceAdapter
{
    private const BASE_URL = 'https://www.otodom.pl';

    private const USER_AGENT = 'Mozilla/5.0 (compatible; PersonalListingTracker/1.0)';

    private const ROOMS = [
        'ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5,
        'SIX' => 6, 'SEVEN' => 7, 'EIGHT' => 8, 'NINE' => 9, 'TEN' => 10,
    ];

    private const FLOORS = [
        'GROUND' => 0, 'FIRST' => 1, 'SECOND' => 2, 'THIRD' => 3, 'FOURTH' => 4,
        'FIFTH' => 5, 'SIXTH' => 6, 'SEVENTH' => 7, 'EIGHTH' => 8, 'NINTH' => 9, 'TENTH' => 10,
    ];

    public function key(): string
    {
        return 'otodom';
    }

    public function name(): string
    {
        return 'Otodom';
    }

    public function fetchPage(string $searchUrl, int $page = 1): Collection
    {
        $url = $page > 1
            ? (string) Uri::of($searchUrl)->withQuery(['page' => $page])
            : $searchUrl;

        return $this->parse($this->download($url), $searchUrl);
    }

    /**
     * @return Collection<int, ListingData>
     */
    public function parse(string $html, string $searchUrl = ''): Collection
    {
        if (! preg_match('#<script id="__NEXT_DATA__"[^>]*>(.*?)</script>#s', $html, $matches)) {
            throw new ParseException('Brak bloku __NEXT_DATA__ na stronie Otodom.');
        }

        $json = json_decode($matches[1], associative: true, flags: JSON_THROW_ON_ERROR);
        $items = data_get($json, 'props.pageProps.data.searchAds.items');

        if (! is_array($items)) {
            throw new ParseException('Nie znaleziono listy ofert w danych strony.');
        }

        $market = $this->marketFromUrl($searchUrl);
        $listings = [];

        foreach ($items as $item) {
            $listing = is_array($item) ? $this->toListingData($item, $market) : null;

            if ($listing !== null) {
                $listings[] = $listing;
            }
        }

        return collect($listings);
    }

    private function download(string $url): string
    {
        return Http::withUserAgent(self::USER_AGENT)
            ->timeout(20)
            ->retry(
                2,
                2000,
                fn (Throwable $e) => $e instanceof ConnectionException
                    || ($e instanceof RequestException && $e->response->serverError()),
            )
            ->get($url)
            ->throw()
            ->body();
    }

    /**
     * @param  array<mixed>  $item
     */
    private function toListingData(array $item, ?PropertyMarket $market): ?ListingData
    {
        $id = $item['id'] ?? null;
        $slug = $item['slug'] ?? null;
        $title = $item['title'] ?? null;

        if (! is_scalar($id) || ! is_string($slug) || ! is_string($title)) {
            return null;
        }

        $price = ($item['hidePrice'] ?? false) ? null : data_get($item, 'totalPrice.value');
        $area = $item['areaInSquareMeters'] ?? null;
        $locations = data_get($item, 'location.reverseGeocoding.locations');
        $street = data_get($item, 'location.address.street.name');

        return new ListingData(
            externalId: (string) $id,
            url: self::BASE_URL.'/pl/oferta/'.$slug,
            title: $title,
            price: is_numeric($price) ? (int) round((float) $price) : null,
            areaM2: is_numeric($area) ? (float) $area : null,
            rooms: self::ROOMS[(string) ($item['roomsNumber'] ?? '')] ?? null,
            floor: self::FLOORS[(string) ($item['floorNumber'] ?? '')] ?? null,
            market: $market,
            city: $this->locationName($locations, 'city_or_village'),
            district: $this->locationName($locations, 'district'),
            street: is_string($street) && $street !== '' ? $street : null,
            images: $this->imageUrls($item['images'] ?? null),
            payload: Arr::except($item, ['advertOwner']),
        );
    }

    private function locationName(mixed $locations, string $level): ?string
    {
        if (! is_array($locations)) {
            return null;
        }

        foreach ($locations as $location) {
            if (is_array($location) && ($location['locationLevel'] ?? null) === $level) {
                $name = $location['name'] ?? null;

                return is_string($name) ? $name : null;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function imageUrls(mixed $images): array
    {
        $urls = [];

        if (is_array($images)) {
            foreach ($images as $image) {
                if (is_array($image) && is_string($image['url'] ?? null)) {
                    $urls[] = $image['url'];
                }
            }
        }

        return $urls;
    }

    private function marketFromUrl(string $searchUrl): ?PropertyMarket
    {
        return match (true) {
            str_contains($searchUrl, 'rynek-wtorny') => PropertyMarket::Secondary,
            str_contains($searchUrl, 'rynek-pierwotny') => PropertyMarket::Primary,
            default => null,
        };
    }
}
