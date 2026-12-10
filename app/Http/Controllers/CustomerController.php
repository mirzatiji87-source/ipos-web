<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar Pelanggan.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => [
                'nullable',
                Rule::in([
                    'code',
                    'name',
                    'address',
                    'city',
                    'province',
                    'phone',
                    'email',
                    'contact',
                ]),
            ],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $query = Customer::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sort = $filters['sort'] ?? 'code';
        $direction = $filters['direction'] ?? 'asc';

        return view('customers.index', [
            'customers' => $query
                ->orderBy($sort, $direction)
                ->paginate(10)
                ->withQueryString(),

            'filters' => $filters,
        ]);
    }

    /**
     * Menampilkan form tambah Pelanggan.
     */
    public function create(): View
    {
        return view('customers.form', [
            'customer' => new Customer(),
            'nextCode' => $this->generateCode(),
        ]);
    }

    /**
     * Menyimpan Pelanggan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->normalizeInput($request);

        $data = $request->validate($this->rules());

        Customer::create($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit Pelanggan.
     */
    public function edit(int $id): View
    {
        $customer = Customer::findOrFail($id);

        return view('customers.form', [
            'customer' => $customer,
            'nextCode' => $customer->code,
        ]);
    }

    /**
     * Memperbarui Pelanggan.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $this->normalizeInput($request, $customer);

        $data = $request->validate($this->rules($customer));

        $customer->update($data);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus Pelanggan menggunakan soft delete.
     */
    public function destroy(int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    /**
     * Aturan validasi Pelanggan.
     */
    private function rules(?Customer $customer = null): array
    {
        $codeUnique = Rule::unique('customers', 'code');

        if ($customer?->exists) {
            $codeUnique->ignore($customer->id);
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
            'email' => ['nullable', 'email', 'max:150'],
            'contact' => ['nullable', 'string', 'max:100'],

            'npwp' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Membersihkan input sebelum validasi.
     */
    private function normalizeInput(
        Request $request,
        ?Customer $customer = null
    ): void {
        $code = $request->input('code');

        if (!filled($code)) {
            $code = $customer?->code ?? $this->generateCode();
        }

        $request->merge([
            'code' => strtoupper(trim((string) $code)),
        ]);
    }

    /**
     * Membuat kode Pelanggan berikutnya.
     * Contoh: PL0001, PL0002, PL0003.
     */
    private function generateCode(): string
    {
        $codes = Customer::withTrashed()->pluck('code');

        $lastNumber = 0;

        foreach ($codes as $code) {
            if (preg_match('/^PL(\d+)$/i', $code, $matches)) {
                $lastNumber = max(
                    $lastNumber,
                    (int) $matches[1]
                );
            }
        }

        return 'PL' . str_pad(
            (string) ($lastNumber + 1),
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}
