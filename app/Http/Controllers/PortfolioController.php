<?php

namespace App\Http\Controllers;

use App\Models\AcquisitionBlock;
use App\Models\Cryptocurrency;
use App\Services\Trading\PackageAllocator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $cryptocurrencies = Cryptocurrency::query()
            ->where('user_id', $request->user()->id)
            ->withCount('acquisitionBlocks')
            ->orderBy('symbol')
            ->get();

        $blocks = AcquisitionBlock::query()
            ->whereHas('cryptocurrency', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['cryptocurrency', 'packages'])
            ->latest()
            ->get();

        $stats = [
            'cryptocurrencies' => $cryptocurrencies->count(),
            'blocks' => $blocks->count(),
            'packages' => $blocks->sum(fn (AcquisitionBlock $block) => $block->packages->count()),
            'available_quantity' => $blocks->sum(fn (AcquisitionBlock $block) => (float) $block->available_quantity),
        ];

        return view('portfolio.index', compact('cryptocurrencies', 'blocks', 'stats'));
    }

    public function storeCryptocurrency(Request $request): RedirectResponse
    {
        $request->merge([
            'symbol' => strtoupper((string) $request->input('symbol')),
            'market_symbol' => strtoupper((string) $request->input('market_symbol')),
        ]);

        $validated = $request->validate([
            'symbol' => [
                'required',
                'string',
                'max:20',
                Rule::unique('cryptocurrencies')->where('user_id', $request->user()->id),
            ],
            'name' => ['required', 'string', 'max:120'],
            'market_symbol' => ['nullable', 'string', 'max:30'],
            'decimal_precision' => ['required', 'integer', 'min:0', 'max:18'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $symbol = strtoupper($validated['symbol']);

        Cryptocurrency::create([
            'user_id' => $request->user()->id,
            'symbol' => $symbol,
            'name' => $validated['name'],
            'market_symbol' => strtoupper($validated['market_symbol'] ?: "{$symbol}-BRL"),
            'decimal_precision' => $validated['decimal_precision'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Criptomoeda cadastrada.');
    }

    public function storeBlock(Request $request, PackageAllocator $allocator): RedirectResponse
    {
        $validated = $request->validate([
            'cryptocurrency_id' => [
                'required',
                Rule::exists('cryptocurrencies', 'id')->where('user_id', $request->user()->id),
            ],
            'label' => ['nullable', 'string', 'max:120'],
            'initial_quantity' => ['required', 'numeric', 'gt:0'],
            'cost_unit_brl' => ['required', 'numeric', 'gt:0'],
            'acquired_at' => ['required', 'date'],
            'package_count' => ['required', 'integer', 'min:1', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $allocator) {
            $quantity = (float) $validated['initial_quantity'];
            $costUnit = (float) $validated['cost_unit_brl'];

            $block = AcquisitionBlock::create([
                'cryptocurrency_id' => $validated['cryptocurrency_id'],
                'label' => $validated['label'],
                'initial_quantity' => $quantity,
                'available_quantity' => $quantity,
                'cost_unit_brl' => $costUnit,
                'cost_total_brl' => $quantity * $costUnit,
                'acquired_at' => $validated['acquired_at'],
                'status' => 'active',
                'notes' => $validated['notes'],
            ]);

            $allocator->createPackages($block, (int) $validated['package_count']);
        });

        return back()->with('success', 'Bloco cadastrado e dividido em pacotes.');
    }
}
