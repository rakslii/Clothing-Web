<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductVariant::with('product.category');

        if ($request->filled('filter') && $request->string('filter')->toString() === 'low') {
            $query->where('stock', '<=', 5);
        }

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('sku', 'like', "%{$term}%")
                    ->orWhere('color_name', 'like', "%{$term}%")
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$term}%"));
            });
        }

        $variants = $query->orderBy('stock')->paginate(20)->withQueryString();

        return view('admin.inventory.index', compact('variants'));
    }

    public function updateStock(Request $request, ProductVariant $variant)
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0', 'max:10000'],
        ]);

        $variant->update(['stock' => $validated['stock']]);

        return back()->with('success', "Stock for {$variant->sku} updated to {$validated['stock']}.");
    }
}
