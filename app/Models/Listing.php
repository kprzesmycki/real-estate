<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\PropertyMarket;
use App\Enums\UserStatus;
use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'area_m2' => 'float',
            'images' => 'array',
            'market' => PropertyMarket::class,
            'status' => ListingStatus::class,
            'user_status' => UserStatus::class,
        ];
    }

    /** @return Attribute<int|null, never> */
    protected function pricePerM2(): Attribute
    {
        return Attribute::get(
            fn (): ?int => $this->price && $this->area_m2
                ? (int) round($this->price / $this->area_m2)
                : null,
        );
    }

    /** @return HasMany<RawListing, $this> */
    public function rawListings(): HasMany
    {
        return $this->hasMany(RawListing::class);
    }

    /** @return HasMany<PriceChange, $this> */
    public function priceChanges(): HasMany
    {
        return $this->hasMany(PriceChange::class);
    }
}
