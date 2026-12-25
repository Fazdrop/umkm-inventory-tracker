<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $baseQuery = Item::query()
            ->where('user_id', $userId);

        $lowStockCount = (clone $baseQuery)
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->count();

        $filter = $request->query('filter');
        $search = trim((string) $request->query('q', ''));

        $itemsQuery = (clone $baseQuery);

        if ($filter === 'low_stock') {
            $itemsQuery->whereColumn('current_stock', '<=', 'min_stock');
        }
        if ($search !== ' ') {
            $itemsQuery->where('name', 'like', "%{$search}%");
        }

        $items = $itemsQuery
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'lowStockCount' => $lowStockCount,
            'filter' => $filter,
            'search' => $search,
        ]);
        // $items = $request->user()
        //     ->items()
        //     ->latest()
        //     ->get();

        // return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.create');
    }

    public function store(StoreItemRequest $request)
    {
        $request->user()
            ->items()
            ->create($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        Gate::authorize('view', $item);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        Gate::authorize('update', $item);

        return view('items.edit', compact('item'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        Gate::authorize('update', $item);

        $item->update($request->validated());

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        Gate::authorize('delete', $item);

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
