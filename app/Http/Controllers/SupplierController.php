<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupplierController extends Controller
{
    /**
     * Menampilkan daftar Supplier.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'sort' => [
                'nullable',
                Rule::in([
                    'code',
                    'currency',
                    'name',
                    'address',
                    'city',
                    'province',
                    'country',
                    'postal_code',
                ]),
            ],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $query = Supplier::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $sort = $filters['sort'] ?? 'code';
        $direction = $filters['direction'] ?? 'asc';

        return view('suppliers.index', [
            'suppliers' => $query
                ->orderBy($sort, $direction)
                ->paginate(10)
                ->withQueryString(),

            'filters' => $filters,
        ]);
    }

    /**
     * Menampilkan form tambah Supplier.
     */
    public function create(): View
    {
        return view('suppliers.form', [
            'supplier' => new Supplier(),
            'nextCode' => $this->generateCode(),
        ]);
    }

    /**
     * Menyimpan Supplier baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->normalizeInput($request);

        $data = $request->validate($this->rules());

        $data['currency'] = 'IDR';

        Supplier::create($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit Supplier.
     */
    public function edit(Supplier $supplier): View
    {
        return view('suppliers.form', [
            'supplier' => $supplier,
            'nextCode' => $supplier->code,
        ]);
    }

    /**
     * Memperbarui Supplier.
     */
    public function update(
        Request $request,
        Supplier $supplier
    ): RedirectResponse {
        $this->normalizeInput($request, $supplier);

        $data = $request->validate($this->rules($supplier));

        $data['currency'] = 'IDR';

        $supplier->update($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    /**
     * Menghapus Supplier menggunakan soft delete.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }

    /**
     * Aturan validasi Supplier.
     */
    private function rules(?Supplier $supplier = null): array
    {
        $codeUnique = Rule::unique('suppliers', 'code');

        if ($supplier?->exists) {
            $codeUnique->ignore($supplier->id);
        }

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                $codeUnique,
            ],

            'name' => ['required', 'string', 'max:150'],

            'address' => ['nullable', 'string', 'max:2000'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],

            'phone' => ['nullable', 'string', 'max:30'],
            'fax' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'contact' => ['nullable', 'string', 'max:100'],

            'bank_account_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'bank_account_owner' => [
                'nullable',
                'string',
                'max:150',
            ],

            'bank_name' => ['nullable', 'string', 'max:100'],
            'npwp' => ['nullable', 'string', 'max:40'],

            'description' => ['nullable', 'string', 'max:2000'],

            'due_days' => [
                'required',
                'integer',
                'min:0',
                'max:3650',
            ],
        ];
    }

    /**
     * Membersihkan input sebelum validasi.
     */
    private function normalizeInput(
        Request $request,
        ?Supplier $supplier = null
    ): void {
        $code = $request->input('code');

        if (!filled($code)) {
            $code = $supplier?->code ?? $this->generateCode();
        }

        $request->merge([
            'code' => strtoupper(trim((string) $code)),
            'due_days' => $request->input('due_days', 0),
        ]);
    }

    /**
     * Membuat kode Supplier berikutnya.
     * Contoh: SP0001, SP0002, SP0003.
     */
    private function generateCode(): string
    {
        $codes = Supplier::withTrashed()->pluck('code');

        $lastNumber = 0;

        foreach ($codes as $code) {
            if (preg_match('/^SP(\d+)$/i', $code, $matches)) {
                $lastNumber = max(
                    $lastNumber,
                    (int) $matches[1]
                );
            }
        }

        return 'SP' . str_pad(
            $lastNumber + 1,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}
