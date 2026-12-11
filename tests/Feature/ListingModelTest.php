<?php

use App\Models\Listing;
use App\Models\RawListing;

it('calculates the price per square meter', function () {
    $listing = Listing::factory()->make(['price' => 600000, 'area_m2' => 50]);

    expect($listing->price_per_m2)->toBe(12000);
});

it('links a raw listing to its listing', function () {
    $raw = RawListing::factory()->create();

    expect($raw->listing->rawListings)->toHaveCount(1);
});
