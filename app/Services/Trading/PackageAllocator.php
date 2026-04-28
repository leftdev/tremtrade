<?php

namespace App\Services\Trading;

use App\Models\AcquisitionBlock;
use App\Models\CryptoPackage;
use Illuminate\Support\Collection;

class PackageAllocator
{
    /**
     * @return Collection<int, CryptoPackage>
     */
    public function createPackages(AcquisitionBlock $block, int $packageCount): Collection
    {
        $quantity = (float) $block->initial_quantity / $packageCount;
        $margins = $this->buildMarginSequence($packageCount);

        return collect($margins)->map(function (float $margin, int $index) use ($block, $quantity) {
            return $block->packages()->create([
                'sequence' => $index + 1,
                'quantity' => $quantity,
                'available_quantity' => $quantity,
                'cost_unit_brl' => $block->cost_unit_brl,
                'acquisition_total_brl' => $quantity * (float) $block->cost_unit_brl,
                'target_profit_percent' => $margin,
                'status' => 'available',
            ]);
        });
    }

    /**
     * @return array<int, float>
     */
    private function buildMarginSequence(int $packageCount): array
    {
        $distribution = collect(config('trading.package_margins', []))
            ->filter(fn (array $item) => isset($item['percent'], $item['weight']))
            ->values();

        if ($distribution->isEmpty()) {
            return array_fill(0, $packageCount, 3.0);
        }

        $margins = [];
        $remaining = $packageCount;

        foreach ($distribution as $index => $item) {
            $isLast = $index === $distribution->count() - 1;
            $count = $isLast
                ? $remaining
                : (int) round($packageCount * ((float) $item['weight'] / 100));

            $count = max(0, min($remaining, $count));
            $remaining -= $count;

            for ($i = 0; $i < $count; $i++) {
                $margins[] = (float) $item['percent'];
            }
        }

        while (count($margins) < $packageCount) {
            $margins[] = (float) $distribution->last()['percent'];
        }

        shuffle($margins);

        return array_slice($margins, 0, $packageCount);
    }
}
