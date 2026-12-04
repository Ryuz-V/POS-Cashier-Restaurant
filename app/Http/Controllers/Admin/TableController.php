<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $tables = Table::with(['activeOrder.items'])
            ->orderBy('location')
            ->orderBy('number')
            ->get();

        $locations = Table::select('location')->distinct()->pluck('location');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'tables' => $tables,
                'locations' => $locations
            ]);
        }

        return view('admin.tables.index', compact('tables', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:20', 'unique:tables,number'],
            'name' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'location' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:available,occupied,reserved,cleaning'],
        ]);

        $table = Table::create($validated);

        ActivityLog::log(
            'CREATE_TABLE',
            "Administrator added a new table: {$table->name} ({$table->number})"
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Table {$table->name} added successfully!",
                'data' => $table,
            ], 201);
        }

        return redirect()->route('admin.tables.index')
            ->with('success', "Table {$table->name} added successfully!");
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'number' => ['sometimes', 'required', 'string', 'max:20', 'unique:tables,number,' . $table->id],
            'name' => ['sometimes', 'required', 'string', 'max:50'],
            'capacity' => ['sometimes', 'required', 'integer', 'min:1'],
            'location' => ['sometimes', 'required', 'string', 'max:50'],
            'status' => ['sometimes', 'required', 'in:available,occupied,reserved,cleaning'],
        ]);

        $table->update($validated);

        ActivityLog::log(
            'UPDATE_TABLE',
            "Administrator updated table: {$table->name}"
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Table {$table->name} updated successfully!",
                'data' => $table,
            ]);
        }

        return redirect()->route('admin.tables.index')
            ->with('success', "Table {$table->name} updated successfully!");
    }

    public function destroy(Request $request, Table $table)
    {
        if ($table->activeOrder) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Table {$table->name} currently has an active order and cannot be deleted."
                ], 422);
            }
            return back()->with('error', "Table {$table->name} currently has an active order and cannot be deleted.");
        }

        $name = $table->name;
        $table->delete();

        ActivityLog::log(
            'DELETE_TABLE',
            "Administrator deleted table: {$name}"
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Table {$name} deleted successfully."
            ]);
        }

        return redirect()->route('admin.tables.index')
            ->with('success', "Table {$name} deleted successfully.");
    }
}
