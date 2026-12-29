<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockMovementRequest;
use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    //
    // app/Http/Controllers/StockMovementController.php
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $type = $request->query('type');
        if (! in_array($type, ['in', 'out'], true)) {
            $type = null;
        }

        $itemId = $request->query('item_id');

        $items = Item::query()
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get(['id', 'name', 'unit']);

        $validItemId = $items->firstWhere('id', (int) $itemId)?->id;

        $filteredQuery = StockMovement::query()
            ->whereHas('item', fn($query) => $query->where('user_id', $userId))
            ->when($type, fn($query) => $query->where('type', $type))
            ->when($validItemId, fn($query) => $query->where('item_id', $validItemId));

        $summary = (clone $filteredQuery)
            ->selectRaw("
            COUNT(*) as total_count,
            COALESCE(SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END), 0) as total_in,
            COALESCE(SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END), 0) as total_out,
            SUM(CASE WHEN type = 'in' THEN 1 ELSE 0 END) as count_in,
            SUM(CASE WHEN type = 'out' THEN 1 ELSE 0 END) as count_out
        ")
            ->first();

        $movements = (clone $filteredQuery)
            ->with('item')
            ->orderByDesc('moved_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('movements.index', [
            'movements' => $movements,
            'items' => $items,
            'selectedType' => $type,
            'selectedItemId' => $validItemId,
            'summary' => $summary,
        ]);
    }
    public function store(StoreStockMovementRequest $request, Item $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        $data = $request->validated();

        DB::transaction(function () use ($data, $item): void {
            $lockedItem = Item::query()
                ->whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $currentStock = number_format((float) $lockedItem->current_stock, 2, '.', '');
            $quantity = number_format((float) $data['quantity'], 2, '.', '');

            if ($data['type'] === 'out') {
                $isInsufficient = extension_loaded('bcmath') ? bccomp($currentStock, $quantity, 2) < 0 : (float)$currentStock < (float)$quantity;
                if ($isInsufficient) {
                    throw ValidationException::withMessages([
                        'quantity' => 'stock tidak mencukupi untuk pengeluaran ini'
                    ]);
                }
                $newStock = extension_loaded('bcmath') ? bcsub($currentStock, $quantity, 2) : number_format((float) $currentStock - (float)$quantity, 2, '.', '');
            } else {
                $newStock = extension_loaded('bcmath')
                    ? bcadd($currentStock, $quantity, 2)
                    : number_format((float) $currentStock + (float) $quantity, 2, '.', '');
            }
            $lockedItem->stockMovements()->create([
                'type' => $data['type'],
                'quantity' => $quantity,
                'note' => $data['note'] ?? null,
                'moved_at' => $data['moved_at'] ?? now(),
            ]);
            $lockedItem->update([
                'current_stock' => $newStock,
            ]);
        });
        return redirect()
            ->route('items.show', $item)
            ->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
