<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\CreateListingData;
use App\Models\Listing;

class ListingService
{
    public function create(CreateListingData $data): Listing
    {
        $listing = Listing::create($data->toArray());

        return $listing->refresh();
    }

    public function update(Listing $listing, array $data): Listing
    {
        $listing->update($data);

        return $listing;
    }

    public function delete(Listing $listing): void
    {
        $listing->delete();
    }
}
