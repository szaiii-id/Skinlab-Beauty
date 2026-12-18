<?php

declare(strict_types=1);

namespace App\Repositories\Catalog;

use App\Models\PromoBanner;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PromoBannerRepository
{
    // --- FRONTEND QUERY ---
    public function getActiveBanners()
    {
        $now = Carbon::now();

        return PromoBanner::where('is_active', true)
            ->where(function ($query) use ($now) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', $now);
            })
            ->orderBy('start_date', 'asc')
            ->get();
    }

    public function getForDataTable(int $perPage = 10): LengthAwarePaginator
    {
        return PromoBanner::latest()->paginate($perPage);
    }

    public function create(array $data): PromoBanner
    {
        return PromoBanner::create($data);
    }

    public function update(PromoBanner $banner, array $data): bool
    {
        return $banner->update($data);
    }

    public function delete(PromoBanner $banner): bool
    {
        return $banner->delete();
    }

    public function toggleActive(PromoBanner $banner): bool
    {
        return $banner->update(['is_active' => ! $banner->is_active]);
    }
}
