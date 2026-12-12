<?php

namespace App\Http\Controllers;

use App\Models\EMoney;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EMoneyController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'E-Money',
            'description' => 'Pengelolaan data pembayaran elektronik.',
            'route' => 'e-money',
            'module' => 'master-e-money',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = EMoney::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('e-money.index', [
            'records' => $query->orderBy('code')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('e-money.form', [
            'record' => new EMoney(),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'description' => trim((string) $request->input('description')),
        ]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:e_money,code'],
            'description' => ['required', 'string', 'max:150'],
        ]);

        EMoney::create($data);

        return redirect()
            ->route('e-money.index')
            ->with('success', 'E-Money berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('e-money.form', [
            'record' => EMoney::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = EMoney::findOrFail($id);

        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
            'description' => trim((string) $request->input('description')),
        ]);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('e_money', 'code')->ignore($record->id),
            ],
            'description' => ['required', 'string', 'max:150'],
        ]);

        $record->update($data);

        return redirect()
            ->route('e-money.index')
            ->with('success', 'E-Money berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = EMoney::findOrFail($id);
        $record->delete();

        return redirect()
            ->route('e-money.index')
            ->with('success', 'E-Money berhasil dihapus.');
    }
}
