<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::orderBy('id', 'desc')->get();
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'promo_name' => 'required|string|max:100',
            'promo_code' => 'required|string|max:50|unique:promos,promo_code',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        $promo = Promo::create([
            'promo_name' => $request->promo_name,
            'promo_code' => strtoupper(trim($request->promo_code)),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ]);

        ActivityLog::record(
            Auth::id(),
            'ADMIN_CREATE_PROMO',
            "Admin menambahkan promo baru: {$promo->promo_code}"
        );

        return redirect()->route('admin.promos.index')->with('success', "Promo {$promo->promo_name} berhasil dibuat.");
    }

    public function edit(int $id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, int $id)
    {
        $promo = Promo::findOrFail($id);

        $request->validate([
            'promo_name' => 'required|string|max:100',
            'promo_code' => 'required|string|max:50|unique:promos,promo_code,' . $promo->id,
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        $promo->update([
            'promo_name' => $request->promo_name,
            'promo_code' => strtoupper(trim($request->promo_code)),
            'description' => $request->description,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ]);

        ActivityLog::record(
            Auth::id(),
            'ADMIN_UPDATE_PROMO',
            "Admin memperbarui promo: {$promo->promo_code}"
        );

        return redirect()->route('admin.promos.index')->with('success', "Promo {$promo->promo_name} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $promo = Promo::findOrFail($id);
        $name = $promo->promo_name;

        $promo->delete();

        ActivityLog::record(
            Auth::id(),
            'ADMIN_DELETE_PROMO',
            "Admin menghapus promo: {$name}"
        );

        return redirect()->route('admin.promos.index')->with('success', "Promo {$name} berhasil dihapus.");
    }
}
