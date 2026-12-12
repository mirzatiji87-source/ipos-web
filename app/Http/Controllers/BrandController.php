<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'Merk',
            'description' => 'Pengelolaan data merk barang.',
            'route' => 'brands',
            'module' => 'master-brand',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Brand::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('brands.index', [
            'records' => $query->orderBy('name')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('brands.form', [
            'record' => new Brand(),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
            'description' => trim((string) $request->input('description')) ?: null,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:brands,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Brand::create($data);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Merk berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('brands.form', [
            'record' => Brand::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = Brand::findOrFail($id);

        $request->merge([
            'name' => trim((string) $request->input('name')),
            'description' => trim((string) $request->input('description')) ?: null,
        ]);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('brands', 'name')->ignore($record->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $record->update($data);

        return redirect()
            ->route('brands.index')
            ->with('success', 'Merk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = Brand::findOrFail($id);
        $record->delete();

        return redirect()
            ->route('brands.index')
            ->with('success', 'Merk berhasil dihapus.');
    }
}