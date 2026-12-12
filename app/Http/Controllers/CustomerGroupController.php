<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerGroupController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'Grup Pelanggan',
            'description' => 'Pengelolaan kelompok dan pengaturan harga pelanggan.',
            'route' => 'customer-groups',
            'module' => 'master-customer-group',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = CustomerGroup::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('group_name', 'like', "%{$search}%");
            });
        }

        return view('customer-groups.index', [
            'records' => $query->orderBy('code')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('customer-groups.form', [
            'record' => new CustomerGroup(),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'group_name' => trim((string) $request->input('group_name')),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                'unique:customer_groups,code',
            ],
            'group_name' => ['required', 'string', 'max:100'],
            'discount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],
            'price_level' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
        ]);

        CustomerGroup::create($data);

        return redirect()
            ->route('customer-groups.index')
            ->with('success', 'Grup pelanggan berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('customer-groups.form', [
            'record' => CustomerGroup::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = CustomerGroup::findOrFail($id);

        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'group_name' => trim((string) $request->input('group_name')),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('customer_groups', 'code')->ignore($record->id),
            ],
            'group_name' => ['required', 'string', 'max:100'],
            'discount' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99',
            ],
            'price_level' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
        ]);

        $record->update($data);

        return redirect()
            ->route('customer-groups.index')
            ->with('success', 'Grup pelanggan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = CustomerGroup::findOrFail($id);

        $record->delete();

        return redirect()
            ->route('customer-groups.index')
            ->with('success', 'Grup pelanggan berhasil dihapus.');
    }
}
