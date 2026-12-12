<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Unit;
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
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
        ]);

        $query = Item::query()
            ->with(['categoryMaster', 'unitMaster']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($builder) use ($search) {
                $builder->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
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

            'categories' => Category::orderBy('code')->get(),

            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('master-barang-form', [
            'item' => new Item(),
            'categories' => Category::orderBy('code')->get(),
            'units' => Unit::orderBy('code')->get(),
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
        return view('master-barang-form', [
            'item' => $item,
            'categories' => Category::orderBy('code')->get(),
            'units' => Unit::orderBy('code')->get(),
        ]);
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

            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],

            'unit_id' => [
                'required',
                'integer',
                Rule::exists('units', 'id')->whereNull('deleted_at'),
            ],

            'brand' => ['nullable', 'string', 'max:100'],

            'currency' => [
                'required',
                'string',
                Rule::in(['IDR']),
            ],

            'rack' => ['nullable', 'string', 'max:60'],
            'warehouse' => ['nullable', 'string', 'max:60'],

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
        $data['currency'] = 'IDR';

        $data['barcode'] = filled($data['barcode'] ?? null)
            ? trim($data['barcode'])
            : null;

        // Pertahankan kolom teks lama selama masa transisi.
        $category = filled($data['category_id'] ?? null)
            ? Category::whereNull('deleted_at')
                ->findOrFail($data['category_id'])
            : null;

        $unit = Unit::whereNull('deleted_at')
            ->findOrFail($data['unit_id']);

        $data['category'] = $category?->code;
        $data['base_unit'] = $unit->code;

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

            'currency' => 'IDR',

            'barcode' => filled($request->input('barcode'))
                ? trim((string) $request->input('barcode'))
                : null,
        ]);
    }
}
