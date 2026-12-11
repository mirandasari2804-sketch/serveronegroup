<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Operator;
use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['operator', 'category'])->orderBy('id', 'desc');

        // Tab filter: all, pulsa, data
        $tab = $request->query('tab', 'all');
        if ($tab === 'pulsa') {
            $query->whereHas('category', fn($q) => $q->where('category_name', 'Pulsa'));
        } elseif ($tab === 'data') {
            $query->whereHas('category', fn($q) => $q->where('category_name', 'Paket Internet'));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('product_name', 'ilike', "%{$search}%")
                  ->orWhere('quota', 'ilike', "%{$search}%")
                  ->orWhereHas('operator', fn($op) => $op->where('operator_name', 'ilike', "%{$search}%"));
            });
        }

        if ($request->filled('operator_id')) {
            $query->where('operator_id', $request->operator_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->paginate(15)->withQueryString();
        $operators = Operator::where('status', 'active')->orderBy('operator_name')->get();
        $categories = Category::where('status', 'active')->get();

        $countAll = Product::count();
        $countPulsa = Product::whereHas('category', fn($q) => $q->where('category_name', 'Pulsa'))->count();
        $countData = Product::whereHas('category', fn($q) => $q->where('category_name', 'Paket Internet'))->count();

        return view('admin.products.index', compact(
            'products',
            'operators',
            'categories',
            'tab',
            'countAll',
            'countPulsa',
            'countData'
        ));
    }

    public function create()
    {
        $operators = Operator::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();

        return view('admin.products.create', compact('operators', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'quota' => 'nullable|string|max:50',
            'validity_period' => 'nullable|string|max:50',
            'validity_days' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        // Auto parse validity_days if not provided but validity_period exists
        if (empty($data['validity_days']) && !empty($data['validity_period'])) {
            if (preg_match('/(\d+)\s*Hari/i', $data['validity_period'], $m)) {
                $data['validity_days'] = (int) $m[1];
            }
        }

        $product = Product::create($data);

        ActivityLog::record(
            Auth::id(),
            'ADMIN_CREATE_PRODUCT',
            "Admin menambahkan produk baru: {$product->product_name}"
        );

        return redirect()->route('admin.products.index')->with('success', "Produk {$product->product_name} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $product = Product::findOrFail($id);
        $operators = Operator::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();

        return view('admin.products.edit', compact('product', 'operators', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'category_id' => 'required|exists:categories,id',
            'product_name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'quota' => 'nullable|string|max:50',
            'validity_period' => 'nullable|string|max:50',
            'validity_days' => 'nullable|integer|min:1',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        $data = $request->all();
        if (empty($data['validity_days']) && !empty($data['validity_period'])) {
            if (preg_match('/(\d+)\s*Hari/i', $data['validity_period'], $m)) {
                $data['validity_days'] = (int) $m[1];
            }
        }

        $product->update($data);

        ActivityLog::record(
            Auth::id(),
            'ADMIN_UPDATE_PRODUCT',
            "Admin memperbarui produk ID {$product->id}: {$product->product_name}"
        );

        return redirect()->route('admin.products.index')->with('success', "Produk {$product->product_name} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->product_name;

        $product->delete();

        ActivityLog::record(
            Auth::id(),
            'ADMIN_DELETE_PRODUCT',
            "Admin menghapus produk: {$name}"
        );

        return redirect()->route('admin.products.index')->with('success', "Produk {$name} berhasil dihapus.");
    }

    public function toggleStatus(int $id)
    {
        $product = Product::findOrFail($id);
        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        $product->update(['status' => $newStatus]);

        return back()->with('success', "Status produk {$product->product_name} diubah menjadi " . strtoupper($newStatus));
    }
}
