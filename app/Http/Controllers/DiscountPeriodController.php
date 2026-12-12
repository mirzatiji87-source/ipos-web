<?php

namespace App\Http\Controllers;

use App\Models\DiscountPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DiscountPeriodController extends Controller
{
    private function config(): array
    {
        return [
            'title' => 'Disk. Periode / Potongan',
            'description' => 'Pengelolaan daftar diskon dan periode potongan.',
            'route' => 'discount-periods',
            'module' => 'master-discount-period',
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $query = DiscountPeriod::query();

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);

            $query->where(function ($builder) use ($search) {
                $builder->where('discount_code', 'like', "%{$search}%")
                    ->orWhere('period_type', 'like', "%{$search}%");
            });
        }

        if (($filters['status'] ?? '') === 'active') {
            $query->where('is_active', true);
        } elseif (($filters['status'] ?? '') === 'inactive') {
            $query->where('is_active', false);
        }

        return view('discount-periods.index', [
            'records' => $query
                ->orderBy('priority')
                ->orderBy('discount_code')
                ->paginate(10)
                ->withQueryString(),

            'filters' => $filters,
            'config' => $this->config(),
        ]);
    }

    public function create(): View
    {
        return view('discount-periods.form', [
            'record' => new DiscountPeriod([
                'is_active' => true,
                'priority' => 1,
            ]),
            'config' => $this->config(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'discount_code' => strtoupper(
                trim((string) $request->input('discount_code'))
            ),
            'period_type' => trim(
                (string) $request->input('period_type')
            ),
            'is_active' => $request->boolean('is_active'),
        ]);

        $data = $request->validate([
            'discount_code' => [
                'required',
                'string',
                'max:30',
                'unique:discount_periods,discount_code',
            ],
            'period_type' => [
                'required',
                'string',
                'max:50',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'priority' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ]);

        DiscountPeriod::create($data);

        return redirect()
            ->route('discount-periods.index')
            ->with('success', 'Data diskon berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('discount-periods.form', [
            'record' => DiscountPeriod::findOrFail($id),
            'config' => $this->config(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $record = DiscountPeriod::findOrFail($id);

        $request->merge([
            'discount_code' => strtoupper(
                trim((string) $request->input('discount_code'))
            ),
            'period_type' => trim(
                (string) $request->input('period_type')
            ),
            'is_active' => $request->boolean('is_active'),
        ]);

        $data = $request->validate([
            'discount_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('discount_periods', 'discount_code')
                    ->ignore($record->id),
            ],
            'period_type' => [
                'required',
                'string',
                'max:50',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'priority' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
        ]);

        $record->update($data);

        return redirect()
            ->route('discount-periods.index')
            ->with('success', 'Data diskon berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $record = DiscountPeriod::findOrFail($id);

        $record->delete();

        return redirect()
            ->route('discount-periods.index')
            ->with('success', 'Data diskon berhasil dihapus.');
    }
}
