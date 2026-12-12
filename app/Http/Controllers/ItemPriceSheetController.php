<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemPrice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ItemPriceSheetController extends Controller
{
    private function priceTypes(): array
    {
        return [
            'none' => 'Tanpa Harga',
            'single' => 'Satu Harga',
            'unit' => 'Satuan',
            'quantity' => 'Jumlah',
            'level' => 'Level Harga',
        ];
    }

    private function itemQuery(array $filters): Builder
    {
        $query = Item::query()
            ->with(['categoryMaster', 'unitMaster', 'prices']);

        if (!empty($filters['keyword_1'])) {
            $keyword = $filters['keyword_1'];

            $query->where(function ($builder) use ($keyword) {
                $builder->where('code', 'like', "%{$keyword}%")
                    ->orWhere('barcode', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            });
        }

        if (!empty($filters['keyword_2'])) {
            $keyword = $filters['keyword_2'];

            $query->where(function ($builder) use ($keyword) {
                $builder->where('rack', 'like', "%{$keyword}%")
                    ->orWhereHas('categoryMaster', function ($category) use ($keyword) {
                        $category->where('code', 'like', "%{$keyword}%")
                            ->orWhere('name', 'like', "%{$keyword}%");
                    })
                    ->orWhereHas('unitMaster', function ($unit) use ($keyword) {
                        $unit->where('code', 'like', "%{$keyword}%")
                            ->orWhere('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        $sortBy = $filters['sort_by'] ?? 'code';
        $direction = $filters['sort_direction'] ?? 'asc';

        return $query->orderBy($sortBy, $direction);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'keyword_1' => ['nullable', 'string', 'max:100'],
            'keyword_2' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],

            'price_type' => [
                'nullable',
                Rule::in(array_keys($this->priceTypes())),
            ],

            'sort_by' => [
                'nullable',
                Rule::in([
                    'code',
                    'name',
                    'barcode',
                    'selling_price',
                    'cost_price',
                ]),
            ],

            'sort_direction' => [
                'nullable',
                Rule::in(['asc', 'desc']),
            ],
        ]);

        $filters = array_merge([
            'keyword_1' => '',
            'keyword_2' => '',
            'brand' => '',
            'price_type' => 'single',
            'sort_by' => 'code',
            'sort_direction' => 'asc',
        ], $filters);

        $items = $this->itemQuery($filters)
            ->paginate(25)
            ->withQueryString();

        foreach ($items as $item) {
            $item->sheet_price = $this->displayPrice(
                $item,
                $filters['price_type']
            );
        }

        return view('item-price-sheet.index', [
            'items' => $items,
            'filters' => $filters,
            'priceTypes' => $this->priceTypes(),

            'brands' => Item::whereNotNull('brand')
                ->where('brand', '<>', '')
                ->distinct()
                ->orderBy('brand')
                ->pluck('brand'),
        ]);
    }

    private function displayPrice(Item $item, string $type): ?float
    {
        if ($type === 'none') {
            return null;
        }

        if ($type === 'single') {
            return (float) $item->selling_price;
        }

        $prices = $item->prices;

        if ($type === 'unit') {
            $record = $prices->first(
                fn($price) =>
                $price->price_type === 'unit'
                    && (int) $price->unit_id === (int) $item->unit_id
            );
        } elseif ($type === 'quantity') {
            $record = $prices
                ->where('price_type', 'quantity')
                ->sortBy('min_quantity')
                ->first();
        } else {
            $record = $prices->first(
                fn($price) =>
                $price->price_type === 'level'
                    && (int) $price->price_level === 1
            );
        }

        return $record ? (float) $record->price : null;
    }

    public function save(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'price_type' => [
                'required',
                Rule::in(array_keys($this->priceTypes())),
            ],

            'rows' => ['required', 'array', 'min:1'],

            'rows.*.item_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('items', 'id')->whereNull('deleted_at'),
            ],

            'rows.*.price' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'rows.*.min_quantity' => [
                'nullable',
                'numeric',
                'min:0.001',
            ],

            'rows.*.max_quantity' => [
                'nullable',
                'numeric',
                'min:0.001',
            ],

            'rows.*.price_level' => [
                'nullable',
                'integer',
                'min:1',
                'max:255',
            ],
        ]);

        if ($data['price_type'] === 'none') {
            return back()->with(
                'error',
                'Mode Tanpa Harga tidak menyimpan perubahan harga.'
            );
        }

        DB::transaction(function () use ($data) {
            foreach ($data['rows'] as $row) {
                $item = Item::findOrFail($row['item_id']);

                if ($data['price_type'] === 'single') {
                    $item->update([
                        'selling_price' => $row['price'],
                    ]);

                    continue;
                }

                $this->saveSpecialPrice(
                    $item,
                    $data['price_type'],
                    $row
                );
            }
        });

        return redirect()
            ->route('item-price-sheet.index')
            ->with('success', 'Harga jual item berhasil disimpan.');
    }

    private function saveSpecialPrice(
        Item $item,
        string $type,
        array $row
    ): void {
        $query = ItemPrice::withTrashed()
            ->where('item_id', $item->id)
            ->where('price_type', $type);

        if ($type === 'unit') {
            $query->where('unit_id', $item->unit_id)
                ->whereNull('min_quantity')
                ->whereNull('max_quantity')
                ->whereNull('price_level');

            $dimensions = [
                'unit_id' => $item->unit_id,
                'min_quantity' => null,
                'max_quantity' => null,
                'price_level' => null,
            ];
        } elseif ($type === 'quantity') {
            $min = $row['min_quantity'] ?? 1;
            $max = $row['max_quantity'] ?? null;

            if ($max !== null && (float) $max < (float) $min) {
                throw ValidationException::withMessages([
                    'rows' => 'Jumlah maksimal tidak boleh lebih kecil dari jumlah minimal.',
                ]);
            }

            $query->whereNull('unit_id')
                ->where('min_quantity', $min)
                ->whereNull('price_level');

            if ($max === null) {
                $query->whereNull('max_quantity');
            } else {
                $query->where('max_quantity', $max);
            }

            $dimensions = [
                'unit_id' => null,
                'min_quantity' => $min,
                'max_quantity' => $max,
                'price_level' => null,
            ];
        } else {
            $level = $row['price_level'] ?? 1;

            $query->whereNull('unit_id')
                ->whereNull('min_quantity')
                ->whereNull('max_quantity')
                ->where('price_level', $level);

            $dimensions = [
                'unit_id' => null,
                'min_quantity' => null,
                'max_quantity' => null,
                'price_level' => $level,
            ];
        }

        $record = $query->first();

        if ($record) {
            if ($record->trashed()) {
                $record->restore();
            }

            $record->update([
                'price' => $row['price'],
            ]);

            return;
        }

        $item->prices()->create(array_merge(
            ['price_type' => $type],
            $dimensions,
            ['price' => $row['price']]
        ));
    }

    public function export(Request $request)
    {
        $filters = $request->validate([
            'keyword_1' => ['nullable', 'string', 'max:100'],
            'keyword_2' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:100'],

            'price_type' => [
                'required',
                Rule::in(array_keys($this->priceTypes())),
            ],
        ]);

        $items = $this->itemQuery(array_merge([
            'sort_by' => 'code',
            'sort_direction' => 'asc',
        ], $filters))->get();

        $type = $filters['price_type'];

        return response()->streamDownload(function () use ($items, $type) {
            $output = fopen('php://output', 'w');

            // BOM agar CSV terbaca baik oleh Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Kode Item',
                'Barcode',
                'Nama Item',
                'Jenis',
                'Merek',
                'Rak',
                'Harga Pokok',
                'Harga Jual',
                'Satuan',
                'Keterangan',
            ], ';');

            foreach ($items as $item) {
                fputcsv($output, [
                    $item->code,
                    $item->barcode,
                    $item->name,
                    $item->categoryMaster?->name ?? $item->category,
                    $item->brand,
                    $item->rack,
                    $item->cost_price,
                    $this->displayPrice($item, $type),
                    $item->unitMaster?->name ?? $item->base_unit,
                    $item->description,
                ], ';');
            }

            fclose($output);
        }, 'datasheet-harga-jual-item.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],

            'price_type' => [
                'required',
                Rule::in(array_keys($this->priceTypes())),
            ],
        ]);

        if ($data['price_type'] === 'none') {
            return back()->with(
                'error',
                'Mode Tanpa Harga tidak menerima impor harga.'
            );
        }

        $handle = fopen($data['file']->getRealPath(), 'r');

        if ($handle === false) {
            throw ValidationException::withMessages([
                'file' => 'File tidak dapat dibaca.',
            ]);
        }

        $headers = fgetcsv($handle, 0, ';');

        if (!$headers) {
            fclose($handle);

            throw ValidationException::withMessages([
                'file' => 'File CSV kosong atau format tidak sesuai.',
            ]);
        }

        $headers = array_map(
            fn($header) => strtolower(trim(
                preg_replace('/^\xEF\xBB\xBF/', '', $header)
            )),
            $headers
        );

        $codeIndex = array_search('kode item', $headers);
        $priceIndex = array_search('harga jual', $headers);

        if ($codeIndex === false || $priceIndex === false) {
            fclose($handle);

            throw ValidationException::withMessages([
                'file' => 'CSV wajib memiliki kolom Kode Item dan Harga Jual.',
            ]);
        }

        $count = 0;

        try {
            DB::transaction(function () use (
                $handle,
                $codeIndex,
                $priceIndex,
                $data,
                &$count
            ) {
                while (($columns = fgetcsv($handle, 0, ';')) !== false) {
                    if (!isset($columns[$codeIndex], $columns[$priceIndex])) {
                        continue;
                    }

                    $code = strtoupper(trim($columns[$codeIndex]));
                    $price = trim($columns[$priceIndex]);

                    if ($code === '' || $price === '') {
                        continue;
                    }

                    $price = str_replace(',', '.', $price);

                    if (!is_numeric($price) || (float) $price < 0) {
                        throw ValidationException::withMessages([
                            'file' => "Harga untuk item {$code} tidak valid.",
                        ]);
                    }

                    $item = Item::where('code', $code)->first();

                    if (!$item) {
                        throw ValidationException::withMessages([
                            'file' => "Item dengan kode {$code} tidak ditemukan.",
                        ]);
                    }

                    $row = [
                        'price' => (float) $price,
                        'min_quantity' => 1,
                        'max_quantity' => null,
                        'price_level' => 1,
                    ];

                    if ($data['price_type'] === 'single') {
                        $item->update([
                            'selling_price' => $row['price'],
                        ]);
                    } else {
                        $this->saveSpecialPrice(
                            $item,
                            $data['price_type'],
                            $row
                        );
                    }

                    $count++;
                }
            });
        } finally {
            fclose($handle);
        }

        return redirect()
            ->route('item-price-sheet.index')
            ->with('success', "{$count} harga item berhasil diimpor.");
    }
}
