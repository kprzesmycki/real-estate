<?php

namespace App\Sources;

use App\Enums\ImportOutcome;
use App\Models\Listing;
use App\Models\RawListing;
use App\Models\Source;
use App\Sources\Data\ImportResult;
use App\Sources\Data\ListingData;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class ListingImporter
{
    public function import(Source $source, ListingData $data): ImportResult
    {
        return DB::transaction(function () use ($source, $data): ImportResult {
            $raw = RawListing::query()
                ->where('source_id', $source->id)
                ->where('external_id', $data->externalId)
                ->first();

            return $raw === null
                ? $this->create($source, $data)
                : $this->update($raw, $data);
        });
    }

    private function create(Source $source, ListingData $data): ImportResult
    {
        $now = now();

        $listing = Listing::create($this->listingAttributes($data));

        $raw = $source->rawListings()->create([
            'listing_id' => $listing->id,
            'external_id' => $data->externalId,
            'url' => $data->url,
            'price' => $data->price,
            'payload' => $data->payload,
            'content_hash' => $data->contentHash(),
            'first_seen_at' => $now,
            'last_seen_at' => $now,
            'is_active' => true,
        ]);

        if ($data->price !== null) {
            $this->recordPrice($listing, $raw, null, $data->price, $now);
        }

        return new ImportResult(ImportOutcome::Created);
    }

    private function update(RawListing $raw, ListingData $data): ImportResult
    {
        $now = now();
        $hash = $data->contentHash();
        $changed = $raw->content_hash !== $hash;
        $oldPrice = $raw->price;
        $priceChanged = $data->price !== null && $data->price !== $oldPrice;

        $listing = $raw->listing ?? Listing::create($this->listingAttributes($data));
        $raw->listing()->associate($listing);

        $raw->last_seen_at = $now;
        $raw->is_active = true;

        if ($changed) {
            $raw->fill([
                'url' => $data->url,
                'payload' => $data->payload,
                'content_hash' => $hash,
            ]);
            $listing->update($this->listingAttributes($data, skipEmpty: true));
        }

        if ($priceChanged) {
            $raw->fill(['price' => $data->price]);
        }

        $raw->save();

        if ($priceChanged) {
            $this->recordPrice($listing, $raw, $oldPrice, $data->price, $now);
        }

        return new ImportResult(
            $changed ? ImportOutcome::Updated : ImportOutcome::Unchanged,
            $priceChanged,
        );
    }

    private function recordPrice(Listing $listing, RawListing $raw, ?int $old, int $new, CarbonInterface $at): void
    {
        $listing->priceChanges()->create([
            'raw_listing_id' => $raw->id,
            'old_price' => $old,
            'new_price' => $new,
            'changed_at' => $at,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function listingAttributes(ListingData $data, bool $skipEmpty = false): array
    {
        $attributes = [
            'title' => $data->title,
            'price' => $data->price,
            'area_m2' => $data->areaM2,
            'rooms' => $data->rooms,
            'floor' => $data->floor,
            'floors_total' => $data->floorsTotal,
            'year_built' => $data->yearBuilt,
            'market' => $data->market,
            'city' => $data->city,
            'district' => $data->district,
            'street' => $data->street,
            'description' => $data->description,
            'images' => $data->images,
        ];

        return $skipEmpty
            ? array_filter($attributes, fn (mixed $value): bool => $value !== null && $value !== [])
            : $attributes;
    }
}
