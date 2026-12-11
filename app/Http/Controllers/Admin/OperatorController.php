<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OperatorController extends Controller
{
    public function index()
    {
        $operators = Operator::where('status', 'active')
            ->withCount('products')
            ->orderBy('id', 'asc')
            ->get();
        return view('admin.operators.index', compact('operators'));
    }

    public function create()
    {
        return view('admin.operators.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'operator_name' => 'required|string|max:100|unique:operators,operator_name',
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $operator = Operator::create($request->all());

        ActivityLog::record(
            Auth::id(),
            'ADMIN_CREATE_OPERATOR',
            "Admin menambahkan operator baru: {$operator->operator_name}"
        );

        return redirect()->route('admin.operators.index')->with('success', "Operator {$operator->operator_name} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $operator = Operator::findOrFail($id);
        return view('admin.operators.edit', compact('operator'));
    }

    public function update(Request $request, int $id)
    {
        $operator = Operator::findOrFail($id);

        $request->validate([
            'operator_name' => 'required|string|max:100|unique:operators,operator_name,' . $operator->id,
            'description' => 'nullable|string',
            'logo' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $operator->update($request->all());

        ActivityLog::record(
            Auth::id(),
            'ADMIN_UPDATE_OPERATOR',
            "Admin memperbarui operator: {$operator->operator_name}"
        );

        return redirect()->route('admin.operators.index')->with('success', "Data operator {$operator->operator_name} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $operator = Operator::findOrFail($id);
        $name = $operator->operator_name;

        $operator->delete();

        ActivityLog::record(
            Auth::id(),
            'ADMIN_DELETE_OPERATOR',
            "Admin menghapus operator: {$name}"
        );

        return redirect()->route('admin.operators.index')->with('success', "Operator {$name} berhasil dihapus.");
    }
}
