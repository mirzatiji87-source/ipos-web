<?php

namespace App\Http\Controllers;

use App\Models\DepartmentWarehouse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentWarehouseController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'Depart/Gudang',
            'description' => 'Pengelolaan data departemen dan gudang.',
            'route' => 'department-warehouses',
            'module' => 'master-department-warehouse',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = DepartmentWarehouse::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('function', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('department-warehouses.index', [
            'records' => $query->orderBy('code')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('department-warehouses.form', [
            'record' => new DepartmentWarehouse(),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:department_warehouses,code'],
            'function' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'fax' => ['nullable', 'string', 'max:30'],
        ]);

        DepartmentWarehouse::create($data);

        return redirect()
            ->route('department-warehouses.index')
            ->with('success', 'Depart/Gudang berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('department-warehouses.form', [
            'record' => DepartmentWarehouse::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = DepartmentWarehouse::findOrFail($id);

        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('department_warehouses', 'code')->ignore($record->id),
            ],
            'function' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'fax' => ['nullable', 'string', 'max:30'],
        ]);

        $record->update($data);

        return redirect()
            ->route('department-warehouses.index')
            ->with('success', 'Depart/Gudang berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = DepartmentWarehouse::findOrFail($id);
        $record->delete();

        return redirect()
            ->route('department-warehouses.index')
            ->with('success', 'Depart/Gudang berhasil dihapus.');
    }
}
