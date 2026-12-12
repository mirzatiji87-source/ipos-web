<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalesController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'Sales',
            'description' => 'Pengelolaan data sales perusahaan.',
            'route' => 'sales',
            'module' => 'master-sales',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Sales::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return view('sales.index', [
            'records' => $query->orderBy('code')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('sales.form', [
            'record' => new Sales([
                'currency' => 'IDR',
            ]),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:sales,code',
            ],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'fax' => ['nullable', 'string', 'max:30'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_owner' => ['nullable', 'string', 'max:150'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['currency'] = 'IDR';

        Sales::create($data);

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sales berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('sales.form', [
            'record' => Sales::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = Sales::findOrFail($id);

        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'name' => trim((string) $request->input('name')),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('sales', 'code')->ignore($record->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:30'],
            'fax' => ['nullable', 'string', 'max:30'],
            'contact' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:50'],
            'bank_account_owner' => ['nullable', 'string', 'max:150'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['currency'] = 'IDR';

        $record->update($data);

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sales berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = Sales::findOrFail($id);
        $record->delete();

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sales berhasil dihapus.');
    }
}
