<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Item::query();

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        return view('master-barang', [
            'items' => $query->orderBy('name')
                ->paginate(10)
                ->withQueryString(),

            'totalItems' => Item::count(),

            'saleableItems' => Item::where('is_for_sale', true)
                ->count(),

            'inactiveItems' => Item::where('is_for_sale', false)
                ->count(),

            'categories' => Item::whereNotNull('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),

            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('master-barang-form', [
            'item' => new Item(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeInput($request);

        $data = $request->validate($this->rules());

        $data = $this->normalize($data, $request);

        Item::create($data);

        return redirect()
            ->route('master-barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return view('master-barang-form', compact('item'));
    }

    public function update(
        Request $request,
        Item $item
    ): RedirectResponse {
        $this->normalizeInput($request);

        $data = $request->validate($this->rules($item));

        $data = $this->normalize($data, $request);

        $item->update($data);

        return redirect()
            ->route('master-barang.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()
            ->route('master-barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    private function rules(?Item $item = null): array
    {
        $codeUnique = Rule::unique('items', 'code');
        $barcodeUnique = Rule::unique('items', 'barcode');

        if ($item?->exists) {
            $codeUnique->ignore($item->id);
            $barcodeUnique->ignore($item->id);
        }

        return [
            'item_type' => [
                'required',
                Rule::in(array_keys(Item::TYPES)),
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                $codeUnique,
            ],

            'name' => ['required', 'string', 'max:150'],

            'category' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],

            // Mata uang hanya boleh IDR.
            'currency' => [
                'required',
                'string',
                Rule::in(['IDR']),
            ],

            'rack' => ['nullable', 'string', 'max:60'],
            'warehouse' => ['nullable', 'string', 'max:60'],

            'base_unit' => ['required', 'string', 'max:30'],

            'barcode' => [
                'nullable',
                'string',
                'max:100',
                $barcodeUnique,
            ],

            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],

            'is_for_sale' => ['required', 'boolean'],
            'has_serial' => ['required', 'boolean'],
            'earns_points' => ['required', 'boolean'],

            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    private function normalize(
        array $data,
        Request $request
    ): array {
        $data['code'] = strtoupper(trim($data['code']));

        // Tetapkan mata uang ke IDR.
        $data['currency'] = 'IDR';

        $data['barcode'] = filled($data['barcode'] ?? null)
            ? trim($data['barcode'])
            : null;

        $data['is_for_sale'] = $request->boolean('is_for_sale');
        $data['has_serial'] = $request->boolean('has_serial');
        $data['earns_points'] = $request->boolean('earns_points');

        return $data;
    }

    private function normalizeInput(Request $request): void
    {
        $request->merge([
            'code' => strtoupper(
                trim((string) $request->input('code'))
            ),

            // Abaikan input mata uang dari pengguna.
            'currency' => 'IDR',

            'barcode' => filled($request->input('barcode'))
                ? trim((string) $request->input('barcode'))
                : null,
        ]);
    }
}
